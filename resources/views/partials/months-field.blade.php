{{--
    Sotib olish formasidagi "necha oyga" tanlovi va jami summa.
    Parametrlar: $price (int — 1 oylik narx), $subscribable (bool — false bo'lsa bir martalik xarid, tanlov chiqmaydi)
--}}
@if ($subscribable ?? true)
    <div class="months-field" data-months-field data-price="{{ (int) $price }}">
        <span class="months-label">{{ __('Necha oyga?') }}</span>
        <span class="months-stepper">
            <button type="button" data-months-step="-1" aria-label="{{ __('Oyni kamaytirish') }}">−</button>
            <input type="number" name="months" value="1" min="1" max="{{ \App\Models\Purchase::MAX_MONTHS }}" step="1" required
                inputmode="numeric" aria-label="{{ __('Necha oyga?') }}">
            <button type="button" data-months-step="1" aria-label="{{ __("Oyni ko'paytirish") }}">+</button>
        </span>
        <span class="months-total">{{ __('Jami:') }} <strong><span data-months-total>{{ number_format((int) $price, 0, '.', ' ') }}</span> {{ __("so'm") }}</strong></span>
    </div>
@endif

@once
    <style>
        .buy-form { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; width: 100%; grid-column: 1 / -1; }
        .buy-form > button { flex: 1 1 110px; justify-content: center; }
        .months-field { flex: 1 1 100%; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 6px 10px; margin-bottom: 8px; font-size: .82rem; }
        .months-label { font-weight: 600; opacity: .8; }
        .months-stepper { display: inline-flex; align-items: stretch; border: 1.5px solid var(--line, #d9dce8); border-radius: 10px; overflow: hidden; background: var(--card, #fff); }
        .months-stepper button { width: 34px; min-height: 34px; padding: 0; border: none; background: transparent; color: var(--primary, #6C5CE7); font-size: 1.1rem; font-weight: 700; cursor: pointer; }
        .months-stepper input { width: 44px; border: none; background: transparent; color: var(--text, #1c2033); text-align: center; font-weight: 700; appearance: textfield; -moz-appearance: textfield; }
        .months-stepper input::-webkit-inner-spin-button, .months-stepper input::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    </style>
    <script>
        (function () {
            function refresh(field) {
                var input = field.querySelector('input');
                var months = Math.min(Number(input.max), Math.max(1, parseInt(input.value, 10) || 1));
                var total = String(months * Number(field.dataset.price)).replace(/\B(?=(\d{3})+$)/g, ' ');
                field.querySelector('[data-months-total]').textContent = total;
                return months;
            }

            document.addEventListener('click', function (event) {
                var button = event.target.closest('[data-months-step]');
                if (!button) { return; }
                var field = button.closest('[data-months-field]');
                var input = field.querySelector('input');
                input.value = refresh(field) + Number(button.dataset.monthsStep);
                input.value = refresh(field);
            });
            document.addEventListener('input', function (event) {
                var field = event.target.closest('[data-months-field]');
                if (field) { refresh(field); }
            });
            document.addEventListener('change', function (event) {
                var field = event.target.closest('[data-months-field]');
                if (field) { event.target.value = refresh(field); }
            });
            // Brauzer "orqaga" bosilganda eski oy sonini tiklaydi — jami summa ham mos bo'lsin.
            window.addEventListener('pageshow', function () {
                document.querySelectorAll('[data-months-field]').forEach(refresh);
            });
        })();
    </script>
@endonce
