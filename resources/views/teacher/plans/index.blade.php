@extends('layouts.teacher')

@section('title', __('Tariflar'))

@section('content')
    @php($money = fn ($value) => number_format((int) $value, 0, '.', ' '))
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Tariflar') }}</h1>
                <p class="page-sub">{{ __('Platformadagi barcha pullik xizmatlar va narxlar bitta joyda. Hammasini birdaniga') }}
                    <strong>{{ __('Premium paket') }}</strong> {{ __('bilan oling yoki keraklisini alohida tanlang.') }}</p>
            </div>
        </div>

        @if (session('error'))
            <div class="tp-alert tp-alert-error fade-up"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="tp-alert fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        {{-- PREMIUM PAKET --}}
        <div class="tp-bundle fade-up {{ $bundlePurchase ? 'is-active' : '' }}" id="premium">
            <div class="tp-bundle-main">
                <div class="tp-bundle-eyebrow"><i class="bi bi-gem"></i> {{ __('Hammasi bitta obunada') }}</div>
                <h2 class="tp-bundle-name">{{ $bundle->name }}</h2>
                <ul class="tp-bundle-list">
                    @if ($liveEnabled)
                        @if ($groupLimitsEnabled)
                            <li><i class="bi bi-check-circle-fill"></i> <strong>{{ $bundle->max_groups }} tagacha</strong> {{ __('guruh va jonli darslar') }}</li>
                        @else
                            <li><i class="bi bi-check-circle-fill"></i> {{ __('Cheklanmagan guruh va jonli darslar') }}</li>
                        @endif
                    @endif
                    <li><i class="bi bi-check-circle-fill"></i> {{ __('Barcha') }} <strong>{{ $premiumGamesCount }} ta</strong> {{ __("pullik o'yin (qiziqarli darslar)") }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ __("Bitta to'lov, bitta muddat — alohida-alohida yangilash shart emas") }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> {{ __("Kelajakda qo'shiladigan pullik xizmatlar ham shu paketga kiradi") }}</li>
                </ul>
            </div>
            <div class="tp-bundle-side">
                @if ($savings > 0)
                    <div class="tp-old-price">{{ __(":amount so'm", ['amount' => $money($separateTotal)]) }}</div>
                @endif
                <div class="tp-bundle-price">{{ $money($bundle->price) }} <span>{{ __("so'm / oy") }}</span></div>
                @if ($savings > 0)
                    <div class="tp-save">{{ __(":v1 so'm tejaysiz", ['v1' => $money($savings)]) }}</div>
                @endif

                @if ($bundlePurchase)
                    <div class="tp-active-note"><i class="bi bi-patch-check-fill"></i> {{ __('Faol —') }}
                        {{ $bundlePurchase->expires_at?->format('d.m.Y') }} gacha</div>
                @else
                    <div class="tp-buy-row">
                        <form action="{{ route('click.pay', ['all_access', $bundle->id]) }}" method="POST">
                            @csrf
                            <button type="submit" class="tp-btn tp-btn-gold"><i class="bi bi-bag-check"></i> {{ __('Click orqali') }}</button>
                        </form>
                        <form action="{{ route('student-purchases.store', ['all_access', $bundle->id]) }}" method="POST">
                            @csrf
                            <button type="submit" class="tp-btn tp-btn-ghost"><i class="bi bi-wallet2"></i> {{ __('Balansdan (:v1)', ['v1' => $money($balance)]) }}</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        @include('layouts.partials.ai-coming-soon', [
            'aiTitle' => __("SI yordamchi — Premium paketga qo'shiladi"),
            'aiText' => \App\Models\Setting::aiEnabled()
                ? __("Test va o'yinlarni sun'iy intellekt bilan tuzish hamda o'quvchilar natijalarini SI tahlili — Premium paketga bonus sifatida beriladi.")
                : __("Test va o'yinlarni sun'iy intellekt bilan tuzish hamda o'quvchilar natijalarini SI tahlili tez orada ishga tushadi. Narxlar ishga tushganda e'lon qilinadi."),
            'aiFeatures' => [__("SI bilan test tuzish"), __("SI bilan o'yin tuzish"), __("Natijalar tahlili")],
            'aiLiveText' => __("SI Premium paketingizga bonus sifatida qo'shilgan: Testlarim, O'quv o'yinlari va O'quvchilarim sahifalarida ishlatishingiz mumkin."),
        ])

        {{-- ALOHIDA TARIFLAR --}}
        <h3 class="tp-section-title fade-up">{{ __('Alohida tariflar') }}</h3>
        <p class="tp-section-sub fade-up">
            @if ($bundlePurchase)
                {{ __('Premium paket faol — quyidagilarni alohida sotib olishingiz shart emas.') }}
            @else
                {{ __("Faqat bitta xizmat kerak bo'lsa, uni alohida ham olishingiz mumkin.") }}
            @endif
        </p>

        <div class="tp-grid">
            <div class="tp-card fade-up {{ $gamesSubscription ? 'is-active' : '' }}">
                @if ($gamesSubscription)
                    <div class="tp-badge">{{ __('Faol') }}</div>
                @endif
                <div class="tp-card-icon"><i class="bi bi-controller"></i></div>
                <div class="tp-card-name">{{ $gamePlan->name }}</div>
                <div class="tp-card-price">{{ $money($gamePlan->price) }} <span>{{ __("so'm / oy") }}</span></div>
                <div class="tp-card-desc">{{ trans_choice("Anagramma va Ha/Yo'q bepul; obuna bilan yana :v1 ta o'yin ochiladi.", $premiumGamesCount, ['v1' => $premiumGamesCount]) }}</div>
                @unless ($gamesSubscription || $bundlePurchase)
                    <div class="tp-buy-col">
                        <form action="{{ route('click.pay', ['game_plan', $gamePlan->id]) }}" method="POST">
                            @csrf
                            <button type="submit" class="tp-btn tp-btn-primary"><i class="bi bi-bag-check"></i> {{ __('Click orqali') }}</button>
                        </form>
                        <form action="{{ route('student-purchases.store', ['game_plan', $gamePlan->id]) }}" method="POST">
                            @csrf
                            <button type="submit" class="tp-btn tp-btn-outline"><i class="bi bi-wallet2"></i> {{ __('Balansdan') }}</button>
                        </form>
                    </div>
                @endunless
            </div>

            @foreach ($groupPlans as $plan)
                @php($isActive = $activeGroupPlan && $activeGroupPlan->id === $plan->id)
                <div class="tp-card fade-up {{ $isActive ? 'is-active' : '' }}">
                    @if ($isActive)
                        <div class="tp-badge">{{ __('Faol') }}</div>
                    @endif
                    <div class="tp-card-icon"><i class="bi bi-camera-video-fill"></i></div>
                    <div class="tp-card-name">Guruh tarifi: {{ $plan->name }}</div>
                    <div class="tp-card-price">{{ $money($plan->price) }} <span>{{ __("so'm / oy") }}</span></div>
                    <div class="tp-card-desc">{{ __('Bir vaqtda') }} <strong>{{ $plan->max_groups }} tagacha</strong> {{ __('guruh va jonli darslar') }}
                        {{ __('(bepul: :v1 ta).', ['v1' => \App\Models\User::FREE_GROUP_SLOTS]) }}
                        @if (config('livekit.free_monthly_minutes') > 0)
                            {{ __("Jonli darslarga oylik daqiqa limiti qo'yilmaydi.") }}
                        @endif
                    </div>
                    @unless ($isActive || $bundlePurchase)
                        <div class="tp-buy-col">
                            <form action="{{ route('click.pay', ['group_plan', $plan->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="tp-btn tp-btn-primary"><i class="bi bi-bag-check"></i> {{ __('Click orqali') }}</button>
                            </form>
                            <form action="{{ route('student-purchases.store', ['group_plan', $plan->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="tp-btn tp-btn-outline"><i class="bi bi-wallet2"></i> {{ __('Balansdan') }}</button>
                            </form>
                        </div>
                    @endunless
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .tp-alert { display: flex; align-items: center; gap: 10px; background: var(--mint-soft); color: var(--mint); border-radius: 12px; padding: 13px 16px; font-weight: 600; font-size: .88rem; margin-bottom: 20px; }
        .tp-alert-error { background: var(--coral-soft); color: var(--coral); }
        .tp-bundle { display: flex; gap: 28px; flex-wrap: wrap; align-items: center; justify-content: space-between; padding: 28px; border-radius: 20px; margin-bottom: 30px; color: #fff; background: linear-gradient(135deg, #141B33 0%, #2A3470 100%); box-shadow: 0 16px 40px rgba(20, 27, 51, .25); position: relative; overflow: hidden; }
        .tp-bundle::after { content: ''; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(circle, rgba(242, 169, 59, .35), transparent 70%); pointer-events: none; }
        .tp-bundle.is-active { box-shadow: 0 0 0 3px #F2A93B, 0 16px 40px rgba(20, 27, 51, .25); }
        .tp-bundle-main { flex: 1 1 320px; min-width: 0; }
        .tp-bundle-eyebrow { color: #F2A93B; font-size: .75rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .tp-bundle-name { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.7rem; margin: 6px 0 14px; color: #fff; }
        .tp-bundle-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; font-size: .9rem; color: #D5D9EE; }
        .tp-bundle-list i { color: #F2A93B; margin-right: 6px; }
        .tp-bundle-list strong { color: #fff; }
        .tp-bundle-side { flex: 0 1 280px; text-align: center; position: relative; z-index: 1; }
        .tp-old-price { color: #9AA1C4; text-decoration: line-through; font-size: .9rem; }
        .tp-bundle-price { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 2.1rem; color: #F2A93B; line-height: 1.2; }
        .tp-bundle-price span { font-size: .8rem; color: #C7CBE0; font-weight: 600; }
        .tp-save { display: inline-block; margin: 8px 0 16px; background: rgba(18, 184, 134, .18); color: #3EE0AE; font-weight: 700; font-size: .8rem; padding: 4px 12px; border-radius: 999px; }
        .tp-active-note { margin-top: 12px; color: #3EE0AE; font-weight: 700; }
        .tp-buy-row, .tp-buy-col { display: flex; flex-direction: column; gap: 8px; }
        .tp-btn { width: 100%; padding: 11px 18px; border-radius: 10px; border: none; font-weight: 700; font-size: .86rem; display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; }
        .tp-btn-gold { background: #F2A93B; color: #141B33; }
        .tp-btn-gold:hover { background: #FFB955; }
        .tp-btn-ghost { background: rgba(255, 255, 255, .08); color: #fff; border: 1px solid rgba(255, 255, 255, .2); }
        .tp-btn-primary { background: var(--primary); color: #fff; }
        .tp-btn-outline { background: transparent; border: 1.5px solid var(--line); color: var(--muted); }
        .tp-btn-outline:hover { border-color: var(--primary); color: var(--primary); }
        .tp-section-title { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.15rem; margin: 0 0 4px; }
        .tp-section-sub { color: var(--muted); font-size: .86rem; margin-bottom: 16px; }
        .tp-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(230px, 100%), 1fr)); gap: 18px; }
        .tp-card { position: relative; background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 22px 18px; box-shadow: var(--shadow-sm); text-align: center; display: flex; flex-direction: column; }
        .tp-card.is-active { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-soft); }
        .tp-badge { position: absolute; top: -11px; left: 50%; transform: translateX(-50%); background: var(--primary); color: #fff; font-size: .68rem; font-weight: 800; padding: 4px 12px; border-radius: 20px; }
        .tp-card-icon { width: 46px; height: 46px; margin: 0 auto 10px; border-radius: 12px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .tp-card-name { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1rem; margin-bottom: 6px; }
        .tp-card-price { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.35rem; color: var(--primary); margin-bottom: 8px; }
        .tp-card-price span { font-size: .72rem; font-weight: 600; color: var(--muted); }
        .tp-card-desc { color: var(--muted); font-size: .83rem; margin-bottom: 16px; flex: 1; }
    </style>
@endsection
