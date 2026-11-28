@extends('layouts.app')

@section('title', 'Área administrativa')

@section('content')
    <section class="admin-login section-wrap">
        <div class="admin-card">
            <p class="section-kicker">PULSO FITNESS / ADMINISTRAÇÃO</p>
            <h1>Bom ter você<br><span>por aqui.</span></h1>
            <p class="page-lead">Entre com a senha administrativa para gerenciar os dados da academia.</p>
            @unless ($configured)
                <p class="admin-setup-note">Configure <code>FITNESS_ADMIN_PASSWORD</code> no seu arquivo <code>.env</code> para habilitar o painel.</p>
            @endunless
            <form method="POST" action="{{ route('admin.login.store') }}" class="form-stack">
                @csrf
                <label for="password">Senha administrativa</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required @disabled(! $configured)>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
                <button class="button button-dark button-full" type="submit" @disabled(! $configured)>Entrar no painel <span aria-hidden="true">↗</span></button>
            </form>
            <a class="back-link" href="{{ route('home') }}">← Voltar para o site</a>
        </div>
    </section>
@endsection
