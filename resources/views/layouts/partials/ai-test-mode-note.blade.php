{{--
    SI test rejimida ishlayotgani va kunlik cheklov haqida xabar
    (qarang: App\Services\Ai\AiUsageLimiter::DAILY_LIMIT).
--}}
<div class="ai-test-note" role="note">
    <i class="bi bi-info-circle-fill"></i>
    <span>
        <b>{{ __('SI test rejimida ishlayapti.') }}</b>
        {{ __('Shu sababli har bir SI vazifasidan kuniga :v1 marta foydalanish mumkin.', ['v1' => \App\Services\Ai\AiUsageLimiter::DAILY_LIMIT]) }}
        {{ __('SI Premium obunaga bonus sifatida beriladi — obuna tugasa SI ham yopiladi.') }}
    </span>
</div>

@once
    <style>
        .ai-test-note { display: flex; align-items: flex-start; gap: 8px; margin: 10px 0 0; padding: 9px 12px; border-radius: 10px; font-size: .8rem; line-height: 1.45; color: var(--text); background: rgba(242, 169, 59, .12); border: 1px solid rgba(242, 169, 59, .35); }
        .ai-test-note i { color: #F2A93B; margin-top: 2px; }
    </style>
@endonce
