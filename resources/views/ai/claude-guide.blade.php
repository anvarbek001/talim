@extends($isTeacher ? 'layouts.teacher' : 'layouts.student')

@section('title', __("Claude'ni DarsQil'ga ulash"))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1><i class="bi bi-stars" style="color:#D97757;"></i> {{ __("Claude'ni DarsQil'ga ulash") }}</h1>
                <p class="page-sub">{{ __("Claude (claude.ai) DarsQil hisobingizga ulansa, u bilan oddiy suhbat orqali platformada ishlaysiz: Claude sizning ma'lumotlaringizni ko'radi va topshiriqlarni bajaradi.") }}</p>
            </div>
        </div>

        @if ($canConnect)
            <div class="cg-status is-on fade-up">
                <i class="bi bi-check-circle-fill"></i>
                <div>
                    <strong>{{ __('Siz Claude ulay olasiz') }}</strong>
                    <span>{{ __("Obunangiz faol. Quyidagi qadamlarni bajaring — ulanish 2 daqiqa oladi.") }}</span>
                </div>
            </div>
        @else
            <div class="cg-status is-locked fade-up">
                <i class="bi bi-gem"></i>
                <div>
                    <strong>{{ __('Claude konnektori Premium obunachilar uchun') }}</strong>
                    <span>{{ $isTeacher ? __("Ulash uchun Premium paketni faollashtiring. Obuna davomida Claude ishlaydi.") : __("Ulash uchun biror o'qituvchiga obuna bo'ling. Obuna davomida Claude ishlaydi.") }}</span>
                </div>
                <a href="{{ $upgradeUrl }}" class="cg-btn cg-btn-primary">
                    <i class="bi bi-gem"></i> {{ $isTeacher ? __('Premium olish') : __("Obuna bo'lish") }}
                </a>
            </div>
        @endif

        <div class="cg-grid">
            <section class="card cg-card fade-up">
                <h2><i class="bi bi-people-fill"></i> {{ __('Kimlar ulay oladi') }}</h2>
                <ul class="cg-list">
                    <li><i class="bi bi-check-circle-fill"></i> {{ __("Premium paketi faol o'qituvchilar") }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ __("Kamida bitta o'qituvchiga obunasi faol o'quvchilar") }}</li>
                    <li class="is-no"><i class="bi bi-x-circle-fill"></i> {{ __("Bepul tarif va SI'ning bir martalik bepul sinovi Claude ulashni o'z ichiga olmaydi") }}</li>
                </ul>
                <p class="cg-muted">{{ __("Obuna tugasa ulangan Claude ham ishlashdan to'xtaydi. Obunani yangilasangiz qayta ishlaydi.") }}</p>
            </section>

            <section class="card cg-card fade-up">
                <h2><i class="bi bi-magic"></i> {{ __('Claude nima qila oladi') }}</h2>
                <ul class="cg-list">
                    @if ($isTeacher)
                        <li><i class="bi bi-check2"></i> {{ __("Fan va sinf bo'yicha bo'lim va mavzular tuzib, saytga qo'shadi") }}</li>
                        <li><i class="bi bi-check2"></i> {{ __("Mavzu bo'yicha test tuzadi — avval sizga ko'rsatib, tasdiqlaganingizdan keyin saqlaydi") }}</li>
                        <li><i class="bi bi-check2"></i> {{ __("O'quvchilaringiz natijalari va xatolarini tahlil qiladi") }}</li>
                    @else
                        <li><i class="bi bi-check2"></i> {{ __("Test natijalaringiz va xato javoblaringizni ko'radi") }}</li>
                        <li><i class="bi bi-check2"></i> {{ __("Xatolarni sodda tilda tushuntiradi va nimani takrorlashni maslahat beradi") }}</li>
                    @endif
                    <li class="is-no"><i class="bi bi-x-circle-fill"></i> {{ __("To'lov qilish, parolni ko'rish yoki hisobni o'chirish mumkin emas") }}</li>
                </ul>
            </section>
        </div>

        <section class="card cg-card fade-up">
            <h2><i class="bi bi-list-ol"></i> {{ __('Qanday ulanadi') }}</h2>
            <ol class="cg-steps">
                <li>
                    <strong>{{ __("claude.ai saytiga kiring") }}</strong>
                    <span>{{ __("Claude hisobingiz bilan kiring va Settings (Sozlamalar) → Connectors bo'limini oching.") }}</span>
                </li>
                <li>
                    <strong>{{ __('"Add custom connector" tugmasini bosing') }}</strong>
                    <span>{{ __('Nomiga DarsQil yozing, manzil maydoniga quyidagi havolani qo\'ying:') }}</span>
                    <div class="cg-copy">
                        <code id="cgConnectorUrl">{{ $connectorUrl }}</code>
                        <button type="button" class="cg-btn" data-copy="#cgConnectorUrl" data-copied="{{ __('Nusxalandi') }}">
                            <i class="bi bi-copy"></i> <span>{{ __('Nusxalash') }}</span>
                        </button>
                    </div>
                </li>
                <li>
                    <strong>{{ __('"Connect" tugmasini bosing') }}</strong>
                    <span>{{ __("DarsQil oynasi ochiladi: hisobingizga kiring va \"Ruxsat berish\" tugmasini bosing. Oyna o'zi yopiladi.") }}</span>
                </li>
                <li>
                    <strong>{{ __('Suhbatda DarsQil yoqilganini tekshiring') }}</strong>
                    <span>{{ __("Yangi chat oching, xabar maydonidagi asboblar menyusida DarsQil yoqilgan bo'lsin. Endi Claude'ga o'zbek tilida yozishingiz mumkin.") }}</span>
                </li>
            </ol>
        </section>

        <section class="card cg-card fade-up">
            <h2><i class="bi bi-chat-dots"></i> {{ __("Claude'ga nima deb yozish mumkin") }}</h2>
            <div class="cg-prompts">
                @if ($isTeacher)
                    <div class="cg-prompt">{{ __("\"7-sinf algebra uchun 3 ta bo'lim va har biriga 5 tadan mavzu tuzib, saytga qo'sh.\"") }}</div>
                    <div class="cg-prompt">{{ __("\"Chiziqli tenglamalar mavzusiga 10 ta savolli test tuz, avval menga ko'rsat.\"") }}</div>
                    <div class="cg-prompt">{{ __("\"O'quvchilarimning oxirgi test natijalarini tahlil qil: kim qaysi mavzuda qiynalyapti?\"") }}</div>
                @else
                    <div class="cg-prompt">{{ __("\"Oxirgi testlarimdagi xatolarimni ko'rsat va tushuntir.\"") }}</div>
                    <div class="cg-prompt">{{ __("\"Qaysi mavzularni takrorlashim kerak? Menga reja tuzib ber.\"") }}</div>
                @endif
            </div>
        </section>

        <section class="card cg-card fade-up">
            <h2><i class="bi bi-plug"></i> {{ __('Ulanishni uzish') }}</h2>
            <p class="cg-muted">{{ __("claude.ai → Settings → Connectors → DarsQil → Disconnect. Shundan keyin Claude hisobingizga kira olmaydi. Faqat o'zingiz ishonadigan Claude hisobiga ulang.") }}</p>
        </section>
    </div>

<style>
    .cg-status { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 16px 18px; margin-bottom: 18px; border-radius: 14px; border: 1px solid var(--line); background: var(--card); }
    .cg-status > i { font-size: 1.5rem; }
    .cg-status > div { flex: 1 1 260px; display: flex; flex-direction: column; gap: 2px; }
    .cg-status span { color: var(--muted); font-size: .86rem; }
    .cg-status.is-on { border-color: rgba(18, 184, 134, .4); background: rgba(18, 184, 134, .08); }
    .cg-status.is-on > i { color: #12B886; }
    .cg-status.is-locked { border-color: rgba(242, 169, 59, .45); background: rgba(242, 169, 59, .10); }
    .cg-status.is-locked > i { color: #F2A93B; }
    .cg-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 18px; }
    .cg-card { padding: 20px; margin-bottom: 18px; }
    .cg-grid .cg-card { margin-bottom: 0; }
    .cg-card h2 { font-size: 1rem; font-weight: 800; margin: 0 0 12px; display: flex; align-items: center; gap: 8px; }
    .cg-card h2 i { color: #D97757; }
    .cg-list { list-style: none; padding: 0; margin: 0 0 10px; display: flex; flex-direction: column; gap: 8px; font-size: .88rem; }
    .cg-list li { display: flex; gap: 8px; align-items: flex-start; }
    .cg-list li i { color: #12B886; margin-top: 2px; }
    .cg-list li.is-no i { color: #e5484d; }
    .cg-muted { color: var(--muted); font-size: .85rem; margin: 0; line-height: 1.5; }
    .cg-steps { margin: 0; padding-left: 22px; display: flex; flex-direction: column; gap: 14px; }
    .cg-steps li { padding-left: 4px; }
    .cg-steps strong { display: block; font-size: .92rem; }
    .cg-steps span { color: var(--muted); font-size: .86rem; line-height: 1.5; }
    .cg-copy { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
    .cg-copy code { padding: 8px 12px; border-radius: 10px; border: 1px dashed var(--line); background: var(--bg, transparent); font-size: .88rem; word-break: break-all; }
    .cg-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; border: 1px solid var(--line); background: transparent; color: var(--text); font-weight: 700; font-size: .8rem; cursor: pointer; text-decoration: none; }
    .cg-btn:hover { border-color: #D97757; color: #D97757; }
    .cg-btn-primary { border: none; color: #fff; background: linear-gradient(90deg, #7C5CFF, #F2A93B); }
    .cg-btn-primary:hover { color: #fff; filter: brightness(1.08); }
    .cg-prompts { display: flex; flex-direction: column; gap: 8px; }
    .cg-prompt { padding: 10px 14px; border-radius: 12px; background: rgba(217, 119, 87, .08); border: 1px solid rgba(217, 119, 87, .25); font-size: .88rem; }
</style>
<script>
    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-copy]');
        if (!button) return;
        const text = document.querySelector(button.dataset.copy)?.textContent.trim();
        if (!text || !navigator.clipboard) return;
        navigator.clipboard.writeText(text).then(function () {
            button.querySelector('span').textContent = button.dataset.copied;
        });
    });
</script>
@endsection
