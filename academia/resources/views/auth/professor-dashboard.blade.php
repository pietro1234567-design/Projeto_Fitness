@extends('layouts.app')

@section('title', 'Área do professor')

@section('content')
    <section class="page-hero section-wrap">
        <p class="section-kicker">ÁREA DO PROFESSOR</p>
        <h1>Olá, {{ $professor->nome }}<span>.</span></h1>
        <p class="page-lead">Especialidade: {{ $professor->especialidade }}.</p>
        <form method="POST" action="{{ route('professor.logout') }}">
            @csrf
            <button class="text-button" type="submit">Sair ↗</button>
        </form>
    </section>
    <section class="section-wrap admin-dashboard">
        <a class="admin-tile" href="{{ route('aulas.index') }}"><span>01</span><strong>Agenda de aulas</strong><small>Consultar horários →</small></a>
        <a class="admin-tile" href="{{ route('professores.index') }}"><span>02</span><strong>Equipe</strong><small>Ver professores →</small></a>
    </section>
@endsection
