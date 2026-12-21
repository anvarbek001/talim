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

        @if ($user->hasRole('teacher'))
            <div class="set-public">
                <div class="set-public-head">
                    <i class="bi bi-globe2"></i>
                    <div>
                        <strong>{{ __('Ommaviy profil') }}</strong>
                        <span>{{ __("Bu ma'lumotlar o'qituvchi sahifangizda (katalogda) ko'rinadi va o'quvchilarga sizni tanlashga yordam beradi.") }}</span>
                    </div>
                </div>

                <div class="set-fields">
                    <div class="set-fields is-2">
                        <div class="set-field">
                            <label for="teaching_subject">{{ __('Fan / mutaxassislik') }}</label>
                            <div class="set-input-wrap">
                                <i class="bi bi-journal-bookmark"></i>
                                <input id="teaching_subject" name="teaching_subject" type="text" maxlength="120"
                                    class="set-input @error('teaching_subject') is-invalid @enderror"
                                    value="{{ old('teaching_subject', $user->teaching_subject) }}" placeholder="{{ __('Masalan: Matematika') }}">
                            </div>
                            @error('teaching_subject')
                                <div class="set-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="set-field">
                            <label for="experience_years">{{ __('Tajriba (yil)') }}</label>
                            <div class="set-input-wrap">
                                <i class="bi bi-award"></i>
                                <input id="experience_years" name="experience_years" type="number" min="0" max="60"
                                    class="set-input @error('experience_years') is-invalid @enderror"
                                    value="{{ old('experience_years', $user->experience_years) }}" placeholder="5">
                            </div>
                            @error('experience_years')
                                <div class="set-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="set-field">
                        <label for="bio">{{ __("O'zingiz haqingizda") }}</label>
                        <textarea id="bio" name="bio" rows="4" maxlength="1000" class="set-input set-textarea @error('bio') is-invalid @enderror"
                            placeholder="{{ __("Qayerda dars bergansiz, qanday natijalarga erishgansiz, darslaringiz kimlar uchun?") }}">{{ old('bio', $user->bio) }}</textarea>
                        <div class="set-hint">{{ __('1000 belgigacha.') }}</div>
                        @error('bio')
                            <div class="set-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="set-fields is-3">
                        @foreach ([
                            ['name' => 'telegram_url', 'label' => 'Telegram', 'icon' => 'bi-telegram', 'placeholder' => 'https://t.me/...'],
                            ['name' => 'instagram_url', 'label' => 'Instagram', 'icon' => 'bi-instagram', 'placeholder' => 'https://instagram.com/...'],
                            ['name' => 'youtube_url', 'label' => 'YouTube', 'icon' => 'bi-youtube', 'placeholder' => 'https://youtube.com/@...'],
                        ] as $social)
                            <div class="set-field">
                                <label for="{{ $social['name'] }}">{{ $social['label'] }}</label>
                                <div class="set-input-wrap">
                                    <i class="bi {{ $social['icon'] }}"></i>
                                    <input id="{{ $social['name'] }}" name="{{ $social['name'] }}" type="url" maxlength="255"
                                        class="set-input @error($social['name']) is-invalid @enderror"
                                        value="{{ old($social['name'], $user->{$social['name']}) }}" placeholder="{{ $social['placeholder'] }}">
                                </div>
                                @error($social['name'])
                                    <div class="set-error">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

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
