<section>
    <div class="set-head">
        <span class="set-head-icon is-mint"><i class="bi bi-shield-lock"></i></span>
        <div>
            <h2>Parolni o'zgartirish</h2>
            <p>Hisobingiz xavfsiz bo'lishi uchun kamida 8 belgidan iborat, boshqa joyda ishlatilmagan parol tanlang.</p>
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="set-fields">
            @foreach ([
                ['id' => 'update_password_current_password', 'name' => 'current_password', 'label' => 'Joriy parol', 'auto' => 'current-password'],
                ['id' => 'update_password_password', 'name' => 'password', 'label' => 'Yangi parol', 'auto' => 'new-password'],
                ['id' => 'update_password_password_confirmation', 'name' => 'password_confirmation', 'label' => 'Yangi parolni takrorlang', 'auto' => 'new-password'],
            ] as $field)
                <div class="set-field">
                    <label for="{{ $field['id'] }}">{{ $field['label'] }}</label>
                    <div class="set-input-wrap has-toggle">
                        <i class="bi bi-key"></i>
                        <input id="{{ $field['id'] }}" name="{{ $field['name'] }}" type="password"
                            class="set-input {{ $errors->updatePassword->has($field['name']) ? 'is-invalid' : '' }}"
                            autocomplete="{{ $field['auto'] }}">
                        <button type="button" class="set-eye" data-toggle-password="{{ $field['id'] }}" aria-label="Parolni ko'rsatish">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @foreach ($errors->updatePassword->get($field['name']) as $message)
                        <div class="set-error">{{ $message }}</div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="set-actions">
            <button type="submit" class="set-btn is-primary"><i class="bi bi-check2"></i> Parolni yangilash</button>
            @if (session('status') === 'password-updated')
                <span class="set-saved"><i class="bi bi-check-circle-fill"></i> Parol yangilandi</span>
            @endif
        </div>
    </form>
</section>
