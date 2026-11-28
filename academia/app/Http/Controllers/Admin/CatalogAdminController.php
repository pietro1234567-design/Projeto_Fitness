<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FitnessCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class CatalogAdminController extends Controller
{
    abstract protected function collection(): string;

    abstract protected function title(): string;

    abstract protected function routeName(): string;

    abstract protected function rules(): array;

    protected function prepareInput(Request $request): void {}

    public function index(FitnessCatalog $catalog): View
    {
        return view('admin.catalog.index', [
            'items' => $catalog->all($this->collection()),
            'title' => $this->title(),
            'routeName' => $this->routeName(),
        ]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function store(Request $request, FitnessCatalog $catalog): RedirectResponse
    {
        $this->prepareInput($request);
        $data = $request->validate($this->rules());
        $data['active'] = $request->boolean('active');

        $catalog->save($this->collection(), null, $data);

        return redirect()->route($this->routeName().'.index')->with('status', 'Cadastro criado com sucesso.');
    }

    public function edit(string $item, FitnessCatalog $catalog): View
    {
        return $this->form($catalog->findBySlug($this->collection(), $item));
    }

    public function update(Request $request, string $item, FitnessCatalog $catalog): RedirectResponse
    {
        $existing = $catalog->findBySlug($this->collection(), $item);
        $this->prepareInput($request);
        $data = $request->validate($this->rules());
        $data['active'] = $request->boolean('active');

        $catalog->save($this->collection(), $existing['id'], $data);

        return redirect()->route($this->routeName().'.index')->with('status', 'Cadastro atualizado com sucesso.');
    }

    public function destroy(string $item, FitnessCatalog $catalog): RedirectResponse
    {
        $existing = $catalog->findBySlug($this->collection(), $item);
        $catalog->delete($this->collection(), $existing['id']);

        return redirect()->route($this->routeName().'.index')->with('status', 'Cadastro excluído com sucesso.');
    }

    private function form(?array $item = null): View
    {
        return view('admin.catalog.form', [
            'item' => $item,
            'title' => $this->title(),
            'type' => $this->collection(),
            'routeName' => $this->routeName(),
        ]);
    }
}
