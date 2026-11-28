<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FitnessCatalog;
use App\Services\JsonFileStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;

class ScheduleController extends Controller
{
    public function index(FitnessCatalog $catalog): View
    {
        $classes = collect($catalog->all('classes'))
            ->map(function (array $class) use ($catalog): array {
                $class['teacher'] = $catalog->findById('teachers', $class['teacher_id']);
                $class['modality'] = $catalog->findById('modalities', $class['modality_id']);

                return $class;
            })
            ->sortBy(fn (array $class): string => $class['date'].' '.$class['time'])
            ->values()
            ->all();

        return view('admin.schedule.index', compact('classes'));
    }

    public function cancel(string $class, JsonFileStore $store): RedirectResponse
    {
        $store->update('classes', function (array &$classes) use ($class): void {
            foreach ($classes as &$record) {
                if ($record['id'] !== $class) {
                    continue;
                }

                if ($record['status'] === 'completed') {
                    throw ValidationException::withMessages(['class' => 'Aula realizada não pode ser alterada.']);
                }

                $record['status'] = 'cancelled';
                unset($record);

                return;
            }

            unset($record);

            abort(404);
        });

        return redirect()->route('admin.aulas.index')->with('status', 'Aula cancelada; novas reservas foram bloqueadas.');
    }
}
