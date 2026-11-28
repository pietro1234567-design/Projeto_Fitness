<?php

namespace App\Http\Controllers;

use App\Services\FitnessCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

abstract class CatalogController extends Controller
{
    abstract protected function collection(): string;

    abstract protected function title(): string;

    public function index(FitnessCatalog $catalog): View
    {
        return view('catalog.index', [
            'items' => $catalog->active($this->collection()),
            'type' => $this->collection(),
            'title' => $this->title(),
        ]);
    }

    public function show(string $slug, FitnessCatalog $catalog): View
    {
        $item = $catalog->findBySlug($this->collection(), $slug);

        abort_unless($item['active'], 404);

        $relatedClasses = $this->collection() === 'modalities'
            ? $this->classesFor($item, $catalog)
            : [];

        return view('catalog.show', [
            'item' => $item,
            'type' => $this->collection(),
            'title' => $this->title(),
            'classes' => $relatedClasses,
        ]);
    }

    private function classesFor(array $modality, FitnessCatalog $catalog): array
    {
        return collect($catalog->all('classes'))
            ->filter(fn (array $class): bool => $class['modality_id'] === $modality['id']
                && $class['status'] === 'scheduled'
                && Carbon::parse($class['date'].' '.$class['time'], config('app.timezone'))->isFuture())
            ->map(function (array $class) use ($catalog): array {
                $class['teacher'] = $catalog->findById('teachers', $class['teacher_id']);
                $class['spots_left'] = $class['capacity'] - collect($class['bookings'])
                    ->where('status', 'confirmed')
                    ->count();

                return $class;
            })
            ->values()
            ->all();
    }
}
