<?php

namespace App\Http\Controllers;

use App\Services\FitnessCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    public function index(FitnessCatalog $catalog): View
    {
        $teachers = collect($catalog->active('teachers'))->keyBy('id');
        $modalities = collect($catalog->active('modalities'))->keyBy('id');
        $classes = collect($catalog->all('classes'))
            ->filter(fn (array $class): bool => $class['status'] === 'scheduled'
                && Carbon::parse($class['date'].' '.$class['time'], config('app.timezone'))->isFuture()
                && $teachers->has($class['teacher_id'])
                && $modalities->has($class['modality_id']))
            ->map(function (array $class) use ($teachers, $modalities): array {
                $class['teacher'] = $teachers->get($class['teacher_id']);
                $class['modality'] = $modalities->get($class['modality_id']);
                $class['spots_left'] = $class['capacity'] - collect($class['bookings'])
                    ->where('status', 'confirmed')
                    ->count();

                return $class;
            })
            ->sortBy(fn (array $class): string => $class['date'].' '.$class['time'])
            ->values()
            ->all();
        $availableClasses = collect($classes)->where('spots_left', '>', 0)->values()->all();

        return view('schedule.index', compact('classes', 'availableClasses'));
    }

    public function confirmation(): View
    {
        $booking = session('booking_confirmation');

        abort_if(! is_array($booking), 404);

        return view('schedule.confirmation', compact('booking'));
    }
}
