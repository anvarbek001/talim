{{--
    SI yordamchi bloki. Holat hamma sahifada bir xil: admin SI'ni yoqmagan bo'lsa
    "Tez orada", yoqqan va foydalanuvchi foydalana olsa "Ishlayapti", obunasi
    bo'lmasa "Premium obunachilar uchun". Foydalanuvchi blokni yig'ib qo'yishi
    mumkin (brauzerda eslab qolinadi).

    @param string $aiTitle     Sarlavha
    @param string $aiText      Qisqa tavsif
    @param array<int, string> $aiFeatures  Kichik "chip"lar ro'yxati
    @param string|null $aiActionUrl  (ixtiyoriy) SI sinov rejimida ochiq bo'lsa — "Sinab ko'rish" havolasi
    @param string|null $aiLiveText   (ixtiyoriy) SI yoqilganda (features.ai_enabled) ko'rsatiladigan matn
    @param string|null $aiFeature    (ixtiyoriy) AiUsageLimiter vazifa kaliti — bugun nechta qolganini ko'rsatish uchun
    @param array|null  $aiInsight    (ixtiyoriy) SI yoqilganda banner ichidagi tahlil tugmasi:
                                     ['url' => ..., 'label' => ..., 'payload' => [...]]
--}}
@php
    $aiIsLive = auth()->user()?->canUseAi() ?? false;
    // SI admin tomonidan yoqilgan, lekin foydalanuvchida obuna yo'q — SI obunaga bonus ekanini aytamiz.
    $aiLocked = ! $aiIsLive && auth()->check() && ! auth()->user()->canUseAi() && \App\Models\Setting::aiEnabled();
    $aiLockedForTeacher = $aiLocked && auth()->user()->hasRole('teacher');
    $aiOnTrial = $aiIsLive && auth()->user()->isOnAiTrial();
    $aiRemaining = $aiIsLive && ! $aiOnTrial && ! empty($aiFeature)
        ? app(\App\Services\Ai\AiUsageLimiter::class)->remainingToday($aiFeature, auth()->user())
        : null;
@endphp
<div class="ai-soon fade-up" data-ai-banner>
    <div class="ai-soon-icon"><i class="bi bi-stars"></i></div>
    <div class="ai-soon-body">
        <div class="ai-soon-head">
            @if ($aiOnTrial)
                <span class="ai-soon-badge is-trial"><i class="bi bi-gift-fill"></i> {{ __('Bepul sinov · 1 marta') }}</span>
            @elseif ($aiIsLive)
                <span class="ai-soon-badge is-live"><i class="bi bi-lightning-charge-fill"></i> {{ __('Beta · Ishlayapti') }}</span>
            @elseif ($aiLocked)
                <span class="ai-soon-badge is-premium"><i class="bi bi-gem"></i> {{ __('Premium obunachilar uchun') }}</span>
            @else
                <span class="ai-soon-badge"><i class="bi bi-hourglass-split"></i> {{ __('Tez orada') }}</span>
            @endif
            <span class="ai-soon-title">{{ $aiTitle }}</span>
            @if ($aiRemaining !== null)
                <span class="ai-soon-limit">{{ __('Bugun :limit dan :left qoldi', ['limit' => \App\Services\Ai\AiUsageLimiter::DAILY_LIMIT, 'left' => $aiRemaining]) }}</span>
            @endif
            <button type="button" class="ai-soon-toggle" data-ai-banner-toggle aria-expanded="true"
                title="{{ __('Yig\'ish / ochish') }}" aria-label="{{ __('Yig\'ish / ochish') }}"><i class="bi bi-chevron-up"></i></button>
        </div>
        <p class="ai-soon-text">{{ $aiIsLive && ! empty($aiLiveText) ? $aiLiveText : $aiText }}</p>
        @if ($aiLocked)
            <p class="ai-soon-text ai-soon-locked">
                <i class="bi bi-lock-fill"></i>
                @if (auth()->user()->ai_trial_used_at)
                    {{ __('Bepul sinovdan foydalandingiz.') }}
                @endif
                @if ($aiLockedForTeacher)
                    {{ __("SI ishga tushdi va Premium paketga bonus sifatida beriladi. Premium'ni faollashtiring — SI shu yerda ochiladi.") }}
                @else
                    {{ __("SI ishga tushdi va o'qituvchi obunasiga bonus sifatida beriladi. Biror o'qituvchiga obuna bo'ling — obuna davomida SI ochiq bo'ladi.") }}
                @endif
            </p>
        @endif
        @if (! empty($aiFeatures))
            <div class="ai-soon-chips">
                @foreach ($aiFeatures as $aiFeature)
                    <span class="ai-soon-chip"><i class="bi bi-check2"></i> {{ $aiFeature }}</span>
                @endforeach
            </div>
        @endif
        @if ($aiIsLive)
            @include('layouts.partials.ai-test-mode-note')
        @endif
        @if ($aiIsLive && ! empty($aiInsight))
            <div style="margin-top:10px;">
                @include('layouts.partials.ai-insight', ['aiUrl' => $aiInsight['url'], 'aiLabel' => $aiInsight['label'], 'aiPayload' => $aiInsight['payload'] ?? []])
            </div>
        @endif
    </div>
    @if (! empty($aiActionUrl) && (auth()->user()?->canUseAi() ?? false))
        <a href="{{ $aiActionUrl }}" class="ai-soon-btn ai-soon-btn-primary"><i class="bi bi-stars"></i> {{ __("Sinab ko'rish (beta)") }}</a>
    @elseif ($aiLockedForTeacher)
        <a href="{{ route('teacher-plans.index') }}#premium" class="ai-soon-btn ai-soon-btn-primary"><i class="bi bi-gem"></i> {{ __('Premium olish') }}</a>
    @elseif ($aiLocked)
        <a href="{{ route('student-teachers.index') }}" class="ai-soon-btn ai-soon-btn-primary"><i class="bi bi-gem"></i> {{ __("Obuna bo'lish") }}</a>
    @endif
    {{-- Claude ulash — vaqtincha yopiq (FEATURE_CLAUDE_CONNECT_ENABLED)
    @auth
        @if (auth()->user()->hasOwnClaudeKey())
            <span class="ai-soon-badge is-live" title="SI sizning Claude kalitingiz orqali ishlaydi"><i class="bi bi-plug-fill"></i> Claude'ingiz orqali</span>
        @else
            <a href="{{ route('ai-connection.edit') }}" class="ai-soon-btn" title="O'z Claude API kalitingizni ulab, SI'dan hozirdan foydalaning">
                <i class="bi bi-plug"></i> Claude ulash
            </a>
        @endif
    @endauth
    --}}
    <button type="button" class="ai-soon-btn ai-soon-extra" data-suggestion-open title="{{ __("SI'dan nimani kutayotganingizni yozing") }}">
        <i class="bi bi-chat-heart"></i> {{ __('Fikr bildirish') }}
    </button>
</div>

@once
    <style>
        .ai-soon { position: relative; display: flex; align-items: center; gap: 16px; flex-wrap: wrap; padding: 18px 20px; margin-bottom: 22px; border-radius: 16px; background: linear-gradient(var(--card), var(--card)) padding-box, linear-gradient(120deg, #7C5CFF, #F2A93B, #12B886) border-box; border: 1.5px solid transparent; box-shadow: var(--shadow-sm); overflow: hidden; }
        .ai-soon::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 0% 0%, rgba(124, 92, 255, .10), transparent 45%), radial-gradient(circle at 100% 100%, rgba(242, 169, 59, .10), transparent 45%); pointer-events: none; }
        .ai-soon > * { position: relative; }
        .ai-soon-icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; color: #fff; background: linear-gradient(135deg, #7C5CFF, #F2A93B); animation: ai-soon-glow 2.8s ease-in-out infinite; }
        @keyframes ai-soon-glow { 50% { box-shadow: 0 0 0 6px rgba(124, 92, 255, .15); } }
        .ai-soon-body { flex: 1 1 260px; min-width: 0; }
        .ai-soon-head { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 4px; }
        .ai-soon-badge.is-live { background: var(--mint-soft); color: var(--mint); }
        .ai-soon-badge.is-trial { background: rgba(18, 184, 134, .14); color: #0CA678; }
        .ai-soon-badge.is-premium { background: rgba(242, 169, 59, .16); color: #D98A10; }
        .ai-soon-locked { color: var(--text); font-weight: 600; }
        .ai-soon-locked i { color: #F2A93B; }
        .ai-soon-badge { display: inline-flex; align-items: center; gap: 5px; font-size: .68rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; padding: 3px 10px; border-radius: 999px; background: rgba(124, 92, 255, .14); color: #7C5CFF; }
        .ai-soon-title { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1rem; color: var(--text); }
        .ai-soon-text { margin: 0 0 8px; font-size: .86rem; color: var(--muted); line-height: 1.5; }
        .ai-soon-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .ai-soon-chip { display: inline-flex; align-items: center; gap: 4px; font-size: .74rem; font-weight: 600; padding: 3px 10px; border-radius: 999px; border: 1px solid var(--line); color: var(--text); }
        .ai-soon-chip i { color: #12B886; }
        .ai-soon-btn { flex-shrink: 0; display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; border-radius: 10px; border: 1px solid var(--line); background: transparent; color: var(--text); font-weight: 700; font-size: .8rem; cursor: pointer; transition: .2s; }
        .ai-soon-btn:hover { border-color: #7C5CFF; color: #7C5CFF; }
        .ai-soon-btn-primary { border: none; color: #fff; background: linear-gradient(90deg, #7C5CFF, #F2A93B); text-decoration: none; }
        .ai-soon-btn-primary:hover { color: #fff; filter: brightness(1.08); }
        .ai-soon-limit { font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; background: var(--bg-soft, rgba(0,0,0,.04)); border: 1px solid var(--line); color: var(--text); }
        .ai-soon-toggle { margin-left: auto; width: 30px; height: 30px; flex-shrink: 0; border-radius: 8px; border: 1px solid var(--line); background: transparent; color: var(--muted); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
        .ai-soon-toggle:hover { color: #7C5CFF; border-color: #7C5CFF; }
        .ai-soon.is-collapsed { padding-top: 10px; padding-bottom: 10px; margin-bottom: 16px; }
        .ai-soon.is-collapsed .ai-soon-icon { width: 32px; height: 32px; font-size: 1rem; border-radius: 10px; animation: none; }
        .ai-soon.is-collapsed .ai-soon-head { margin-bottom: 0; }
        .ai-soon.is-collapsed .ai-soon-body > :not(.ai-soon-head),
        .ai-soon.is-collapsed > .ai-soon-btn { display: none; }
        .ai-soon.is-collapsed .ai-soon-toggle i { transform: rotate(180deg); }
        @media (max-width: 640px) { .ai-soon { padding: 14px; } .ai-soon-btn { width: 100%; justify-content: center; } }
    </style>
    <script>
        (function () {
            var storageKey = 'dq-ai-banner-collapsed';
            var isCollapsed = function () { try { return localStorage.getItem(storageKey) === '1'; } catch (e) { return false; } };
            var apply = function (banner, collapsed) {
                banner.classList.toggle('is-collapsed', collapsed);
                var toggle = banner.querySelector('[data-ai-banner-toggle]');
                if (toggle) { toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true'); }
            };
            var init = function () {
                document.querySelectorAll('[data-ai-banner]').forEach(function (banner) {
                    apply(banner, isCollapsed());
                    var toggle = banner.querySelector('[data-ai-banner-toggle]');
                    if (!toggle || toggle.dataset.bound) { return; }
                    toggle.dataset.bound = '1';
                    toggle.addEventListener('click', function () {
                        var collapsed = !banner.classList.contains('is-collapsed');
                        try { localStorage.setItem(storageKey, collapsed ? '1' : '0'); } catch (e) {}
                        apply(banner, collapsed);
                    });
                });
            };
            if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
        })();
    </script>
@endonce
<script>
    (function () {
        try {
            if (localStorage.getItem('dq-ai-banner-collapsed') === '1') {
                var banners = document.querySelectorAll('[data-ai-banner]');
                banners[banners.length - 1].classList.add('is-collapsed');
            }
        } catch (e) {}
    })();
</script>
