<ul class="result-list">
    @foreach ($answers as $answer)
        @php($percentage = round($answer->votes_porcent ?? 0, 1))
        <li>
            <div class="result-label">
                <span class="break-word">{{ $answer->answer }}</span>
                <strong class="number">{{ number_format($percentage, $percentage == (int) $percentage ? 0 : 1, ',', '.') }}%</strong>
            </div>
            <div class="result-track" aria-hidden="true"><span style="width: {{ $percentage }}%"></span></div>
        </li>
    @endforeach
</ul>
