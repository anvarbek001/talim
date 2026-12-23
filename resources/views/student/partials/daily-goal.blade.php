{{--
    Kunlik maqsad va streak.
    Parametrlar: $activity — LearningActivityService::summary(), $compact — faqat qisqa ko'rinish.
--}}
@php($compact ??= false)
<div class="goal-widget {{ $compact ? 'is-compact' : '' }}">
    <div class="goal-streak" title="{{ __('Eng uzun seriya: :days kun', ['days' => $activity['bestStreak']]) }}">
        <i class="bi bi-fire {{ $activity['streak'] > 0 ? 'is-on' : '' }}"></i>
        <div>
            <div class="goal-streak-num">{{ $activity['streak'] }}</div>
            <div class="goal-label">{{ __('kunlik seriya') }}</div>
        </div>
    </div>
    <div class="goal-progress">
        <div class="goal-label">
            {{ __('Bugungi maqsad') }}: <b>{{ min($activity['today'], $activity['goal']) }}/{{ $activity['goal'] }}</b> {{ __('savol') }}
            @if ($activity['goalReached'])
                <i class="bi bi-check-circle-fill goal-done"></i>
            @endif
        </div>
        <div class="goal-bar"><span style="width: {{ $activity['percent'] }}%"></span></div>
        @unless ($compact)
            <div class="goal-week">
                @foreach ($activity['week'] as $day)
                    <span class="goal-day {{ $day['reached'] ? 'is-reached' : ($day['count'] > 0 ? 'is-partial' : '') }}"
                        title="{{ $day['date']->format('d.m') }}: {{ $day['count'] }}">{{ mb_substr($day['date']->translatedFormat('D'), 0, 2) }}</span>
                @endforeach
            </div>
        @endunless
    </div>
</div>

@once
    <style>
        .goal-widget { display: flex; gap: 18px; align-items: center; padding: 14px 18px; border-radius: 16px; background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow-sm); }
        .goal-widget.is-compact { padding: 10px 14px; }
        .goal-streak { display: flex; align-items: center; gap: 8px; }
        .goal-streak i { font-size: 1.8rem; color: var(--muted); }
        .goal-streak i.is-on { color: #FF7A1A; }
        .goal-streak-num { font-size: 1.35rem; font-weight: 800; line-height: 1; }
        .goal-label { font-size: .8rem; color: var(--muted); }
        .goal-progress { flex: 1; min-width: 160px; }
        .goal-bar { height: 8px; border-radius: 8px; background: var(--bg-soft); overflow: hidden; margin-top: 6px; }
        .goal-bar span { display: block; height: 100%; background: var(--mint); border-radius: 8px; }
        .goal-done { color: var(--mint); }
        .goal-week { display: flex; gap: 6px; margin-top: 10px; }
        .goal-day { width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: .7rem; background: var(--bg-soft); color: var(--muted); }
        .goal-day.is-partial { background: var(--amber-soft); color: var(--amber); }
        .goal-day.is-reached { background: var(--mint); color: #fff; }
        @media (max-width: 480px) {
            .goal-widget:not(.is-compact) { flex-direction: column; align-items: stretch; gap: 12px; }
            .goal-progress { min-width: 0; }
            .goal-day { flex: 1 1 0; width: auto; min-width: 0; }
        }
    </style>
@endonce
