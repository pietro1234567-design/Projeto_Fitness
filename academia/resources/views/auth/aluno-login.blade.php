@extends('layouts.app')

@section('title', 'Login do aluno')

@section('content')
    <section class="section-wrap student-registration">
        <div class="booking-panel student-registration-panel">
            <p class="section-kicker">ÁREA DO ALUNO</p>
            <h2>Entre na sua conta<span>.</span></h2>
            <form method="POST" action="{{ route('aluno.login.store') }}" class="form-stack">
                @csrf
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <button class="button button-accent button-full" type="submit">Entrar <span aria-hidden="true">↗</span></button>
                <a class="back-link" href="{{ route('alunos.create') }}">Ainda não possui cadastro? Cadastre-se</a>
            </form>
        </div>
    </section>
@endsection
