<?php

namespace App\Http\Controllers\Admin;

class ModalityController extends CatalogAdminController
{
    protected function collection(): string
    {
        return 'modalities';
    }

    protected function title(): string
    {
        return 'Modalidades';
    }

    protected function routeName(): string
    {
        return 'admin.modalidades';
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:1500'],
            'image' => ['required', 'url', 'max:2048'],
            'active' => ['required', 'boolean'],
        ];
    }
}
