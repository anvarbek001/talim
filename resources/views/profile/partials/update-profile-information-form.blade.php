<section>
    <div class="set-head">
        <span class="set-head-icon"><i class="bi bi-person-circle"></i></span>
        <div>
            <h2>{{ __("Profil ma'lumotlari") }}</h2>
            <p>{{ __("Ismingiz, emailingiz va profil rasmingiz o'quvchilarga shu ko'rinishda chiqadi.") }}</p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="set-fields">
            <div class="set-field">
                <label for="avatar">{{ __('Profil rasmi') }}</label>
                <div class="set-avatar">
                    @if ($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="set-avatar-img" id="avatarPreview">
                    @else
                        <span class="set-avatar-img" id="avatarPreview">{{ $user->initials() }}</span>
                    @endif
                    <div class="set-avatar-body">
                        <label for="avatar" class="set-btn is-ghost is-sm" style="margin:0;">
                            <i class="bi bi-upload"></i> {{ __('Rasm tanlash') }}
                        </label>
                        <input id="avatar" name="avatar" type="file" accept="image/*" class="set-file">
                        <div class="set-avatar-name" id="avatarName">{{ __('JPG yoki PNG, 2 MB gacha') }}</div>
                    </div>
                </div>
                @error('avatar')
                    <div class="set-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="set-fields is-2">
                <div class="set-field">
                    <label for="name">{{ __('Ism familiya') }}</label>
                    <div class="set-input-wrap">
                        <i class="bi bi-person"></i>
                        <input id="name" name="name" type="text" class="set-input @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}" required autocomplete="name">
                    </div>
                    @error('name')
                        <div class="set-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="set-field">
                    <label for="email">Email</label>
                    <div class="set-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="email" name="email" type="email" class="set-input @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}" required autocomplete="username">
                    </div>
                    @error('email')
                        <div class="set-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="set-note">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    {{ __('Emailingiz hali tasdiqlanmagan.') }}
                    <button form="send-verification" class="set-link-btn">{{ __('Tasdiqlash xatini qayta yuborish') }}</button>
                    @if (session('status') === 'verification-link-sent')
                        <div class="set-hint" style="color:var(--mint);">{{ __('Emailingizga yangi tasdiqlash havolasi yuborildi.') }}</div>
                    @endif
                </div>
            </div>
        @endif

        <div class="set-actions">
            <button type="submit" class="set-btn is-primary"><i class="bi bi-check2"></i> {{ __('Saqlash') }}</button>
            @if (session('status') === 'profile-updated')
                <span class="set-saved"><i class="bi bi-check-circle-fill"></i> {{ __('Saqlandi') }}</span>
            @endif
        </div>
    </form>

    <script>
        (function () {
            const input = document.getElementById('avatar');
            const name = document.getElementById('avatarName');
            const preview = document.getElementById('avatarPreview');

            input?.addEventListener('change', () => {
                const file = input.files[0];
                if (!file) return;
                name.textContent = file.name;

                const img = document.createElement('img');
                img.className = 'set-avatar-img';
                img.id = 'avatarPreview';
                img.alt = '';
                img.src = URL.createObjectURL(file);
                document.getElementById('avatarPreview').replaceWith(img);
            });
        })();
    </script>
</section>
