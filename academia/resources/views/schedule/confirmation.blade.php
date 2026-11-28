@extends('layouts.app')

@section('title', 'Reserva confirmada')

@section('content')
    <section class="confirmation-wrap section-wrap">
        <div class="confirmation-card">
            <div class="confirmation-icon" aria-hidden="true">✓</div>
            <p class="section-kicker">TÁ CONFIRMADO</p>
            <h1>Tem uma aula<br>esperando por <span>você.</span></h1>
            <p class="detail-lead">Sua vaga em <strong>{{ $booking['class_name'] }}</strong> está reservada para {{ \Illuminate\Support\Carbon::parse($booking['date'])->format('d/m/Y') }}, às {{ $booking['time'] }}.</p>
            <p class="confirmation-note">Guarde esta confirmação. Se precisar cancelar, use o botão abaixo; a vaga será liberada para outra pessoa.</p>
            @if (session('booking_error'))<p class="field-error" role="alert">{{ session('booking_error') }}</p>@endif
            <div class="confirmation-actions">
                <a class="button button-dark" href="{{ route('agendamentos.index') }}">Ver outras aulas <span aria-hidden="true">↗</span></a>
                <form method="POST" action="{{ route('agendamentos.cancelar') }}">
                    @csrf
                    <input type="hidden" name="booking_token" value="{{ $booking['token'] }}">
                    <button class="button button-quiet" type="submit">Cancelar esta reserva</button>
                </form>
            </div>
            <a class="back-link" href="{{ route('home') }}">← Voltar para o início</a>
        </div>
    </section>
@endsection
