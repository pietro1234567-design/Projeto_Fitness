<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class PlanController extends CatalogAdminController
{
    protected function collection(): string
    {
        return 'plans';
    }

    protected function title(): string
    {
        return 'Planos';
    }

    protected function routeName(): string
    {
        return 'admin.planos';
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'periodicity' => ['required', 'in:mensal,trimestral,anual'],
            'benefits' => ['required', 'array', 'min:1'],
            'benefits.*' => ['required', 'string', 'max:120'],
            'active' => ['required', 'boolean'],
        ];
    }

    protected function prepareInput(Request $request): void
    {
        $value = $request->input('benefits_text');

        $request->merge([
            'benefits' => is_string($value)
                ? array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: [])))
                : [],
        ]);
    }
}
