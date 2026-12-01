@extends('layouts.app')

@section('title', 'Votação')

@section('content')
    <div class="narrow stack">
        <div><a class="text-link" href="{{ route('polls.index') }}">Todas as enquetes</a></div>
        <header>
            @if ($poll->is_verified)<p class="status">Enquete verificada</p>@endif
            <h1>{{ $poll->question }}</h1>
        </header>

        @if ($hasVoted)
            @unless (session('success'))
                <p class="panel muted">Você já votou nesta enquete. Veja o resultado abaixo.</p>
            @endunless
        @else
            <form class="panel form-stack" action="{{ route('polls.vote') }}" method="POST">
                @csrf
                <input type="hidden" name="poll_id" value="{{ $poll->id }}">
                <fieldset class="fieldset" @error('answer_id') aria-describedby="vote-error" @enderror>
                    <legend>Escolha uma opção</legend>
                    <div class="options">
                        @foreach ($poll->answers as $answer)
                            <label class="option">
                                <input type="radio" name="answer_id" value="{{ $answer->id }}" @checked(old('answer_id') == $answer->id) required>
                                <span>{{ $answer->answer }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                @error('answer_id')<p id="vote-error" class="error-text" role="alert">{{ $message }}</p>@enderror
                <div><button class="button button-primary" type="submit">Registrar voto</button></div>
            </form>
        @endif

        <section class="panel stack" aria-labelledby="results-title">
            <div class="result-heading">
                <h2 id="results-title">Resultado</h2>
                <span class="muted number">{{ $poll->answers_count }} {{ $poll->answers_count === 1 ? 'voto' : 'votos' }}</span>
            </div>
            @include('polls.results', ['answers' => $poll->answers])
        </section>
    </div>
@endsection
