{{--
    Navbardagi "Taklif / kamchilik" tugmasi va uning oynasi. O'quvchi,
    o'qituvchi va OTM panellarining topbar'iga qo'shiladi (menyuga emas).
    Yuborilgan xabar admin panelida va Telegram botda ko'rinadi.
--}}
<button type="button" class="icon-btn suggestion-btn" id="suggestionOpenBtn"
    title="{{ __('Taklif yoki kamchilik haqida xabar berish') }}" aria-haspopup="dialog">
    <i class="bi bi-lightbulb-fill"></i>
    <span>{{ __('Taklif va kamchilik') }}</span>
</button>

@once
    <div class="sg-overlay" id="suggestionModal" role="dialog" aria-modal="true" aria-labelledby="suggestionTitle" hidden>
        <div class="sg-dialog">
            <form id="suggestionForm" action="{{ route('suggestions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="page_url" id="suggestionPageUrl" value="{{ url()->current() }}">
                <div class="sg-head">
                    <div>
                        <h3 id="suggestionTitle"><i class="bi bi-lightbulb"></i> {{ __('Taklif yoki kamchilik') }}</h3>
                        <p>{{ __("Platformani yaxshilashga yordam bering — xabaringiz to'g'ridan-to'g'ri administratorga boradi.") }}</p>
                    </div>
                    <button type="button" class="sg-close" data-suggestion-close aria-label="{{ __('Yopish') }}"><i class="bi bi-x-lg"></i></button>
                </div>

                <div class="sg-types">
                    @foreach (\App\Enums\SuggestionType::cases() as $suggestionType)
                        <label class="sg-type">
                            <input type="radio" name="type" value="{{ $suggestionType->value }}" @checked($loop->first)>
                            <span><i class="bi {{ $suggestionType->icon() }}"></i> {{ $suggestionType->label() }}</span>
                        </label>
                    @endforeach
                </div>

                <textarea name="message" id="suggestionMessage" rows="5" maxlength="2000" required minlength="5"
                    placeholder="{{ __('Taklifingizni yoki qayerda, qanday kamchilik borligini yozing...') }}"></textarea>
                <div class="sg-meta"><span id="suggestionError" class="sg-error"></span><span id="suggestionCounter">0 / 2000</span></div>

                <div class="sg-success" id="suggestionSuccess" hidden>
                    <i class="bi bi-check-circle-fill"></i> <span>{{ __('Rahmat! Xabaringiz administratorga yuborildi.') }}</span>
                </div>

                <div class="sg-actions">
                    <button type="button" class="sg-btn sg-btn-outline" data-suggestion-close>{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="sg-btn sg-btn-primary" id="suggestionSubmit"><i class="bi bi-send"></i> {{ __('Yuborish') }}</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Rangli fon: ko'zga tashlanadi, lekin yonib-o'chmaydi. */
        .icon-btn.suggestion-btn { width: auto; gap: 7px; padding: 0 14px; border: 0; background: linear-gradient(120deg, #FFC145, #F2932B); color: #3A2200; font-weight: 700; }
        .icon-btn.suggestion-btn:hover { color: #3A2200; filter: brightness(1.06); }
        .suggestion-btn span { font-size: .84rem; white-space: nowrap; }
        @media (max-width: 1320px) {
            .icon-btn.suggestion-btn { width: 42px; padding: 0; }
            .suggestion-btn span { display: none; }
        }
        @media (max-width: 767px) { .icon-btn.suggestion-btn { width: 38px; } }
        .sg-overlay { position: fixed; inset: 0; z-index: 2000; background: rgba(8, 12, 28, .55); backdrop-filter: blur(3px); display: flex; align-items: center; justify-content: center; padding: 16px; }
        .sg-overlay[hidden] { display: none; }
        .sg-dialog { width: 100%; max-width: 500px; max-height: calc(100vh - 32px); overflow-y: auto; background: var(--card); color: var(--text); border: 1px solid var(--line); border-radius: 18px; padding: 22px; box-shadow: 0 24px 60px rgba(0, 0, 0, .3); }
        .sg-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .sg-head h3 { font-size: 1.1rem; margin: 0 0 4px; }
        .sg-head h3 i { color: #F2A93B; }
        .sg-head p { margin: 0; font-size: .84rem; color: var(--muted); }
        .sg-close { background: none; border: none; color: var(--muted); font-size: 1.1rem; cursor: pointer; padding: 4px; }
        .sg-types { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
        .sg-type input { position: absolute; opacity: 0; pointer-events: none; }
        .sg-type span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; border-radius: 999px; border: 1px solid var(--line); font-size: .84rem; font-weight: 600; cursor: pointer; transition: .2s; }
        .sg-type input:checked + span { background: var(--primary); border-color: var(--primary); color: #fff; }
        .sg-type input:focus-visible + span { outline: 2px solid var(--primary); outline-offset: 2px; }
        #suggestionMessage { width: 100%; resize: vertical; min-height: 110px; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--line); background: var(--bg-soft, var(--bg)); color: var(--text); font: inherit; font-size: .9rem; }
        #suggestionMessage:focus { outline: none; border-color: var(--primary); }
        .sg-meta { display: flex; justify-content: space-between; gap: 10px; font-size: .75rem; color: var(--muted); margin: 6px 0 14px; }
        .sg-error { color: var(--coral); }
        .sg-success { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 12px; background: rgba(18, 184, 134, .12); color: var(--mint); font-weight: 600; font-size: .88rem; margin-bottom: 14px; }
        .sg-success[hidden] { display: none; }
        .sg-actions { display: flex; justify-content: flex-end; gap: 10px; }
        .sg-btn { border-radius: 12px; padding: 10px 18px; font-weight: 700; font-size: .88rem; cursor: pointer; border: 1px solid var(--line); display: inline-flex; align-items: center; gap: 6px; }
        .sg-btn-outline { background: transparent; color: var(--text); }
        .sg-btn-primary { background: var(--primary); border-color: var(--primary); color: #fff; }
        .sg-btn:disabled { opacity: .6; cursor: default; }
    </style>

    <script>
        (function () {
            const modal = document.getElementById('suggestionModal');
            const form = document.getElementById('suggestionForm');
            const message = document.getElementById('suggestionMessage');
            const counter = document.getElementById('suggestionCounter');
            const errorEl = document.getElementById('suggestionError');
            const successEl = document.getElementById('suggestionSuccess');
            const submitBtn = document.getElementById('suggestionSubmit');

            // Topbar "sticky" bo'lgani uchun oyna body'ga ko'chiriladi — aks holda
            // u topbar ichida qamalib qolishi mumkin.
            document.body.appendChild(modal);

            function openModal() {
                document.getElementById('suggestionPageUrl').value = window.location.href;
                errorEl.textContent = '';
                successEl.hidden = true;
                modal.hidden = false;
                setTimeout(() => message.focus(), 50);
            }

            function closeModal() {
                modal.hidden = true;
            }

            // Delegatsiya: sahifa kontentidagi [data-suggestion-open] tugmalari bu
            // skriptdan keyin chiziladi, shuning uchun bosish document'da ushlanadi.
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#suggestionOpenBtn, [data-suggestion-open]')) return;
                e.preventDefault();
                openModal();
            });
            modal.querySelectorAll('[data-suggestion-close]').forEach((btn) => btn.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.hidden) closeModal();
            });
            message.addEventListener('input', () => {
                counter.textContent = message.value.length + ' / 2000';
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                errorEl.textContent = '';
                submitBtn.disabled = true;

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body: new FormData(form),
                    });
                    const data = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                        errorEl.textContent = firstError || (res.status === 429
                            ? "Juda ko'p xabar yuborildi. Birozdan so'ng urinib ko'ring."
                            : data.message || "Xabar yuborilmadi. Qayta urinib ko'ring.");
                        return;
                    }

                    message.value = '';
                    counter.textContent = '0 / 2000';
                    successEl.hidden = false;
                    setTimeout(closeModal, 2200);
                } catch (err) {
                    errorEl.textContent = "Internet aloqasini tekshirib, qayta urinib ko'ring.";
                } finally {
                    submitBtn.disabled = false;
                }
            });
        })();
    </script>
@endonce
