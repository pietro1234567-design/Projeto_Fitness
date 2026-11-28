@extends('layouts.app')

@section('title', 'Painel administrativo')

@section('content')
    <section class="page-hero section-wrap admin-hero">
        <p class="section-kicker">PULSO FITNESS / PAINEL</p>
        <h1>O espaço de<br>quem faz a <span>PULSO.</span></h1>
        <p class="page-lead">Gerencie as informações que aparecem no site e acompanhe a agenda de aulas.</p>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="text-button" type="submit">Sair do painel ↗</button></form>
    </section>
    <section class="section-wrap admin-dashboard">
        <a class="admin-tile" href="{{ route('admin.professores.index') }}"><span>0{{ $counts['teachers'] }}</span><strong>Professores</strong><small>Gerenciar equipe →</small></a>
        <a class="admin-tile" href="{{ route('admin.planos.index') }}"><span>0{{ $counts['plans'] }}</span><strong>Planos</strong><small>Gerenciar planos →</small></a>
        <a class="admin-tile" href="{{ route('admin.modalidades.index') }}"><span>0{{ $counts['modalities'] }}</span><strong>Modalidades</strong><small>Gerenciar modalidades →</small></a>
        <a class="admin-tile" href="{{ route('admin.aulas.index') }}"><span>0{{ $counts['classes'] }}</span><strong>Aulas</strong><small>Ver agenda e cancelamentos →</small></a>
        <a class="admin-tile" href="{{ route('admin.alunos.index') }}"><span>0{{ $counts['students'] }}</span><strong>Alunos cadastrados</strong><small>Gerenciar registros →</small></a>
        <a class="admin-tile" href="{{ route('admin.professores-cadastrados.index') }}"><span>0{{ $counts['professors'] }}</span><strong>Professores cadastrados</strong><small>Gerenciar registros →</small></a>
    </section>
@endsection
