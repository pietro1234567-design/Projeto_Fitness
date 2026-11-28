@extends('layouts.app')

@section('title', 'Treino com propósito')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> A SUA HISTÓRIA COMEÇA AQUI</p>
            <h1 aria-label="You versus yesterday.">
                <span class="hero-title-line" aria-hidden="true">@foreach (mb_str_split('YOU VS.') as $index => $letter)<span class="hero-char" style="--char-index: {{ $index }}">{{ $letter === ' ' ? "\u{00A0}" : $letter }}</span>@endforeach</span>
                <span class="hero-title-line hero-title-line-last" aria-hidden="true"><span class="hero-accent-word">@foreach (mb_str_split('YESTERDAY.') as $index => $letter)<span class="hero-char" style="--char-index: {{ $index + 7 }}">{{ $letter }}</span>@endforeach</span></span>
            </h1>
            <p class="hero-description">Sem comparação. Sem atalhos. Só você, ficando mais forte a cada treino.</p>
            <div class="hero-actions">
                <a class="button button-accent" href="{{ route('planos.index') }}">ENCONTRE SEU PLANO <span aria-hidden="true">↗</span></a>
                <a class="text-link text-link-light" href="{{ route('agendamentos.index') }}">Experimente uma aula <span aria-hidden="true">→</span></a>
            </div>
            <div class="hero-proof">
                <div class="avatar-stack" aria-hidden="true"><span>CM</span><span>TA</span><span>JL</span></div>
                <p><strong>Treino para a vida real.</strong><br>Seu ritmo. Sua evolução.</p>
            </div>
        </div>
        <div class="hero-visual">
            <video class="hero-video" muted loop playsinline preload="none" poster="https://assets.mixkit.co/videos/52112/52112-thumb-1080-0.jpg" tabindex="-1" aria-hidden="true">
                <source src="https://assets.mixkit.co/videos/52112/52112-1080.mp4" type="video/mp4">
            </video>
            <div class="hero-image-shade" aria-hidden="true"></div>
            <div class="hero-orbit" aria-hidden="true"><span>✳</span></div>
            <div class="hero-note"><span class="note-icon">✳</span><span><strong>Uma repetição de cada vez.</strong><small>Comece de onde você está.</small></span></div>
            <div class="hero-stamp" aria-hidden="true"><span>MOVE</span><span>WITH</span><span>PURPOSE</span></div>
            <button class="hero-video-toggle" type="button" aria-label="Pausar vídeo de fundo" aria-pressed="false" hidden>
                <span class="hero-video-toggle-icon" aria-hidden="true">Ⅱ</span>
                <span class="hero-video-toggle-label">Pausar movimento</span>
            </button>
        </div>
        <div class="hero-bottom"><span>01 — MOVIMENTO COM INTENÇÃO</span><span>DESLIZE PARA DESCOBRIR ↓</span></div>
    </section>

    <div class="motion-ribbon" aria-label="Movimento, confiança e constância">
        <div class="motion-ribbon-track" aria-hidden="true">
            @for ($copy = 0; $copy < 2; $copy++)
                <span>SEU MOVIMENTO</span><span class="ribbon-star">✳</span>
                <span>SUA CONFIANÇA</span><span class="ribbon-star">✳</span>
                <span>SUA CONSTÂNCIA</span><span class="ribbon-star">✳</span>
                <span>SEU PRÓXIMO NÍVEL</span><span class="ribbon-star">✳</span>
            @endfor
        </div>
    </div>

    <section class="intro section-wrap scroll-reveal">
        <div class="section-kicker">O SEU ESPAÇO</div>
        <div class="intro-copy">
            <h2>Treino que cabe<br>na sua <span>vida.</span></h2>
            <div>
                <p>Acreditamos que cuidar de você não precisa ser complicado. Aqui, cada treino tem espaço para o seu momento, seu corpo e o que você quer conquistar.</p>
                <a class="text-link" href="{{ route('modalidades.index') }}">Descubra a PULSO <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="value-strip">
            <div><span class="value-number">01</span><strong>Do seu jeito</strong><span>Treinos para todos os níveis e objetivos.</span></div>
            <div><span class="value-number">02</span><strong>Com apoio</strong><span>Professores perto, acompanhando seu caminho.</span></div>
            <div><span class="value-number">03</span><strong>Sem pressão</strong><span>Uma comunidade que celebra cada avanço.</span></div>
        </div>
    </section>

    <section class="dark-section modalities-section scroll-reveal">
        <div class="section-wrap modalities-wrap">
            <div class="section-heading modality-heading">
                <div class="modality-heading-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> MOVIMENTO PARA TODO MUNDO</p>
                    <h2 class="modality-title"><span class="modality-title-line">Encontre seu</span><span class="modality-title-line modality-title-highlight">movimento.</span></h2>
                </div>
                <div class="modality-heading-aside">
                    <p>Quatro caminhos.<br><strong>Uma versão mais forte de você.</strong></p>
                    <a class="text-link text-link-light" href="{{ route('modalidades.index') }}">Explore as modalidades <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <div class="modality-grid">
                @foreach ($modalities as $index => $modality)
                    <a class="modality-card modality-card--{{ $modality['slug'] }}" href="{{ route('modalidades.show', $modality['slug']) }}" aria-label="{{ $modality['name'] }}: {{ $modality['description'] }}">
                        <div class="modality-photo modality-photo--{{ $modality['slug'] }}">
                            <img src="{{ $modality['image'] }}" alt="" loading="lazy">
                            <span class="modality-art" aria-hidden="true"><span></span><span></span><span></span></span>
                            <span class="modality-art-title" aria-hidden="true">{{ $modality['name'] }}</span>
                            <span class="modality-art-stamp" aria-hidden="true"></span>
                            <span class="modality-index">0{{ $index + 1 }} <span>/ 04</span></span>
                            <span class="modality-photo-label">PULSO · {{ $modality['name'] }}</span>
                            <span class="card-arrow" aria-hidden="true">↗</span>
                        </div>
                        <div class="modality-info">
                            <h3>{{ $modality['name'] }}</h3>
                            <span class="modality-description">{{ $modality['description'] }}</span>
                            <span class="modality-explore">DESCUBRA A AULA <span aria-hidden="true">↗</span></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-wrap coaches-section scroll-reveal">
        <div class="section-heading">
            <div><p class="section-kicker">GENTE QUE INSPIRA</p><h2>Conheça quem<br>treina <span>com você.</span></h2></div>
            <a class="text-link" href="{{ route('professores.index') }}">Nosso time completo <span aria-hidden="true">↗</span></a>
        </div>
        <div class="coach-grid">
            @foreach ($teachers as $teacher)
                <a class="coach-card" href="{{ route('professores.show', $teacher['slug']) }}">
                    <div class="coach-photo"><img src="{{ $teacher['photo'] }}" alt="Foto de {{ $teacher['name'] }}" loading="lazy"><span class="card-arrow" aria-hidden="true">↗</span></div>
                    <div class="coach-info"><div><h3>{{ $teacher['name'] }}</h3><p>{{ implode(' · ', $teacher['specialties']) }}</p></div><span class="coach-arrow" aria-hidden="true">↗</span></div>
                </a>
            @endforeach
        </div>
        <div class="coach-photo-gallery" aria-label="Fotos de personal trainer na academia">
            <img src="{{ asset('images/personal-trainer-1.png') }}" alt="Personal trainer na academia" loading="lazy">
            <img src="{{ asset('images/personal-trainer-2.png') }}" alt="Personal trainer orientando um treino" loading="lazy">
            <img src="{{ asset('images/personal-trainer-3.png') }}" alt="Personal trainer preparado para orientar alunos" loading="lazy">
            <img src="{{ asset('images/team-photo-4.jpg') }}" alt="Personal trainer segurando um tablet na academia" loading="lazy">
            <img src="{{ asset('images/team-photo-5.jpg') }}" alt="Instrutora orientando um exercício em grupo" loading="lazy">
            <img src="{{ asset('images/team-photo-6.jpg') }}" alt="Profissional de bem-estar conversando com uma cliente" loading="lazy">
        </div>
    </section>

    <section class="plans-section scroll-reveal">
        <div class="plans-visual" aria-hidden="true">
            <img src="{{ asset('images/plans-athlete.svg') }}" alt="" loading="lazy">
            <span class="plans-visual-label">PULSO / ESCOLHAS <span>01 — EVOLUÇÃO DIÁRIA</span></span>
            <span class="plans-visual-orbit"></span>
        </div>
        <div class="section-wrap">
            <div class="section-heading">
                <div><p class="eyebrow"><span class="eyebrow-dot"></span> UM PLANO PARA O SEU MOMENTO</p><h2>Seu próximo passo<br>começa <span>aqui.</span></h2></div>
                <a class="text-link text-link-light" href="{{ route('planos.index') }}">Ver todos os planos <span aria-hidden="true">↗</span></a>
            </div>
            <div class="plan-grid">
                @foreach ($plans as $plan)
                    <article class="plan-card {{ $plan['slug'] === 'intermediario' ? 'plan-featured' : '' }}">
                        @if ($plan['slug'] === 'intermediario')<span class="plan-tag">O MAIS ESCOLHIDO</span>@endif
                        <p class="plan-name">{{ $plan['name'] }}</p>
                        <p class="plan-description">{{ $plan['description'] }}</p>
                        <p class="plan-price"><span>R$</span>{{ number_format($plan['price'], 2, ',', '.') }}<small>/ {{ $plan['periodicity'] }}</small></p>
                        <ul class="benefit-list">
                            @foreach ($plan['benefits'] as $benefit)<li><span>✓</span>{{ $benefit }}</li>@endforeach
                        </ul>
                        <a class="button {{ $plan['slug'] === 'intermediario' ? 'button-dark' : 'button-outline-light' }}" href="{{ route('planos.show', $plan['slug']) }}">Conheça o plano <span aria-hidden="true">↗</span></a>
                    </article>
                @endforeach
            </div>
            <p class="plan-footnote">Todos os planos possuem fidelidade mínima de 3 meses.</p>
        </div>
    </section>

    <section class="closing-cta scroll-reveal">
        <div class="section-wrap closing-inner">
            <div><p class="section-kicker">VEM COM A GENTE</p><h2>O primeiro passo<br>é só <span>começar.</span></h2></div>
            <a class="button button-dark" href="{{ route('agendamentos.index') }}">Agende sua primeira aula <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        const heroVideo = document.querySelector('.hero-video');
        const heroVideoToggle = document.querySelector('.hero-video-toggle');
        const reduceHeroMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        if (heroVideo && heroVideoToggle) {
            const updateVideoToggle = () => {
                if (reduceHeroMotion.matches) {
                    heroVideoToggle.hidden = true;

                    return;
                }

                const isPaused = heroVideo.paused;
                heroVideoToggle.setAttribute('aria-pressed', String(isPaused));
                heroVideoToggle.setAttribute('aria-label', isPaused ? 'Reproduzir vídeo de fundo' : 'Pausar vídeo de fundo');
                heroVideoToggle.querySelector('.hero-video-toggle-icon').textContent = isPaused ? '▶' : 'Ⅱ';
                heroVideoToggle.querySelector('.hero-video-toggle-label').textContent = isPaused ? 'Reproduzir vídeo' : 'Pausar movimento';
                heroVideoToggle.hidden = false;
            };

            const playHeroVideo = () => {
                heroVideo.play().catch((error) => {
                    console.error('Não foi possível reproduzir o vídeo de fundo.', error);
                });
            };

            heroVideo.addEventListener('playing', () => {
                heroVideo.classList.add('is-playing');
                updateVideoToggle();
            });
            heroVideo.addEventListener('pause', () => {
                heroVideo.classList.remove('is-playing');
                updateVideoToggle();
            });
            heroVideo.addEventListener('error', () => {
                console.error('O vídeo de fundo da página inicial não pôde ser carregado.');
            }, { once: true });
            heroVideoToggle.addEventListener('click', () => {
                if (heroVideo.paused) {
                    playHeroVideo();
                } else {
                    heroVideo.pause();
                }
            });
            reduceHeroMotion.addEventListener('change', (event) => {
                if (event.matches) {
                    heroVideo.pause();
                    heroVideoToggle.hidden = true;
                } else {
                    heroVideoToggle.hidden = false;
                    playHeroVideo();
                }
            });

            if (!reduceHeroMotion.matches) {
                playHeroVideo();
            }
        }
    </script>
@endsection
