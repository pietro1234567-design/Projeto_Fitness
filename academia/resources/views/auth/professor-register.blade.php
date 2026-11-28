@extends('layouts.app')

@section('title', 'Cadastro de professor')

@section('content')
    <section class="section-wrap student-registration">
        <div class="booking-panel student-registration-panel">
            <p class="section-kicker">CADASTRO DE PROFESSOR</p>
            <h2>Junte-se à equipe<span>.</span></h2>
            <form method="POST" action="{{ route('professor.register.store') }}" class="form-stack">
                @csrf
                <label for="nome">Nome completo</label>
                <input id="nome" name="nome" type="text" value="{{ old('nome') }}" maxlength="100" required>
                @error('nome')<span class="field-error">{{ $message }}</span>@enderror
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="254" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                <label for="telefone">Telefone</label>
                <input id="telefone" name="telefone" type="tel" value="{{ old('telefone') }}" maxlength="50" required>
                @error('telefone')<span class="field-error">{{ $message }}</span>@enderror
                <label for="especialidade">Especialidade</label>
                <input id="especialidade" name="especialidade" type="text" value="{{ old('especialidade') }}" maxlength="120" required>
                @error('especialidade')<span class="field-error">{{ $message }}</span>@enderror
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
                <button class="button button-accent button-full" type="submit">Cadastrar professor <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </section>
@endsection
