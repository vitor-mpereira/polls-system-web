@extends('layouts.admin')

@section('title', 'Painel de administração')

@section('content')
    <header class="page-head">
        <div>
            <h1>Painel de enquetes</h1>
            <p class="muted">Publique perguntas e modere as enquetes existentes.</p>
        </div>
        <a class="button button-primary" href="{{ route('admin.polls.create') }}">Nova enquete</a>
    </header>

    <dl class="summary" aria-label="Resumo das enquetes">
        <div><dt>Enquetes</dt><dd class="display-number">{{ $polls->count() }}</dd></div>
        <div><dt>Votos</dt><dd class="display-number">{{ $polls->sum('answers_count') }}</dd></div>
        <div><dt>Verificadas</dt><dd class="display-number">{{ $polls->where('is_verified', true)->count() }}</dd></div>
    </dl>

    <section aria-labelledby="admin-list">
        <header class="section-head"><h2 id="admin-list">Enquetes cadastradas</h2></header>
        <div class="stack">
            @forelse ($polls as $poll)
                <article class="panel admin-row">
                    <div>
                        <h2>{{ $poll->question }}</h2>
                        <details class="small">
                            <summary>{{ $poll->answers->count() }} opções de resposta</summary>
                            <ul class="answer-lines">
                                @foreach ($poll->answers as $answer)
                                    <li>{{ $answer->answer }} · {{ $answer->votes }} {{ $answer->votes === 1 ? 'voto' : 'votos' }}</li>
                                @endforeach
                            </ul>
                        </details>
                    </div>
                    <div class="admin-meta">
                        <p class="status {{ $poll->is_verified ? '' : 'status-pending' }}">{{ $poll->is_verified ? 'Verificada' : 'Pendente de verificação' }}</p>
                        <p class="muted small number">{{ $poll->answers_count }} {{ $poll->answers_count === 1 ? 'voto' : 'votos' }}</p>
                        <p class="muted small break-word">{{ $poll->user->name ?? 'Anônimo' }} · <time datetime="{{ $poll->created_at->toAtomString() }}">{{ $poll->created_at->format('d/m/Y') }}</time></p>
                    </div>
                    <div class="actions">
                        <a class="button button-quiet" href="{{ route('polls.show', $poll) }}" aria-label="Abrir enquete: {{ $poll->question }}">Abrir</a>
                        <form action="{{ route('admin.polls.verify', $poll) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="button" type="submit">{{ $poll->is_verified ? 'Remover verificação' : 'Verificar' }}</button>
                        </form>
                        <form action="{{ route('admin.polls.destroy', $poll) }}" method="POST" onsubmit="return confirm('Excluir esta enquete e todos os votos?');">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger" type="submit" aria-label="Excluir enquete: {{ $poll->question }}">Excluir</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="panel muted">Nenhuma enquete cadastrada. Use Nova enquete para publicar a primeira.</p>
            @endforelse
        </div>
    </section>
@endsection
