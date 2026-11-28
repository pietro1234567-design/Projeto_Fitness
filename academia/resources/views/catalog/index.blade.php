@extends('layouts.app')

@section('title', $title)

@section('content')
    <section class="page-hero section-wrap">
        <p class="section-kicker">PULSO FITNESS / {{ mb_strtoupper($title) }}</p>
        <h1>{{ $title }} que<br>movem você<span>.</span></h1>
        <p class="page-lead">
            @if ($type === 'teachers')Conheça as pessoas que vão estar ao seu lado em cada conquista.
            @elseif ($type === 'plans')Opções flexíveis para fazer do cuidado com você parte da rotina.
            @elseUma modalidade para cada objetivo, energia e momento da sua jornada.
            @endif
        </p>
    </section>

    <section class="section-wrap listing-section">
        @if ($items === [])
            <div class="empty-state"><p class="section-kicker">EM BREVE</p><h2>Estamos preparando novidades.</h2><p>Volte para conferir as próximas {{ mb_strtolower($title) }}.</p></div>
        @elseif ($type === 'plans')
            <div class="plan-grid catalog-plans">
                @foreach ($items as $item)
                    <article class="plan-card {{ $item['slug'] === 'intermediario' ? 'plan-featured' : '' }}">
                        @if ($item['slug'] === 'intermediario')<span class="plan-tag">O MAIS ESCOLHIDO</span>@endif
                        <p class="plan-name">{{ $item['name'] }}</p><p class="plan-description">{{ $item['description'] }}</p>
                        <p class="plan-price"><span>R$</span>{{ number_format($item['price'], 2, ',', '.') }}<small>/ {{ $item['periodicity'] }}</small></p>
                        <ul class="benefit-list">@foreach ($item['benefits'] as $benefit)<li><span>✓</span>{{ $benefit }}</li>@endforeach</ul>
                        <a class="button button-dark" href="{{ route('planos.show', $item['slug']) }}">Ver detalhes <span aria-hidden="true">↗</span></a>
                    </article>
                @endforeach
            </div>
            <p class="plan-footnote dark-footnote">Todos os planos possuem fidelidade mínima de 3 meses.</p>
        @elseif ($type === 'teachers')
            <p class="coach-catalog-note">Os perfis e exemplos de aula são demonstrativos. Confira as especialidades de cada profissional.</p>
            <div class="coach-grid catalog-coaches">
                @foreach ($items as $item)
                    <a class="coach-card" href="{{ route('professores.show', $item['slug']) }}">
                        <div class="coach-photo"><img src="{{ $item['photo'] }}" alt="Foto de {{ $item['name'] }}" loading="lazy"><span class="card-arrow" aria-hidden="true">↗</span></div>
                        <div class="coach-info"><div><h3>{{ $item['name'] }}</h3><p class="coach-area">{{ $item['area'] ?? 'Profissional PULSO' }}</p><p class="coach-specialties">{{ implode(' · ', $item['specialties']) }}</p></div><span class="coach-arrow" aria-hidden="true">↗</span></div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="modality-grid catalog-modalities">
                @foreach ($items as $index => $item)
                    <a class="modality-card" href="{{ route('modalidades.show', $item['slug']) }}">
                        <div class="modality-photo"><img src="{{ $item['image'] }}" alt="" loading="lazy"><span class="card-index">0{{ $index + 1 }}</span><span class="card-arrow" aria-hidden="true">↗</span></div>
                        <div class="modality-info"><h3>{{ $item['name'] }}</h3><p>{{ $item['description'] }}</p></div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
