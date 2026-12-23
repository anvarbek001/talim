{{-- Bosh sahifadagi o'quv bloki: kunlik maqsad, takrorlash, guruh vazifalari va Telegram eslatmalari. --}}
<div class="learn-grid fade-up" style="animation-delay:.04s;">
    @include('student.partials.daily-goal', ['activity' => $activity])

    <a href="{{ route('student-review.index') }}" class="learn-card {{ $reviewDue > 0 ? 'is-alert' : '' }}">
        <i class="bi bi-arrow-repeat"></i>
        <div>
            <div class="learn-card-title">{{ __('Xatolar ustida ishlash') }}</div>
            <div class="learn-card-sub">
                {{ $reviewDue > 0 ? __(':count ta savol takrorlashni kutmoqda', ['count' => $reviewDue]) : __("Bugun takrorlash yo'q") }}
            </div>
        </div>
    </a>

    @if ($telegram['available'])
        @if ($telegram['linked'])
            <div class="learn-card">
                <i class="bi bi-telegram"></i>
                <div>
                    <div class="learn-card-title">{{ __('Telegram ulangan') }}</div>
                    <form method="POST" action="{{ route('telegram-link.destroy') }}" class="learn-card-sub">
                        @csrf
                        @method('DELETE')
                        {{ __('Eslatmalar keladi.') }} <button type="submit" class="learn-link">{{ __("O'chirish") }}</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('telegram-link.redirect') }}" class="learn-card" target="_blank" rel="noopener">
                <i class="bi bi-telegram"></i>
                <div>
                    <div class="learn-card-title">{{ __("Telegram'ni ulash") }}</div>
                    <div class="learn-card-sub">{{ __("Yangi vazifa va muddatlar haqida eslatma oling") }}</div>
                </div>
            </a>
        @endif
    @endif
</div>

@if ($assignments->isNotEmpty())
    <div class="card fade-up" style="animation-delay:.05s;">
        <div class="card-head">
            <div class="card-title"><i class="bi bi-journal-check"></i> {{ __('Vazifalarim') }}</div>
            <a href="{{ route('student-groups.index') }}" class="card-link">{{ __('Guruhlarim') }}</a>
        </div>
        @foreach ($assignments as $row)
            @php($assignment = $row['assignment'])
            <div class="lb-row">
                <div class="lb-avatar" style="background:{{ $assignment->isOverdue() ? 'var(--coral-soft)' : 'var(--amber-soft)' }};color:{{ $assignment->isOverdue() ? 'var(--coral)' : '#8A6100' }};">
                    <i class="bi bi-alarm" style="font-size:.85rem;"></i>
                </div>
                <div class="lb-name">
                    {{ $assignment->testable->title }}
                    <div style="font-size:.76rem;color:var(--muted);">
                        {{ $assignment->group->name }} · {{ __('Muddat') }}: {{ $assignment->due_at->format('d.m H:i') }}
                        @if ($assignment->isOverdue())
                            · {{ __("muddati o'tgan") }}
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('student-tests.start', [$row['type'], $assignment->testable_id]) }}">
                    @csrf
                    <button type="submit" class="learn-start">{{ __('Boshlash') }}</button>
                </form>
            </div>
        @endforeach
    </div>
@endif

<style>
    .learn-grid { display: grid; grid-template-columns: minmax(260px, 1.4fr) repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 18px; }
    .learn-card { display: flex; gap: 12px; align-items: center; padding: 14px 18px; border-radius: 16px; background: var(--card); border: 1px solid var(--line); box-shadow: var(--shadow-sm); color: var(--text); text-decoration: none; }
    .learn-card > i { font-size: 1.6rem; color: var(--primary); }
    .learn-card.is-alert { border-color: var(--coral); }
    .learn-card.is-alert > i { color: var(--coral); }
    .learn-card-title { font-weight: 700; }
    .learn-card-sub { font-size: .8rem; color: var(--muted); margin: 0; }
    .learn-link { border: 0; background: none; padding: 0; color: var(--primary); font-weight: 600; text-decoration: underline; }
    .learn-start { border: 0; border-radius: 10px; padding: 6px 14px; background: var(--primary); color: #fff; font-weight: 700; font-size: .8rem; }
    /* Tor ekranda kunlik maqsad butun qatorni egallaydi, qolgan kartalar sig'ganicha teriladi. */
    @media (max-width: 1280px) {
        .learn-grid { display: flex; flex-wrap: wrap; }
        .learn-grid .learn-card { flex: 1 1 220px; min-width: 0; }
        .learn-grid .goal-widget { flex: 1 1 100%; min-width: 0; }
    }
</style>
