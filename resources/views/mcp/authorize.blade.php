<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    @include('partials.favicon')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Ruxsat berish — :v1', ['v1' => config('app.name', 'DarsQil')]) }}</title>
    <link href="{{ asset('vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css') }}" rel="stylesheet">
    <style>
        :root { --bg: #0F1115; --card: #171A21; --line: #2A2F3A; --text: #ECEEF3; --muted: #9AA3B2; --brand: #7C5CFF; --claude: #D97757; --mint: #3ECF8E; }
        @media (prefers-color-scheme: light) { :root { --bg: #F5F6FA; --card: #FFFFFF; --line: #E3E6EE; --text: #161A23; --muted: #5E6778; } }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; background: var(--bg); color: var(--text); font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
        .box { width: 100%; max-width: 440px; background: var(--card); border: 1px solid var(--line); border-radius: 18px; padding: 28px 24px; box-shadow: 0 20px 50px rgba(0, 0, 0, .25); }
        .logos { display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 18px; }
        .logo { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #fff; }
        .logo-app { background: linear-gradient(135deg, var(--brand), #F2A93B); }
        .logo-client { background: var(--claude); }
        .logos .bi-arrow-left-right { color: var(--muted); }
        h1 { font-size: 1.25rem; text-align: center; margin: 0 0 6px; }
        .sub { text-align: center; color: var(--muted); font-size: .9rem; margin: 0 0 20px; line-height: 1.5; }
        .who { display: flex; gap: 10px; align-items: center; padding: 12px; border-radius: 12px; border: 1px solid var(--line); margin-bottom: 16px; font-size: .88rem; }
        .who i { font-size: 1.3rem; color: var(--brand); }
        .who small { display: block; color: var(--muted); }
        ul { list-style: none; padding: 0; margin: 0 0 20px; display: flex; flex-direction: column; gap: 8px; font-size: .86rem; }
        li { display: flex; gap: 8px; align-items: flex-start; }
        li .bi-check-circle-fill { color: var(--mint); }
        li .bi-x-circle-fill { color: #e5484d; }
        .actions { display: flex; gap: 10px; }
        .actions form { flex: 1; }
        .locked { display: flex; gap: 10px; align-items: flex-start; margin: 0 0 16px; padding: 12px 14px; border-radius: 12px; background: rgba(242, 169, 59, .12); border: 1px solid rgba(242, 169, 59, .4); font-size: .86rem; }
        .locked > i { color: #F2A93B; font-size: 1.1rem; }
        .locked div { display: flex; flex-direction: column; gap: 4px; }
        .locked a { color: #D98A10; font-weight: 700; text-decoration: none; }
        button { width: 100%; padding: 12px; border-radius: 12px; font: inherit; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
        .btn-deny { background: transparent; color: var(--text); border: 1px solid var(--line); }
        .btn-approve { background: var(--brand); color: #fff; border: none; }
        .btn-approve:disabled { opacity: .7; cursor: default; }
        .note { margin: 16px 0 0; font-size: .76rem; color: var(--muted); text-align: center; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="box">
        <div class="logos">
            <div class="logo logo-app">D</div>
            <i class="bi bi-arrow-left-right"></i>
            <div class="logo logo-client"><i class="bi bi-stars"></i></div>
        </div>

        <h1>{{ __(':client DarsQil hisobingizga ulanmoqchi', ['client' => $client->name]) }}</h1>
        <p class="sub">{{ __("Ruxsat bersangiz, u sizning nomingizdan platformadagi ma'lumotlaringiz bilan ishlay oladi.") }}</p>

        <div class="who">
            <i class="bi bi-person-circle"></i>
            <div>
                {{ $user->name }}
                <small>{{ $user->email }}</small>
            </div>
        </div>

        <ul>
            <li><i class="bi bi-check-circle-fill"></i> {{ __("Fan, sinf, bo'lim va mavzularingizni ko'rish va yangilarini qo'shish") }}</li>
            <li><i class="bi bi-check-circle-fill"></i> {{ __("Mavzu testlarini ko'rish va yangi test yaratish") }}</li>
            <li><i class="bi bi-check-circle-fill"></i> {{ __("Test natijalarini ko'rish (o'qituvchi — o'z o'quvchilariniki, o'quvchi — o'ziniki)") }}</li>
            <li><i class="bi bi-x-circle-fill"></i> {{ __("To'lov qilish, parolni ko'rish yoki hisobni o'chirish mumkin emas") }}</li>
        </ul>

        @unless ($user->canConnectClaude())
            <div class="locked">
                <i class="bi bi-gem"></i>
                <div>
                    <strong>{{ __('Claude konnektori Premium obunachilar uchun') }}</strong>
                    <span>{{ $user->hasRole('teacher') ? __("Ulash uchun Premium paketni faollashtiring.") : __("Ulash uchun biror o'qituvchiga obuna bo'ling.") }}</span>
                    <a href="{{ $user->aiUpgradeUrl() }}">{{ $user->hasRole('teacher') ? __('Premium olish') : __("Obuna bo'lish") }} <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        @endunless
        <div class="actions">
            <form method="POST" action="{{ route('passport.authorizations.deny') }}" id="denyForm">
                @csrf
                @method('DELETE')
                <input type="hidden" name="state" value="">
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit" class="btn-deny"><i class="bi bi-x-lg"></i> {{ __('Rad etish') }}</button>
            </form>

            @if ($user->canConnectClaude())
            <form method="POST" action="{{ route('passport.authorizations.approve') }}" id="authorizeForm">
                @csrf
                <input type="hidden" name="state" value="">
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit" class="btn-approve" id="authorizeButton"><i class="bi bi-shield-check"></i> <span id="authorizeText">{{ __('Ruxsat berish') }}</span></button>
            </form>
            @endif
        </div>

        <p class="note">{{ __("Ulanishni istalgan vaqtda uzishingiz mumkin. Faqat o'zingiz ishonadigan ilovaga ruxsat bering.") }}</p>
    </div>

    <script>
        // Ruxsat yoki rad etilgandan so'ng ilova o'z oynasiga qaytaradi — bu oyna yopiladi.
        document.getElementById('authorizeForm')?.addEventListener('submit', function() {
            document.getElementById('authorizeButton').disabled = true;
            document.getElementById('authorizeText').textContent = @js(__('Ulanmoqda...'));
            setTimeout(function() { window.close(); }, 5000);
        });
        document.getElementById('denyForm').addEventListener('submit', function() {
            setTimeout(function() { window.close(); }, 200);
        });
    </script>
</body>
</html>
