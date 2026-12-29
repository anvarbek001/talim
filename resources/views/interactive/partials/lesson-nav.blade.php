{{-- O'quv dasturidagi qo'shni paragraflar. --}}
@if (($previous ?? null) || ($next ?? null))
    <nav class="im-lessons" aria-label="{{ __('Mavzular') }}">
        @foreach ([[$previous, __('Oldingi mavzu'), 'prev'], [$next, __('Keyingi mavzu'), 'next']] as [$lesson, $caption, $rel])
            @if ($lesson)
                <a href="{{ $lesson['url'] }}" rel="{{ $rel }}" class="card im-lesson-{{ $rel }}">
                    <small>{{ $caption }}</small>
                    <strong>{{ $lesson['title'] }}</strong>
                </a>
            @endif
        @endforeach
    </nav>
    <style>
        .im-lessons { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 18px; }
        .im-lessons a { display: flex; flex-direction: column; gap: 3px; margin: 0; padding: 14px 18px; color: var(--text); text-decoration: none; transition: border-color .2s; }
        .im-lessons a:hover { border-color: var(--primary); }
        .im-lessons small { color: var(--primary); font-weight: 600; }
        .im-lessons strong { font-size: .95rem; line-height: 1.35; }
        .im-lesson-next { grid-column: 2; text-align: right; }
        @media (max-width: 560px) { .im-lessons { grid-template-columns: 1fr; } .im-lesson-next { grid-column: 1; } }
    </style>
@endif
