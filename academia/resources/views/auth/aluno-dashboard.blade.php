@extends('layouts.app')

@section('title', 'Área do aluno')

@section('content')
    <section class="page-hero section-wrap">
        <p class="section-kicker">ÁREA DO ALUNO</p>
        <h1>Olá, {{ $aluno->nome }}<span>.</span></h1>
        <p class="page-lead">Sua conta está ativa. Use os próximos passos para acompanhar suas aulas.</p>
        <form method="POST" action="{{ route('aluno.logout') }}">
            @csrf
            <button class="text-button" type="submit">Sair ↗</button>
        </form>
    </section>
    <section class="section-wrap admin-dashboard">
        <a class="admin-tile" href="{{ route('agendamentos.index') }}"><span>01</span><strong>Agendar aula</strong><small>Escolher horário →</small></a>
        <a class="admin-tile" href="{{ route('planos.index') }}"><span>02</span><strong>Planos</strong><small>Conhecer opções →</small></a>
    </section>
@endsection
