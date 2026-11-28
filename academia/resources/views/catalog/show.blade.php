@extends('layouts.app')

@section('title', $item['name'])

@section('content')
    <section class="detail-hero section-wrap{{ $type === 'modalities' ? ' detail-hero--modality detail-hero--' . $item['slug'] : '' }}">
        <a class="back-link" href="{{ route($type === 'teachers' ? 'professores.index' : ($type === 'plans' ? 'planos.index' : 'modalidades.index')) }}">← Voltar para {{ mb_strtolower($title) }}</a>
        <div class="detail-grid">
            <div class="detail-copy">
                <p class="section-kicker">PULSO FITNESS / {{ mb_strtoupper($title) }}</p>
                <h1>{{ $item['name'] }}<span>.</span></h1>
                @if ($type === 'teachers')
                    <p class="detail-area-label"><span>ÁREA DE ATUAÇÃO</span>{{ $item['area'] ?? implode(' · ', $item['specialties']) }}</p>
                    <p class="detail-lead">{{ $item['biography'] }}</p>
                    <div class="tag-list">@foreach ($item['specialties'] as $specialty)<span class="tag">{{ $specialty }}</span>@endforeach</div>
                    <a class="button button-dark detail-button" href="{{ route('agendamentos.index') }}">Agende com nosso time <span aria-hidden="true">↗</span></a>
                @elseif ($type === 'plans')
                    <p class="detail-lead">{{ $item['description'] }}</p>
                    <p class="detail-price"><span>R$</span>{{ number_format($item['price'], 2, ',', '.') }}<small>/ {{ $item['periodicity'] }}</small></p>
                    <ul class="benefit-list benefit-list-dark">@foreach ($item['benefits'] as $benefit)<li><span>✓</span>{{ $benefit }}</li>@endforeach</ul>
                    <p class="detail-note">Fidelidade mínima de 3 meses.</p>
                    <a class="button button-dark detail-button" href="{{ route('agendamentos.index') }}">Comece a treinar <span aria-hidden="true">↗</span></a>
                @else
                    <p class="detail-lead">{{ $item['description'] }}</p>
                    @if (filled($item['details']))<p class="body-copy">{{ $item['details'] }}</p>@endif
                    @if ($type === 'modalities' && filled($item['mantra'] ?? null))
                        <blockquote class="detail-mantra">
                            <span>PRINCÍPIO PULSO / CONSTÂNCIA</span>
                            <p>{{ $item['mantra'] }}</p>
                        </blockquote>
                    @endif
                    <a class="button button-dark detail-button" href="{{ route('agendamentos.index') }}">Encontre uma aula <span aria-hidden="true">↗</span></a>
                @endif
            </div>
            <div class="detail-image{{ $type === 'modalities' ? ' detail-image--modality detail-image--' . $item['slug'] : '' }}">
                @if ($type === 'teachers')
                    <img src="{{ $item['photo'] }}" alt="Foto de {{ $item['name'] }}">
                @elseif ($type === 'modalities')
                    <img src="{{ $item['image'] }}" alt="{{ $item['slug'] === 'musculacao' ? 'Atleta se preparando para um exercício de força' : 'Aula de ' . $item['name'] }}">
                    <span class="detail-image-index" aria-hidden="true">PULSO / MOVIMENTO <span>EVOLUÇÃO DIÁRIA</span></span>
                    <span class="detail-image-caption" aria-hidden="true">{{ mb_strtoupper($item['name']) }} <span>EVOLUÇÃO COM INTENÇÃO</span></span>
                    <span class="detail-image-orbit" aria-hidden="true"><span></span></span>
                @else
                    <div class="detail-plan-art"><span>SEU</span><strong>PRÓXIMO<br>PASSO</strong><span>COMEÇA AQUI. ✳</span></div>
                @endif
            </div>
        </div>
    </section>

    @if ($type === 'teachers' && filled($item['class_image'] ?? null))
        <section class="coach-session-section section-wrap" aria-labelledby="coach-session-title">
            <div class="coach-session-copy">
                <p class="section-kicker">AULA EM FOCO / {{ mb_strtoupper($item['area'] ?? 'ESPECIALIDADE') }}</p>
                <h2 id="coach-session-title">{{ $item['class_name'] }}</h2>
                <p>{{ $item['class_description'] }}</p>
                @if (filled($item['class_focus'] ?? []))
                    <div class="coach-session-focus" aria-label="Focos da aula">
                        @foreach ($item['class_focus'] as $focus)<span>{{ $focus }}</span>@endforeach
                    </div>
                @endif
                @if (filled($item['class_dosage'] ?? null))
                    <div class="coach-session-dosage">
                        <span>SUGESTÃO DE PRÁTICA</span>
                        <strong>{{ $item['class_dosage'] }}</strong>
                    </div>
                @endif
                <a class="text-link" href="{{ route('agendamentos.index') }}">Ver horários disponíveis <span aria-hidden="true">↗</span></a>
                <small class="coach-session-note">Aula demonstrativa. A orientação e as atividades devem ser adaptadas por um profissional à sua necessidade.</small>
            </div>
            <figure class="coach-session-image coach-session-image--{{ $item['class_visual'] ?? 'functional' }}">
                <img src="{{ $item['class_image'] }}" alt="Exemplo de aula: {{ $item['class_name'] }}" loading="lazy">
                <div class="coach-motion" aria-hidden="true">
                    <span class="coach-motion-orbit"></span>
                    <svg viewBox="0 0 120 100" fill="none">
                        @if (($item['class_visual'] ?? '') === 'cycling')
                            <g class="coach-motion-equipment">
                                <circle cx="27" cy="72" r="18"/><circle cx="91" cy="72" r="18"/>
                                <path d="m27 72 22-29 17 29H27l14-20h29l21 20M49 43h-9m25 29 11-35"/>
                            </g>
                        @elseif (($item['class_visual'] ?? '') === 'strength')
                            <g class="coach-motion-equipment">
                                <path d="M17 33h86M24 24v18m-7-13v8m79-13v18m7-13v8"/>
                            </g>
                        @elseif (($item['class_visual'] ?? '') === 'pilates')
                            <g class="coach-motion-equipment">
                                <path d="M13 81h94M24 85h72"/>
                            </g>
                        @else
                            <g class="coach-motion-equipment">
                                <path d="M17 78h17v-9h17v-9h17v-9h17v-9h18"/>
                            </g>
                        @endif
                        <g class="coach-motion-person">
                            <circle cx="61" cy="19" r="7"/>
                            <path d="m58 27-9 24 12 10 12-18m-24 8-14 12m26-2-9 17m9-17 15 13m-15-13-2 22"/>
                        </g>
                    </svg>
                    <span class="coach-motion-label">MOVIMENTO EM FOCO</span>
                </div>
                <figcaption><span>EXERCÍCIO EM DESTAQUE / PULSO</span><strong>{{ mb_strtoupper($item['class_name']) }}</strong></figcaption>
            </figure>
        </section>
    @endif

    @if ($type === 'modalities' && $classes !== [])
        <section class="section-wrap related-classes">
            <div class="section-heading"><div><p class="section-kicker">NA AGENDA</p><h2>Próximas aulas<span>.</span></h2></div><a class="text-link" href="{{ route('agendamentos.index') }}">Ver agenda completa <span aria-hidden="true">↗</span></a></div>
            <div class="related-list">
                @foreach ($classes as $class)
                    <div class="related-row"><strong>{{ $class['name'] }}</strong><span>{{ $class['teacher']['name'] }}</span><span>{{ \Illuminate\Support\Carbon::parse($class['date'])->format('d/m/Y') }} · {{ $class['time'] }}</span><a class="text-link" href="{{ route('agendamentos.index', ['aula' => $class['id']]) }}">{{ $class['spots_left'] }} vagas · Reservar →</a></div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
