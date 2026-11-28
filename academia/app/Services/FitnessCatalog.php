<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class FitnessCatalog
{
    public function __construct(private JsonFileStore $store) {}

    public function all(string $collection): array
    {
        return $this->store->read($collection);
    }

    public function active(string $collection): array
    {
        return collect($this->all($collection))
            ->where('active', true)
            ->sortBy('name')
            ->values()
            ->all();
    }

    public function findBySlug(string $collection, string $slug): array
    {
        $record = collect($this->all($collection))->firstWhere('slug', $slug);

        abort_if($record === null, 404);

        return $record;
    }

    public function findById(string $collection, string $id): array
    {
        $record = collect($this->all($collection))->firstWhere('id', $id);

        abort_if($record === null, 404);

        return $record;
    }

    public function save(string $collection, ?string $id, array $attributes): array
    {
        if ($collection === 'plans') {
            $attributes['price'] = (float) $attributes['price'];
        }

        return $this->store->update($collection, function (array &$records) use ($collection, $id, $attributes): array {
            $index = $id === null
                ? null
                : collect($records)->search(fn (array $record): bool => $record['id'] === $id);

            abort_if($id !== null && $index === false, 404);

            $normalizedName = Str::lower(trim($attributes['name']));

            foreach ($records as $record) {
                if ($record['id'] !== ($id ?? null) && Str::lower(trim($record['name'])) === $normalizedName) {
                    throw ValidationException::withMessages([
                        'name' => 'Já existe um cadastro com este nome.',
                    ]);
                }
            }

            $recordId = $id ?? (string) Str::uuid();
            $baseSlug = Str::slug($attributes['name']) ?: (string) Str::uuid();
            $slug = $baseSlug;
            $suffix = 2;

            while (collect($records)->contains(
                fn (array $record): bool => $record['slug'] === $slug && $record['id'] !== $recordId,
            )) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            $record = array_merge(
                $index === null ? [] : $records[$index],
                $attributes,
                ['id' => $recordId, 'slug' => $slug],
            );

            if ($index === null) {
                $records[] = $record;
            } else {
                $records[$index] = $record;
            }

            return $record;
        });
    }

    public function delete(string $collection, string $id): void
    {
        $this->store->update($collection, function (array &$records) use ($collection, $id): void {
            $index = collect($records)->search(fn (array $record): bool => $record['id'] === $id);

            abort_if($index === false, 404);

            if (in_array($collection, ['teachers', 'modalities'], true)) {
                $reference = $collection === 'teachers' ? 'teacher_id' : 'modality_id';
                $isInUse = collect($this->store->read('classes'))->contains(
                    fn (array $class): bool => $class[$reference] === $id,
                );

                if ($isInUse) {
                    throw ValidationException::withMessages([
                        'record' => 'Este cadastro está vinculado a aulas e não pode ser excluído.',
                    ]);
                }
            }

            array_splice($records, $index, 1);
        });
    }
}
