@extends('layouts.app')

@section('title', ($item ? 'Editar ' : 'Novo cadastro: ').$title)

@section('content')
    <section class="section-wrap admin-content admin-form-page">
        <a class="back-link" href="{{ route($routeName.'.index') }}">← Voltar para {{ mb_strtolower($title) }}</a>
        <div class="admin-form-card">
            <p class="section-kicker">PAINEL / {{ mb_strtoupper($title) }}</p>
            <h1>{{ $item ? 'Editar cadastro' : 'Novo cadastro' }}<span>.</span></h1>
            <form method="POST" action="{{ $item ? route($routeName.'.update', $item['slug']) : route($routeName.'.store') }}" class="form-stack">
                @csrf
                @if ($item)@method('PUT')@endif

                <label for="name">Nome</label>
                <input id="name" name="name" type="text" value="{{ old('name', $item['name'] ?? '') }}" maxlength="120" required>
                @error('name')<span class="field-error">{{ $message }}</span>@enderror

                @if ($type === 'teachers')
                    <label for="photo">Foto (URL)</label>
                    <input id="photo" name="photo" type="url" value="{{ old('photo', $item['photo'] ?? '') }}" maxlength="2048" placeholder="https://..." required>
                    @error('photo')<span class="field-error">{{ $message }}</span>@enderror
                    <label for="specialties_text">Especialidades <span class="label-hint">uma por linha</span></label>
                    <textarea id="specialties_text" name="specialties_text" rows="4" required>{{ old('specialties_text', implode("\n", $item['specialties'] ?? [])) }}</textarea>
                    @error('specialties')<span class="field-error">{{ $message }}</span>@enderror
                    @foreach ($errors->get('specialties.*') as $messages)@foreach ($messages as $message)<span class="field-error">{{ $message }}</span>@endforeach @endforeach
                    <label for="biography">Biografia</label>
                    <textarea id="biography" name="biography" rows="5" maxlength="1500" required>{{ old('biography', $item['biography'] ?? '') }}</textarea>
                    @error('biography')<span class="field-error">{{ $message }}</span>@enderror
                @elseif ($type === 'plans')
                    <label for="description">Descrição curta</label>
                    <input id="description" name="description" type="text" value="{{ old('description', $item['description'] ?? '') }}" maxlength="255" required>
                    @error('description')<span class="field-error">{{ $message }}</span>@enderror
                    <div class="form-grid">
                        <div><label for="price">Preço (R$)</label><input id="price" name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $item['price'] ?? '') }}" required>@error('price')<span class="field-error">{{ $message }}</span>@enderror</div>
                        <div><label for="periodicity">Periodicidade</label><select id="periodicity" name="periodicity" required>@foreach (['mensal', 'trimestral', 'anual'] as $period)<option value="{{ $period }}" @selected(old('periodicity', $item['periodicity'] ?? 'mensal') === $period)>{{ ucfirst($period) }}</option>@endforeach</select>@error('periodicity')<span class="field-error">{{ $message }}</span>@enderror</div>
                    </div>
                    <label for="benefits_text">Benefícios <span class="label-hint">um por linha</span></label>
                    <textarea id="benefits_text" name="benefits_text" rows="6" required>{{ old('benefits_text', implode("\n", $item['benefits'] ?? [])) }}</textarea>
                    @error('benefits')<span class="field-error">{{ $message }}</span>@enderror
                    @foreach ($errors->get('benefits.*') as $messages)@foreach ($messages as $message)<span class="field-error">{{ $message }}</span>@endforeach @endforeach
                @else
                    <label for="description">Descrição</label>
                    <input id="description" name="description" type="text" value="{{ old('description', $item['description'] ?? '') }}" maxlength="255" required>
                    @error('description')<span class="field-error">{{ $message }}</span>@enderror
                    <label for="details">Mais informações</label>
                    <textarea id="details" name="details" rows="5" maxlength="1500">{{ old('details', $item['details'] ?? '') }}</textarea>
                    @error('details')<span class="field-error">{{ $message }}</span>@enderror
                    <label for="image">Imagem (URL)</label>
                    <input id="image" name="image" type="url" value="{{ old('image', $item['image'] ?? '') }}" maxlength="2048" placeholder="https://..." required>
                    @error('image')<span class="field-error">{{ $message }}</span>@enderror
                @endif

                <label class="checkbox-row"><input type="checkbox" name="active" value="1" @checked(old('active', $item['active'] ?? true))><span>Exibir este cadastro nas páginas públicas</span></label>
                @error('active')<span class="field-error">{{ $message }}</span>@enderror
                <div class="form-actions"><button class="button button-dark" type="submit">Salvar cadastro <span aria-hidden="true">↗</span></button><a class="text-link" href="{{ route($routeName.'.index') }}">Cancelar</a></div>
            </form>
        </div>
    </section>
@endsection
