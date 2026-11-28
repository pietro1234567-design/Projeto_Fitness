<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class TeacherController extends CatalogAdminController
{
    protected function collection(): string
    {
        return 'teachers';
    }

    protected function title(): string
    {
        return 'Professores';
    }

    protected function routeName(): string
    {
        return 'admin.professores';
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'photo' => ['required', 'url', 'max:2048'],
            'specialties' => ['required', 'array', 'min:1'],
            'specialties.*' => ['required', 'string', 'max:60'],
            'biography' => ['required', 'string', 'max:1500'],
            'active' => ['required', 'boolean'],
        ];
    }

    protected function prepareInput(Request $request): void
    {
        $request->merge([
            'specialties' => $this->lines($request->input('specialties_text')),
        ]);
    }

    private function lines(mixed $value): array
    {
        if (! is_string($value)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: [])));
    }
}
