@extends('layouts.admin')

@section('title', 'Nova enquete')

@section('content')
    <div class="narrow stack">
        <div><a class="text-link" href="{{ route('admin.dashboard') }}">Painel de enquetes</a></div>
        <header><h1>Nova enquete</h1></header>
        @php
            $answers = array_values(is_array(old('answers')) ? old('answers') : []);
            $answers = array_pad($answers, 2, '');
        @endphp
        <form class="panel form-stack" action="{{ route('admin.polls.store') }}" method="POST">
            @csrf
            <label class="field" for="question">
                Pergunta
                <input id="question" class="control" type="text" name="question" maxlength="255" value="{{ is_string(old('question')) ? old('question') : '' }}" @error('question') aria-invalid="true" aria-describedby="question-error" @enderror required>
            </label>
            @error('question')<p id="question-error" class="error-text" role="alert">{{ $message }}</p>@enderror
            <fieldset class="fieldset" aria-describedby="answers-help">
                <legend>Opções de resposta</legend>
                <p id="answers-help" class="muted small form-help">Inclua pelo menos duas opções.</p>
                @error('answers')<p class="error-text" role="alert">{{ $message }}</p>@enderror
                <div id="answer-options" class="options">
                    @foreach ($answers as $index => $answer)
                        <div class="option-edit">
                            <label class="field">
                                <span>Opção {{ $index + 1 }}</span>
                                <input class="control" type="text" name="answers[]" maxlength="255" value="{{ is_string($answer) ? $answer : '' }}" @error('answers.' . $index) aria-invalid="true" aria-describedby="answer-error-{{ $index }}" @enderror required>
                                @error('answers.' . $index)<span id="answer-error-{{ $index }}" class="error-text small" role="alert">{{ $message }}</span>@enderror
                            </label>
                            <button class="button button-quiet" type="button" data-remove aria-label="Remover opção {{ $index + 1 }}" hidden>Remover</button>
                        </div>
                    @endforeach
                </div>
            </fieldset>
            <div><button id="add-option" class="button" type="button" hidden>Adicionar opção</button></div>
            <div class="actions">
                <button class="button button-primary" type="submit">Publicar enquete</button>
                <a class="button button-quiet" href="{{ route('admin.dashboard') }}">Cancelar</a>
            </div>
        </form>
    </div>

    <template id="option-template">
        <div class="option-edit">
            <label class="field"><span></span><input class="control" type="text" name="answers[]" maxlength="255" required></label>
            <button class="button button-quiet" type="button" data-remove>Remover</button>
        </div>
    </template>
@endsection

@push('scripts')
<script>
    const options = document.getElementById('answer-options');
    const add = document.getElementById('add-option');
    const template = document.getElementById('option-template');

    function updateOptions() {
        Array.from(options.children).forEach((row, index) => {
            const label = row.querySelector('label span');
            const button = row.querySelector('[data-remove]');
            label.textContent = 'Opção ' + (index + 1);
            button.setAttribute('aria-label', 'Remover opção ' + (index + 1));
            button.hidden = options.children.length <= 2;
        });
    }

    add.hidden = false;
    add.addEventListener('click', () => {
        options.append(template.content.cloneNode(true));
        updateOptions();
        options.lastElementChild.querySelector('input').focus();
    });
    options.addEventListener('click', event => {
        const button = event.target.closest('[data-remove]');
        if (!button || options.children.length <= 2) return;
        const row = button.closest('.option-edit');
        const nearby = row.nextElementSibling || row.previousElementSibling;
        row.remove();
        updateOptions();
        nearby.querySelector('input').focus();
    });
    updateOptions();
</script>
@endpush
