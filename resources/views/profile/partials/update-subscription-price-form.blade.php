<section>
    <div class="set-head">
        <span class="set-head-icon is-amber"><i class="bi bi-gem"></i></span>
        <div>
            <h2>{{ __('Obuna narxi') }}</h2>
            <p>{{ __("O'quvchilar shu narxni to'lab, barcha bo'lim va kitoblaringizdan 1 oy davomida foydalana oladi. Alohida bo'lim yoki kitob sotib olish ham mumkin bo'lib qoladi.") }}</p>
        </div>
    </div>

    <form method="post" action="{{ route('profile.subscription-price') }}">
        @csrf
        @method('patch')

        <div class="set-field">
            <label for="subscription_price">{{ __("Oylik obuna narxi (so'm)") }}</label>
            <div class="set-input-wrap">
                <i class="bi bi-cash-coin"></i>
                <input id="subscription_price" name="subscription_price" type="number" min="0" step="1000"
                    class="set-input @error('subscription_price') is-invalid @enderror"
                    value="{{ old('subscription_price', $user->subscription_price) }}" required>
            </div>
            @error('subscription_price')
                <div class="set-error">{{ $message }}</div>
            @enderror
            <div class="set-hint">{{ __("0 kiritsangiz, obuna taklifi o'quvchilarga ko'rsatilmaydi.") }}</div>
        </div>

        <div class="set-actions">
            <button type="submit" class="set-btn is-primary"><i class="bi bi-check2"></i> {{ __('Saqlash') }}</button>
            @if (session('status') === 'subscription-price-updated')
                <span class="set-saved"><i class="bi bi-check-circle-fill"></i> {{ __('Saqlandi') }}</span>
            @endif
        </div>
    </form>
</section>
