@extends('layouts.app')

@section('title', $title)

@section('content')
    <section class="section-wrap admin-content">
        <a class="back-link" href="{{ route('admin.dashboard') }}">← Voltar ao painel</a>
        <div class="admin-title-row">
            <div>
                <p class="section-kicker">PAINEL / CADASTROS</p>
                <h1>{{ $title }}<span>.</span></h1>
            </div>
        </div>
        @if ($members->isEmpty())
            <div class="empty-state"><h2>Nenhum cadastro encontrado.</h2></div>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th class="table-actions">Ações</th></tr></thead>
                    <tbody>
                        @foreach ($members as $member)
                            <tr>
                                <td><strong>{{ $member->nome }}</strong></td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->telefone }}</td>
                                <td class="table-actions">
                                    <form method="POST" action="{{ route($destroyRoute, $member) }}" onsubmit="return confirm('Excluir este cadastro?')">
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
        @endif
    </section>
@endsection
