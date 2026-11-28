@extends('layouts.app')

@section('title', 'Cadastro de alunos')

@section('content')
    <section class="page-hero section-wrap">
        <p class="section-kicker">PULSO FITNESS / CADASTRO</p>
        <h1>Seu próximo passo<br>começa <span>aqui.</span></h1>
        <p class="page-lead">Preencha seus dados para fazer seu cadastro como aluno da PULSO Fitness.</p>
    </section>

    <section class="section-wrap student-registration">
        <div class="student-registration-copy">
            <p class="section-kicker">VAMOS JUNTOS</p>
            <h2>Movimento que combina com você.</h2>
            <p>Deixe seus dados e nossa equipe poderá ajudar você a encontrar o melhor caminho para começar.</p>
        </div>

        <div class="booking-panel student-registration-panel">
            <p class="section-kicker">SEUS DADOS</p>
            <h2>Cadastre-se<span>.</span></h2>

            @if (session('status'))
                <p class="success-message">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div class="field-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('alunos.store') }}" class="form-stack">
                @csrf

                <label for="nome">Nome completo</label>
                <input id="nome" name="nome" type="text" value="{{ old('nome') }}" autocomplete="name" maxlength="100" required>
                @error('nome')<span class="field-error">{{ $message }}</span>@enderror

                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror

                <label for="telefone">Telefone</label>
                <input id="telefone" name="telefone" type="tel" value="{{ old('telefone') }}" autocomplete="tel" maxlength="20" required>
                @error('telefone')<span class="field-error">{{ $message }}</span>@enderror

                <label for="password">Senha</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="6" required>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror

                <button class="button button-accent button-full" type="submit">Cadastrar aluno <span aria-hidden="true">↗</span></button>
                <p class="form-note">Todos os campos são obrigatórios.</p>
            </form>
        </div>
    </section>
@endsection
