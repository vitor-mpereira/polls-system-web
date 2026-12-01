@extends('layouts.app')

@section('title', 'Enquetes públicas')

@section('content')
    <header class="hero">
        <div class="hero-content">
            <h1>Enquetes públicas</h1>
            <p>Escolha uma enquete para votar e acompanhe como as respostas se distribuem.</p>
        </div>
        <div class="hero-art" aria-hidden="true"><div class="ballot-art"><i></i><i></i><i></i></div></div>
    </header>

    <section aria-labelledby="list-title">
        <div class="section-head">
            <h2 id="list-title">Enquetes disponíveis</h2>
            <span class="muted number">{{ $polls->count() }} {{ $polls->count() === 1 ? 'enquete' : 'enquetes' }}</span>
        </div>

        @if ($polls->isEmpty())
            <p class="panel muted">Nenhuma enquete disponível no momento.</p>
        @else
            <div class="poll-grid">
                @foreach ($polls as $poll)
                    <article class="panel poll-card">
                        <header>
                            <h2><a href="{{ route('polls.show', $poll) }}">{{ $poll->question }}</a></h2>
                            @if ($poll->is_verified)
                                <p class="status">Enquete verificada</p>
                            @endif
                        </header>
                        @include('polls.results', ['answers' => $poll->answers])
                        <div class="card-footer">
                            <span class="muted number">{{ $poll->answers_count }} {{ $poll->answers_count === 1 ? 'voto' : 'votos' }}</span>
                            <a class="button button-primary" href="{{ route('polls.show', $poll) }}" aria-label="Abrir enquete: {{ $poll->question }}">Abrir enquete</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
