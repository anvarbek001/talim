{{--
    Mehmonlar uchun "SI'ni sinab ko'ring": mavzu yoziladi, SI 3 ta test
    savolini tuzadi (qarang: GuestAiTrialController — kunlik chegara bilan).
--}}
<div class="guest-ai reveal" style="--d:.44s;">
    <div class="guest-ai-title"><i class="bi bi-magic"></i> {{ __("Ro'yxatdan o'tmasdan sinab ko'ring") }}</div>
    <form id="guestAiForm" class="guest-ai-form" action="{{ route('guest-ai-trial') }}" method="POST">
        @csrf
        <input type="text" name="topic" maxlength="200" minlength="3" required class="form-control"
            placeholder="{{ __('Masalan: 7-sinf, Pifagor teoremasi') }}" aria-label="{{ __('Mavzu') }}">
        <button type="submit" class="btn btn-gold">{{ __('3 ta savol tuzish') }}</button>
    </form>
    <div class="guest-ai-hint">{{ __("Bepul: kuniga :count marta. SI mavzu bo'yicha test savollarini tuzib beradi.", ['count' => config('features.guest_ai_trial_per_ip')]) }}</div>
    <div id="guestAiResult" class="guest-ai-result" aria-live="polite"></div>
</div>

<style>
    .guest-ai { margin-top: 26px; padding: 18px; border-radius: 16px; background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .12); }
    .guest-ai-title { font-weight: 700; margin-bottom: 10px; color: #fff; }
    .guest-ai-form { display: flex; gap: 8px; flex-wrap: wrap; }
    .guest-ai-form .form-control { flex: 1 1 220px; }
    .guest-ai-hint { font-size: .78rem; color: rgba(255, 255, 255, .6); margin-top: 8px; }
    .guest-ai-result { margin-top: 12px; display: grid; gap: 10px; }
    .guest-ai-q { background: #fff; color: #1b1b18; border-radius: 12px; padding: 12px 14px; }
    .guest-ai-q-text { font-weight: 600; margin-bottom: 8px; }
    .guest-ai-opt { display: block; width: 100%; text-align: left; border: 1px solid #e7e4da; background: #fafaf7; border-radius: 8px; padding: 6px 10px; margin-bottom: 6px; font-size: .9rem; }
    .guest-ai-opt.is-correct { background: #d9f2e9; border-color: #1f8a70; }
    .guest-ai-opt.is-wrong { background: #fde2e2; border-color: #e5484d; }
    .guest-ai-expl { font-size: .82rem; color: #6b7280; display: none; }
    .guest-ai-q.is-answered .guest-ai-expl { display: block; }
    .guest-ai-msg { color: #fff; font-size: .9rem; }
    .guest-ai-msg a { color: var(--gold); }
</style>

<script>
    (function () {
        const form = document.getElementById('guestAiForm');
        const result = document.getElementById('guestAiResult');
        if (!form || !result) return;

        const texts = {
            loading: @json(__('SI savollarni tuzmoqda...')),
            error: @json(__("Xatolik yuz berdi. Birozdan keyin qayta urinib ko'ring.")),
            register: @json(__("Ro'yxatdan o'tish")),
            remaining: @json(__('Bugun yana :count marta sinashingiz mumkin.')),
        };

        const message = (text, registerUrl) => {
            result.innerHTML = '';
            const box = document.createElement('div');
            box.className = 'guest-ai-msg';
            box.textContent = text + ' ';
            if (registerUrl) {
                const link = document.createElement('a');
                link.href = registerUrl;
                link.textContent = texts.register;
                box.appendChild(link);
            }
            result.appendChild(box);
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button');
            button.disabled = true;
            message(texts.loading);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(form),
                });
                const data = await response.json();

                if (!response.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    message(firstError || data.message || texts.error, data.register);
                    return;
                }

                result.innerHTML = '';
                data.questions.forEach((item, index) => {
                    const card = document.createElement('div');
                    card.className = 'guest-ai-q';
                    const title = document.createElement('div');
                    title.className = 'guest-ai-q-text';
                    title.textContent = (index + 1) + '. ' + item.question;
                    card.appendChild(title);

                    item.options.forEach((option, optionIndex) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'guest-ai-opt';
                        button.textContent = option;
                        button.addEventListener('click', () => {
                            if (card.classList.contains('is-answered')) return;
                            card.classList.add('is-answered');
                            button.classList.add(optionIndex === item.correct_index ? 'is-correct' : 'is-wrong');
                            card.querySelectorAll('.guest-ai-opt')[item.correct_index]?.classList.add('is-correct');
                        });
                        card.appendChild(button);
                    });

                    const explanation = document.createElement('div');
                    explanation.className = 'guest-ai-expl';
                    explanation.textContent = item.explanation;
                    card.appendChild(explanation);
                    result.appendChild(card);
                });

                if (typeof data.remaining === 'number') {
                    const note = document.createElement('div');
                    note.className = 'guest-ai-hint';
                    note.textContent = texts.remaining.replace(':count', data.remaining);
                    result.appendChild(note);
                }
            } catch (error) {
                message(texts.error);
            } finally {
                button.disabled = false;
            }
        });
    })();
</script>
