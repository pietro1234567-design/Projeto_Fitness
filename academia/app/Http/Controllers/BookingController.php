<?php

namespace App\Http\Controllers;

use App\Services\JsonFileStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request, JsonFileStore $store): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
        ]);

        $booking = $store->update('classes', function (array &$classes) use ($validated): array {
            $classIndex = collect($classes)->search(
                fn (array $class): bool => $class['id'] === $validated['class_id'],
            );

            if ($classIndex === false) {
                throw ValidationException::withMessages(['class_id' => 'A aula selecionada não existe.']);
            }

            $class = &$classes[$classIndex];

            if ($class['status'] !== 'scheduled') {
                throw ValidationException::withMessages(['class_id' => 'Esta aula foi cancelada e não aceita reservas.']);
            }

            if (now()->greaterThanOrEqualTo($class['date'].' '.$class['time'])) {
                throw ValidationException::withMessages(['class_id' => 'Não é possível reservar uma aula já realizada ou iniciada.']);
            }

            $email = Str::lower($validated['email']);
            $alreadyBooked = collect($class['bookings'])->contains(
                fn (array $entry): bool => $entry['status'] === 'confirmed'
                    && Str::lower($entry['email']) === $email,
            );

            if ($alreadyBooked) {
                throw ValidationException::withMessages(['email' => 'Este e-mail já possui uma reserva para esta aula.']);
            }

            $confirmed = collect($class['bookings'])->where('status', 'confirmed')->count();

            if ($confirmed >= $class['capacity']) {
                throw ValidationException::withMessages(['class_id' => 'As vagas desta aula acabaram.']);
            }

            $entry = [
                'id' => (string) Str::uuid(),
                'token' => Str::random(48),
                'name' => trim($validated['name']),
                'email' => $email,
                'status' => 'confirmed',
                'created_at' => now()->toIso8601String(),
            ];

            $class['bookings'][] = $entry;

            return [
                ...$entry,
                'class_name' => $class['name'],
                'date' => $class['date'],
                'time' => $class['time'],
            ];
        });

        $request->session()->put('booking_confirmation', $booking);

        return redirect()->route('agendamentos.confirmacao');
    }

    public function cancel(Request $request, JsonFileStore $store): RedirectResponse
    {
        $validated = $request->validate([
            'booking_token' => ['required', 'string', 'size:48'],
        ]);

        $cancelError = $store->update('classes', function (array &$classes) use ($validated): ?string {
            foreach ($classes as &$class) {
                foreach ($class['bookings'] as &$booking) {
                    if ($booking['token'] !== $validated['booking_token']) {
                        continue;
                    }

                    if ($booking['status'] !== 'confirmed') {
                        unset($booking, $class);

                        return 'Reserva não encontrada ou já cancelada.';
                    }

                    if (now()->greaterThanOrEqualTo($class['date'].' '.$class['time'])) {
                        unset($booking, $class);

                        return 'Não é possível cancelar uma aula já realizada ou iniciada.';
                    }

                    $booking['status'] = 'cancelled';
                    unset($booking, $class);

                    return null;
                }

                unset($booking);
            }

            unset($class);

            return 'Reserva não encontrada ou já cancelada.';
        });

        if ($cancelError !== null) {
            return back()->with('booking_error', $cancelError);
        }

        $request->session()->forget('booking_confirmation');

        return redirect()->route('agendamentos.index')->with('status', 'Sua reserva foi cancelada e a vaga liberada.');
    }
}
