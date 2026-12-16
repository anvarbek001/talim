{{--
    SI tahlil tugmasi + natija bloki. Tugma bosilganda $aiUrl ga POST (JSON) yuboriladi va
    javob ({summary, sections[{title, icon, items[]}], score?}) shu yerda ko'rsatiladi.

    @param string      $aiUrl      Endpoint
    @param string      $aiLabel    Tugma matni
    @param array       $aiPayload  (ixtiyoriy) POST bilan yuboriladigan ma'lumot
    @param string|null $aiFill     (ixtiyoriy) javobdagi "score" yoziladigan input CSS selektori
    @param bool        $aiSmall    (ixtiyoriy) kichik tugma
--}}
<div class="ai-insight">
    <button type="button" class="ai-insight-btn {{ ! empty($aiSmall) ? 'is-small' : '' }}" data-ai-insight
        data-url="{{ $aiUrl }}" data-token="{{ csrf_token() }}"
        data-payload='@json($aiPayload ?? new \stdClass)' @if (! empty($aiFill)) data-fill="{{ $aiFill }}" @endif>
        <i class="bi bi-stars"></i> <span>{{ $aiLabel }}</span>
    </button>
    <div class="ai-insight-out" data-ai-output hidden></div>
</div>

@once
    <style>
        .ai-insight { margin: 6px 0; }
        .ai-upgrade-link { font-weight: 800; color: #D98A10; text-decoration: underline; white-space: nowrap; }
        .ai-insight-btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; border: none; border-radius: 10px; font-weight: 700; font-size: .82rem; color: #fff; background: linear-gradient(90deg, #7C5CFF, #F2A93B); cursor: pointer; }
        .ai-insight-btn.is-small { padding: 5px 10px; font-size: .74rem; border-radius: 8px; }
        .ai-insight-btn:disabled { opacity: .65; cursor: default; }
        .ai-insight-btn.is-loading i { animation: ai-insight-spin 1s linear infinite; }
        @keyframes ai-insight-spin { to { transform: rotate(360deg); } }
        .ai-insight-out { margin-top: 10px; padding: 14px 16px; border-radius: 12px; border: 1px solid rgba(124, 92, 255, .35); background: rgba(124, 92, 255, .06); font-size: .86rem; line-height: 1.55; color: var(--text); }
        .ai-insight-out.is-error { border-color: var(--coral); background: var(--coral-soft); color: var(--coral); }
        .ai-insight-out p { margin: 0 0 8px; }
        .ai-insight-head { font-weight: 800; font-size: .8rem; margin: 10px 0 4px; display: flex; align-items: center; gap: 6px; }
        .ai-insight-head i { color: #7C5CFF; }
        .ai-insight-out ul { margin: 0; padding-left: 20px; }
        .ai-insight-out li { margin: 2px 0; }
        .ai-insight-score { display: inline-flex; align-items: center; gap: 6px; font-weight: 800; padding: 4px 10px; border-radius: 999px; background: var(--mint-soft); color: var(--mint); margin-bottom: 8px; }
        .ai-insight-note { font-size: .72rem; color: var(--muted); margin-top: 8px; }
    </style>
    <script>
        (function () {
            function el(tag, className, text) {
                const node = document.createElement(tag);
                if (className) node.className = className;
                if (text !== undefined) node.textContent = text;
                return node;
            }

            function render(out, data) {
                out.innerHTML = '';
                out.classList.remove('is-error');
                if (typeof data.score === 'number') {
                    out.appendChild(el('div', 'ai-insight-score', 'Taklif etilgan ball: ' + data.score));
                }
                if (data.summary) out.appendChild(el('p', '', data.summary));
                (data.sections || []).forEach(function (section) {
                    const head = el('div', 'ai-insight-head');
                    head.appendChild(el('i', 'bi ' + (section.icon || 'bi-dot')));
                    head.appendChild(document.createTextNode(section.title));
                    out.appendChild(head);
                    const list = el('ul');
                    (section.items || []).forEach(function (item) { list.appendChild(el('li', '', item)); });
                    out.appendChild(list);
                });
                out.appendChild(el('div', 'ai-insight-note', "SI xato qilishi mumkin — xulosalarni tekshirib qo'llang."));
            }

            document.addEventListener('click', async function (event) {
                const btn = event.target.closest('[data-ai-insight]');
                if (!btn || btn.disabled) return;
                event.preventDefault();
                event.stopPropagation();

                const out = btn.parentElement.querySelector('[data-ai-output]');
                const label = btn.querySelector('span');
                const original = label.textContent;
                btn.disabled = true;
                btn.classList.add('is-loading');
                label.textContent = @js(__('SI tahlil qilmoqda...'));

                try {
                    const response = await fetch(btn.dataset.url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': btn.dataset.token, 'X-Requested-With': 'XMLHttpRequest' },
                        body: btn.dataset.payload || '{}',
                    });
                    const data = await response.json().catch(function () { return {}; });
                    out.hidden = false;
                    if (!response.ok) {
                        out.textContent = data.message || @js(__("SI so'rovi bajarilmadi. Qayta urinib ko'ring."));
                        out.classList.add('is-error');
                        if (data.upgrade_url) {
                            const link = document.createElement('a');
                            link.href = data.upgrade_url;
                            link.className = 'ai-upgrade-link';
                            link.textContent = ' ' + @js(__('Premium olish'));
                            out.appendChild(link);
                        }
                    } else {
                        render(out, data);
                        if (btn.dataset.fill && typeof data.score === 'number') {
                            const input = document.querySelector(btn.dataset.fill);
                            if (input) input.value = data.score;
                        }
                    }
                } catch (error) {
                    out.hidden = false;
                    out.textContent = @js(__("Tarmoq xatosi. Internetni tekshirib, qayta urinib ko'ring."));
                    out.classList.add('is-error');
                } finally {
                    btn.disabled = false;
                    btn.classList.remove('is-loading');
                    label.textContent = original;
                }
            });
        })();
    </script>
@endonce
