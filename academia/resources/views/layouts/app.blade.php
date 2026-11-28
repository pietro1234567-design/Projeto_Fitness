<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#141714">
    <title>@yield('title', 'Treino com propósito') | PULSO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fitness.css') }}?v={{ filemtime(public_path('css/fitness.css')) }}">
    @yield('head')
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="PULSO, página inicial">
            <span class="brand-mark">P</span>
            <span>PULSO<span class="brand-light"> FITNESS</span></span>
        </a>
        <nav class="main-nav" aria-label="Navegação principal">
            <a href="{{ route('modalidades.index') }}">Modalidades</a>
            <a href="{{ route('professores.index') }}">Professores</a>
            <a href="{{ route('planos.index') }}">Planos</a>
            <a href="{{ route('alunos.create') }}">Cadastro</a>
            <a href="{{ route('aluno.login') }}">Área do aluno</a>
            <a href="{{ route('professor.login') }}">Área do professor</a>
            <a class="nav-cta" href="{{ route('agendamentos.index') }}">Agendar aula <span aria-hidden="true">↗</span></a>
        </nav>
        <details class="mobile-nav">
            <summary aria-label="Abrir menu">Menu <span aria-hidden="true">☰</span></summary>
            <nav class="mobile-nav-panel" aria-label="Navegação móvel">
                <a href="{{ route('modalidades.index') }}">Modalidades</a>
                <a href="{{ route('professores.index') }}">Professores</a>
                <a href="{{ route('planos.index') }}">Planos</a>
                <a href="{{ route('alunos.create') }}">Cadastro</a>
                <a href="{{ route('aluno.login') }}">Área do aluno</a>
                <a href="{{ route('professor.login') }}">Área do professor</a>
                <a href="{{ route('agendamentos.index') }}">Agendar aula ↗</a>
            </nav>
        </details>
    </header>

    @if (session('status'))
        <div class="flash-message" role="status">{{ session('status') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <a class="brand brand-footer" href="{{ route('home') }}">
            <span class="brand-mark">P</span>
            <span>PULSO<span class="brand-light"> FITNESS</span></span>
        </a>
        <p>Seu movimento. Seu tempo. Seu próximo nível.</p>
        <div class="footer-links">
            <a href="{{ route('planos.index') }}">Planos</a>
            <a href="{{ route('alunos.create') }}">Cadastro de alunos</a>
            <a href="{{ route('agendamentos.index') }}">Agendar aula</a>
            <a href="{{ route('admin.login') }}">Área administrativa</a>
        </div>
        <small>© {{ now()->year }} PULSO Fitness. Feito para você se sentir bem.</small>
    </footer>
    <a
        class="whatsapp-float"
        href="https://wa.me/?text={{ rawurlencode('Olá! Gostaria de saber mais sobre a PULSO Fitness.') }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Fale com a PULSO pelo WhatsApp"
    >
        <span class="whatsapp-float-label" aria-hidden="true">Fale com a gente</span>
        <svg viewBox="0 0 32 32" aria-hidden="true" focusable="false">
            <path d="M16 3.2a12.1 12.1 0 0 0-10.3 18.5L4 28l6.5-1.7A12.1 12.1 0 1 0 16 3.2Z"></path>
            <path d="M12.1 10.1c-.3-.7-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.4-1.5 1.5-1.5 3.6s1.5 4.1 1.7 4.4c.2.3 2.9 4.6 7.1 6.2 3.5 1.4 4.2 1.1 5 .9.8-.1 2.5-1 2.8-2.1.3-1 .3-1.9.2-2.1-.1-.2-.4-.3-.9-.6-.5-.2-2.5-1.2-2.9-1.3-.4-.1-.7-.2-1 .3-.3.5-1.1 1.3-1.3 1.6-.2.3-.5.3-1 .1s-1.8-.7-3.4-2.1c-1.3-1.1-2.1-2.5-2.4-2.9-.2-.5 0-.7.2-1 .2-.2.5-.6.7-.8.2-.3.3-.5.5-.8.2-.3.1-.6 0-.8-.1-.2-.9-2.2-1.2-3Z"></path>
        </svg>
    </a>
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
            document.documentElement.classList.add('motion-ready');

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            document.querySelectorAll('.scroll-reveal').forEach((section) => revealObserver.observe(section));
        }
    </script>
    @yield('scripts')
</body>
</html>
