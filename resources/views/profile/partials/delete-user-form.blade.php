<section>
    <div class="set-head">
        <span class="set-head-icon is-coral"><i class="bi bi-trash3"></i></span>
        <div>
            <h2>{{ __("Hisobni o'chirish") }}</h2>
            <p>{{ __("Hisob o'chirilgach, unga tegishli barcha darslar, testlar va ma'lumotlar butunlay o'chib ketadi. Kerakli ma'lumotlarni oldindan saqlab oling.") }}</p>
        </div>
    </div>

    <button type="button" class="set-btn is-ghost" id="deleteAccountOpen"
        @if ($errors->userDeletion->isNotEmpty()) hidden @endif>
        <i class="bi bi-trash3"></i> {{ __("Hisobni o'chirish") }}
    </button>

    <form method="post" action="{{ route('profile.destroy') }}" class="set-confirm" id="deleteAccountConfirm"
        @if ($errors->userDeletion->isEmpty()) hidden @endif>
        @csrf
        @method('delete')

        <p><strong>{{ __("Rostdan ham hisobingizni o'chirmoqchimisiz?") }}</strong> {{ __("Bu amalni ortga qaytarib bo'lmaydi. Tasdiqlash uchun parolingizni kiriting.") }}
            @unless ($user->hasPassword())
                {{ __("Hisobingizda hali parol yo'q — avval yuqorida \"Parol o'rnatish\" orqali parol o'rnating.") }}
            @endunless
        </p>

        <div class="set-field">
            <label for="password">{{ __('Parol') }}</label>
            <div class="set-input-wrap has-toggle">
                <i class="bi bi-key"></i>
                <input id="password" name="password" type="password" autocomplete="current-password"
                    class="set-input {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}" placeholder="{{ __('Parolingiz') }}">
                <button type="button" class="set-eye" data-toggle-password="password" aria-label="{{ __("Parolni ko'rsatish") }}">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @foreach ($errors->userDeletion->get('password') as $message)
                <div class="set-error">{{ $message }}</div>
            @endforeach
        </div>

        <div class="set-actions">
            <button type="button" class="set-btn is-ghost" id="deleteAccountCancel">{{ __('Bekor qilish') }}</button>
            <button type="submit" class="set-btn is-danger"><i class="bi bi-trash3"></i> {{ __("Ha, hisobni o'chirish") }}</button>
        </div>
    </form>

    <script>
        (function () {
            const open = document.getElementById('deleteAccountOpen');
            const confirmForm = document.getElementById('deleteAccountConfirm');

            open.addEventListener('click', () => {
                open.hidden = true;
                confirmForm.hidden = false;
                document.getElementById('password').focus();
            });

            document.getElementById('deleteAccountCancel').addEventListener('click', () => {
                confirmForm.hidden = true;
                open.hidden = false;
            });
        })();
    </script>
</section>
