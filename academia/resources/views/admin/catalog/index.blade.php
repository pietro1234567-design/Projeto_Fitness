@extends('layouts.app')

@section('title', 'Gerenciar '.$title)

@section('content')
    <section class="section-wrap admin-content">
        <a class="back-link" href="{{ route('admin.dashboard') }}">← Voltar ao painel</a>
        <div class="admin-title-row"><div><p class="section-kicker">PAINEL / {{ mb_strtoupper($title) }}</p><h1>Gerenciar {{ mb_strtolower($title) }}<span>.</span></h1></div><a class="button button-dark" href="{{ route($routeName.'.create') }}">Novo cadastro <span aria-hidden="true">+</span></a></div>
        @if ($items === [])
            <div class="empty-state"><p class="section-kicker">LISTA VAZIA</p><h2>Nenhum cadastro por aqui.</h2><p>Adicione o primeiro item para exibi-lo no site.</p></div>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Nome</th><th>Status</th><th>Endereço</th><th class="table-actions">Ações</th></tr></thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td><strong>{{ $item['name'] }}</strong></td>
                                <td><span class="status-pill {{ $item['active'] ? 'status-active' : 'status-inactive' }}">{{ $item['active'] ? 'Ativo' : 'Inativo' }}</span></td>
                                <td><code>{{ $item['slug'] }}</code></td>
                                <td class="table-actions">
                                    <a class="table-link" href="{{ route($routeName.'.edit', $item['slug']) }}">Editar</a>
                                    <form method="POST" action="{{ route($routeName.'.destroy', $item['slug']) }}" onsubmit="return confirm('Tem certeza de que deseja excluir este cadastro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="table-link table-delete" type="submit">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @error('record')<p class="field-error">{{ $message }}</p>@enderror
        @endif
    </section>
@endsection
