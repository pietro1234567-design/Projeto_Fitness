@extends('layouts.app')

@section('title', 'Agende sua aula')

@section('content')
    <section class="page-hero section-wrap">
        <p class="section-kicker">PULSO FITNESS / AGENDA</p>
        <h1>Um lugar na aula.<br>Um passo pra <span>você.</span></h1>
        <p class="page-lead">Escolha sua próxima aula e venha sentir a PULSO de perto. É só preencher seus dados para reservar.</p>
    </section>

    <section class="section-wrap schedule-layout">
        <div class="schedule-list">
            <div class="list-heading"><div><p class="section-kicker">NO SEU TEMPO</p><h2>Aulas disponíveis</h2></div><span class="results-count">{{ count($classes) }} aulas</span></div>
            @forelse ($classes as $class)
                <article class="schedule-card">
                    <div class="schedule-date"><strong>{{ \Illuminate\Support\Carbon::parse($class['date'])->format('d') }}</strong><span>{{ mb_strtoupper(\Illuminate\Support\Carbon::parse($class['date'])->translatedFormat('M')) }}</span></div>
                    <div class="schedule-info"><span class="schedule-category">{{ $class['modality']['name'] }}</span><h3>{{ $class['name'] }}</h3><p>com {{ $class['teacher']['name'] }}</p></div>
                    <div class="schedule-time"><strong>{{ $class['time'] }}</strong><span>{{ \Illuminate\Support\Carbon::parse($class['date'])->format('d/m/Y') }}</span></div>
                    <div class="schedule-spots {{ $class['spots_left'] <= 2 ? 'spots-low' : '' }}"><strong>{{ $class['spots_left'] }}</strong><span>{{ $class['spots_left'] === 1 ? 'vaga' : 'vagas' }}</span></div>
                </article>
            @empty
                <div class="empty-state"><p class="section-kicker">AGENDA EM MOVIMENTO</p><h2>Novas aulas em breve.</h2><p>Estamos organizando a próxima programação. Volte em breve.</p></div>
            @endforelse
        </div>

        <aside class="booking-panel" id="reservar">
            <p class="section-kicker">RESERVE SEU LUGAR</p>
            <h2>Uma aula pode<br>mudar o dia<span>.</span></h2>
            <form method="POST" action="{{ route('agendamentos.store') }}" class="form-stack">
                @csrf
                <label for="class_id">Escolha a aula</label>
                <select id="class_id" name="class_id" required @disabled($availableClasses === [])>
                    <option value="">Selecione uma aula</option>
                    @foreach ($availableClasses as $class)
                        <option value="{{ $class['id'] }}" @selected(old('class_id', request('aula')) === $class['id'])>
                            {{ $class['modality']['name'] }} · {{ $class['teacher']['name'] }} · {{ \Illuminate\Support\Carbon::parse($class['date'])->format('d/m') }} às {{ $class['time'] }} · {{ $class['spots_left'] }} vagas
                        </option>
                    @endforeach
                </select>
                @error('class_id')<span class="field-error">{{ $message }}</span>@enderror
                <label for="student_name">Seu nome completo</label>
                <input id="student_name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="120" required>
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
                <label for="student_email">Seu e-mail</label>
                <input id="student_email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
                <button class="button button-accent button-full" type="submit" @disabled($availableClasses === [])>Agendar minha aula <span aria-hidden="true">↗</span></button>
                <p class="form-note">Sua vaga fica reservada assim que você confirmar.</p>
            </form>
        </aside>
    </section>
@endsection
