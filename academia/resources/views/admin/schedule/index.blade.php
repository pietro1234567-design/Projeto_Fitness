@extends('layouts.app')

@section('title', 'Gerenciar aulas')

@section('content')
    <section class="section-wrap admin-content">
        <a class="back-link" href="{{ route('admin.dashboard') }}">← Voltar ao painel</a>
        <div class="admin-title-row"><div><p class="section-kicker">PAINEL / AGENDA</p><h1>Gerenciar aulas<span>.</span></h1></div></div>
        <div class="admin-schedule-list">
            @forelse ($classes as $class)
                <article class="admin-schedule-row">
                    <div><span class="schedule-category">{{ $class['modality']['name'] }}</span><strong>{{ $class['name'] }}</strong><small>{{ $class['teacher']['name'] }} · {{ \Illuminate\Support\Carbon::parse($class['date'])->format('d/m/Y') }} às {{ $class['time'] }}</small></div>
                    <span class="status-pill {{ $class['status'] === 'scheduled' ? 'status-active' : 'status-inactive' }}">{{ $class['status'] === 'scheduled' ? 'Agendada' : ($class['status'] === 'cancelled' ? 'Cancelada' : 'Realizada') }}</span>
                    @if ($class['status'] === 'scheduled')
                        <form method="POST" action="{{ route('admin.aulas.cancelar', $class['id']) }}" onsubmit="return confirm('Cancelar esta aula? As reservas existentes serão mantidas, mas novas reservas serão bloqueadas.')">
                            @csrf
                            <button class="table-link table-delete" type="submit">Cancelar aula</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="empty-state"><p class="section-kicker">AGENDA VAZIA</p><h2>Nenhuma aula cadastrada.</h2></div>
            @endforelse
        </div>
    </section>
@endsection
