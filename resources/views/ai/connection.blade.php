@extends(auth()->user()->hasRole('teacher') ? 'layouts.teacher' : 'layouts.student')

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1><i class="bi bi-stars" style="color:#D97757;"></i> {{ __("O'z Claude'ingizni ulang") }}</h1>
                <p class="page-sub">{{ __("Claude API kalitingizni ulasangiz, platformadagi barcha SI funksiyalari (test tuzish, bo'lim va mavzular, o'yinlar, natijalar tahlili) sizning Claude'ingiz orqali ishlaydi — premium va kunlik limitlarsiz.") }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="cc-alert fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        <div class="cc-layout">
            <div class="card cc-card fade-up">
                @if ($isConnected)
                    <div class="cc-status is-on">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>
                            <div class="cc-status-title">{{ __('Claude ulangan') }}</div>
                            <div class="cc-status-sub">
                                {{ __('Kalit:') }} <code>{{ $maskedKey }}</code>
                                @if ($connectedAt)
                                    · {{ __(':date dan beri', ['date' => $connectedAt->format('d.m.Y H:i')]) }}
                                @endif
                                {{ __('· Model:') }} <code>{{ $model }}</code>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="cc-status">
                        <i class="bi bi-plug"></i>
                        <div>
                            <div class="cc-status-title">{{ __('Claude ulanmagan') }}</div>
                            <div class="cc-status-sub">{{ __("Hozir SI funksiyalari platformaning SI'si orqali ishlaydi (agar yoqilgan bo'lsa).") }}</div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('ai-connection.update') }}" class="cc-form">
                    @csrf
                    @method('PUT')
                    <label class="cc-label" for="claude_api_key">{{ $isConnected ? 'Kalitni almashtirish' : 'Claude API kaliti' }}</label>
                    <input type="password" name="claude_api_key" id="claude_api_key" class="cc-input" placeholder="{{ __('sk-ant-api03-...') }}"
                        autocomplete="off" spellcheck="false" required>
                    @error('claude_api_key')
                        <div class="cc-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                    <div class="cc-hint"><i class="bi bi-shield-lock"></i> {{ __("Kalit shifrlangan holda saqlanadi va faqat sizning SI so'rovlaringiz uchun ishlatiladi. Saqlashdan oldin u Claude'da tekshiriladi.") }}</div>
                    <button type="submit" class="cc-btn"><i class="bi bi-link-45deg"></i> {{ $isConnected ? 'Yangi kalitni ulash' : 'Ulash' }}</button>
                </form>

                @if ($isConnected)
                    <form method="POST" action="{{ route('ai-connection.destroy') }}" onsubmit="return confirm(@js(__("Claude kaliti o'chirilsinmi?")));">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cc-btn cc-btn-ghost"><i class="bi bi-x-circle"></i> {{ __("Kalitni o'chirish") }}</button>
                    </form>
                @endif
            </div>

            <div class="card cc-card cc-help fade-up">
                <div class="cc-help-title"><i class="bi bi-question-circle"></i> {{ __('Kalitni qanday olaman?') }}</div>
                <ol>
                    <li><a href="https://platform.claude.com" target="_blank" rel="noopener">{{ __('platform.claude.com') }}</a> {{ __('saytiga kiring (Claude Console).') }}</li>
                    <li><strong>{{ __('Billing') }}</strong> {{ __("bo'limida balansni to'ldiring — API ishlatganingizcha to'lanadi.") }}</li>
                    <li><strong>{{ __('API Keys') }}</strong> {{ __("bo'limida yangi kalit yarating va shu yerga qo'ying.") }}</li>
                </ol>
                <div class="cc-note">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        <strong>{{ __('Claude Pro / Max obunasi bu yerda ishlamaydi.') }}</strong> {{ __("claude.ai obunasi faqat Claude ilovasi uchun — boshqa saytlar uchun Anthropic alohida API kalit beradi. Xarajat to'g'ridan-to'g'ri Claude Console hisobingizdan yechiladi.") }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .cc-layout { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 18px; align-items: start; }
        .cc-card { padding: 22px; display: flex; flex-direction: column; gap: 16px; }
        .cc-status { display: flex; gap: 12px; align-items: flex-start; padding: 14px; border-radius: 12px; border: 1px solid var(--line); background: var(--bg-soft, var(--bg)); }
        .cc-status > i { font-size: 1.3rem; color: var(--muted); }
        .cc-status.is-on { border-color: rgba(62, 207, 142, .45); background: rgba(62, 207, 142, .08); }
        .cc-status.is-on > i { color: #3ECF8E; }
        .cc-status-title { font-weight: 800; }
        .cc-status-sub { font-size: .8rem; color: var(--muted); margin-top: 2px; word-break: break-word; }
        .cc-status-sub code { font-size: .78rem; }
        .cc-form { display: flex; flex-direction: column; gap: 8px; }
        .cc-label { font-weight: 700; font-size: .85rem; }
        .cc-input { width: 100%; padding: 11px 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--bg-soft, var(--bg)); color: var(--text); font: inherit; font-family: ui-monospace, monospace; font-size: .85rem; }
        .cc-input:focus { outline: none; border-color: #D97757; }
        .cc-error { color: var(--coral, #e5484d); font-size: .8rem; }
        .cc-hint { font-size: .76rem; color: var(--muted); }
        .cc-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border-radius: 12px; border: none; font-weight: 800; color: #fff; background: #D97757; cursor: pointer; width: 100%; }
        .cc-btn:hover { filter: brightness(1.05); }
        .cc-btn-ghost { background: transparent; color: var(--coral, #e5484d); border: 1px solid var(--line); }
        .cc-help ol { margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 8px; font-size: .88rem; }
        .cc-help a { color: #D97757; font-weight: 700; }
        .cc-help-title { font-weight: 800; display: flex; gap: 8px; align-items: center; }
        .cc-note { display: flex; gap: 10px; font-size: .8rem; color: var(--muted); padding: 12px; border-radius: 12px; background: var(--bg-soft, var(--bg)); border: 1px dashed var(--line); }
        .cc-note strong { color: var(--text); }
        .cc-alert { display: flex; gap: 8px; align-items: center; padding: 12px 14px; border-radius: 12px; margin-bottom: 16px; background: rgba(62, 207, 142, .1); border: 1px solid rgba(62, 207, 142, .4); font-weight: 600; }
        @media (max-width: 900px) { .cc-layout { grid-template-columns: 1fr; } }
    </style>
@endsection
