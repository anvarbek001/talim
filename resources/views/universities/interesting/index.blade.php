@extends(auth()->user()->isUniversityUser() ? 'layouts.university' : 'layouts.teacher')

@section('title', __("O'quv o'yinlari"))
@section('body')
    <style>
        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 18px;
        }

        .game-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        a.game-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow);
            border-color: var(--primary);
        }

        .game-cover {
            position: relative;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), #9C8CFF);
            overflow: hidden;
        }

        .game-cover::before,
        .game-cover::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
        }

        .game-cover::before {
            width: 150px;
            height: 150px;
            top: -60px;
            right: -40px;
        }

        .game-cover::after {
            width: 100px;
            height: 100px;
            bottom: -45px;
            left: -25px;
        }

        .letter-tile {
            position: relative;
            z-index: 1;
            width: 42px;
            height: 48px;
            border-radius: 11px;
            background: #fff;
            color: var(--primary);
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px -6px rgba(0, 0, 0, .3);
            transition: transform .3s ease;
        }

        .letter-tile:nth-child(1) {
            transform: rotate(-8deg) translateY(4px);
        }

        .letter-tile:nth-child(2) {
            transform: rotate(5deg) translateY(-6px);
        }

        .letter-tile:nth-child(3) {
            transform: rotate(-4deg) translateY(6px);
        }

        .letter-tile:nth-child(4) {
            transform: rotate(9deg) translateY(-3px);
        }

        .letter-tile:nth-child(5) {
            transform: rotate(-6deg) translateY(5px);
        }

        a.game-card:hover .letter-tile {
            transform: rotate(0) translateY(0);
        }

        .game-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 2;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 700;
            background: rgba(255, 255, 255, .22);
            color: #fff;
            backdrop-filter: blur(6px);
        }

        .game-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .game-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }

        .game-desc {
            color: var(--muted);
            font-size: .85rem;
            line-height: 1.5;
            margin: 0;
        }

        .game-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 2px;
        }

        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .74rem;
            font-weight: 600;
            background: var(--bg-soft);
            color: var(--muted);
        }

        .meta-chip.mint {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .game-foot {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: .88rem;
            color: var(--primary);
        }

        .game-foot .arrow {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .25s;
        }

        a.game-card:hover .arrow {
            background: var(--primary);
            color: #fff;
            transform: translateX(4px);
        }

        /* Tez orada kartasi */
        .game-card.soon {
            opacity: .7;
            border-style: dashed;
            box-shadow: none;
        }

        .game-card.soon .game-cover {
            background: var(--bg-soft);
        }

        .game-card.soon .game-cover i {
            font-size: 2.4rem;
            color: var(--muted);
            position: relative;
            z-index: 1;
        }

        .game-card.soon .game-foot {
            color: var(--muted);
        }

        /* Ha / Yo'q kartasi */
        .game-cover.yn {
            background: linear-gradient(135deg, #12B886, #0CA678 45%, #FF6B6B 55%, #F03E3E);
            gap: 14px;
        }

        .yn-badge {
            position: relative;
            z-index: 1;
            width: 62px;
            height: 62px;
            border-radius: 18px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 10px 22px -8px rgba(0, 0, 0, .35);
            transition: transform .3s ease;
        }

        .yn-badge.yes {
            color: var(--mint);
            transform: rotate(-9deg) translateY(4px);
        }

        .yn-badge.no {
            color: var(--coral);
            transform: rotate(9deg) translateY(-4px);
        }

        .yn-vs {
            position: relative;
            z-index: 2;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .25);
            backdrop-filter: blur(6px);
            color: #fff;
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: .95rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        a.game-card:hover .yn-badge.yes {
            transform: rotate(0) translateY(-4px) scale(1.06);
        }

        a.game-card:hover .yn-badge.no {
            transform: rotate(0) translateY(-4px) scale(1.06);
        }

        .game-card.yn-card:hover {
            border-color: var(--mint);
        }

        .game-card.yn-card .game-foot {
            color: var(--mint);
        }

        .game-card.yn-card .game-foot .arrow {
            background: var(--mint-soft);
        }

        a.game-card.yn-card:hover .arrow {
            background: var(--mint);
        }

        /* Narx belgisi (o'ng yuqori burchak) */
        .price-tag {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 800;
            background: rgba(23, 23, 29, .55);
            color: #fff;
            backdrop-filter: blur(6px);
        }

        .price-tag.is-free {
            background: #fff;
            color: var(--mint);
        }

        .price-tag.is-open {
            background: rgba(255, 255, 255, .9);
            color: var(--primary);
        }

        .premium-icon {
            position: relative;
            z-index: 1;
            width: 76px;
            height: 76px;
            border-radius: 22px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--text);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, .4);
            transform: rotate(-6deg);
            transition: transform .3s ease;
        }

        /* Ikon o'yin rangida — oq kvadrat ustida tungi rejimda ham aniq ko'rinadi
           (ilgari var(--text) edi: tungi rejimda oq ustida oq bo'lib qolardi). */
        .premium-icon i {
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: #6C5CE7;
        }

        a.game-card:hover .premium-icon {
            transform: rotate(0) scale(1.06);
        }

        .game-card.is-locked .game-foot {
            color: var(--muted);
        }

        .game-card.is-locked .game-foot .arrow {
            background: var(--bg-soft);
        }

        a.game-card.is-locked:hover .arrow {
            background: var(--amber);
            color: #fff;
        }

        /* Obuna paneli */
        .sub-panel {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            padding: 20px 22px;
            margin-bottom: 22px;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: linear-gradient(135deg, var(--primary-soft), var(--amber-soft));
            scroll-margin-top: 90px;
        }

        .sub-panel.is-active {
            background: var(--mint-soft);
        }

        .sub-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: var(--card);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            flex-shrink: 0;
            box-shadow: var(--shadow-sm);
        }

        .sub-panel.is-active .sub-icon {
            color: var(--mint);
        }

        .sub-text {
            flex: 1;
            min-width: 240px;
        }

        .sub-title {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.08rem;
            margin-bottom: 3px;
        }

        .sub-desc {
            color: var(--muted);
            font-size: .86rem;
            line-height: 1.55;
        }

        .sub-buy {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .sub-price {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.45rem;
            color: var(--primary);
            white-space: nowrap;
        }

        .sub-price span {
            font-size: .74rem;
            font-weight: 600;
            color: var(--muted);
        }

        .sub-buttons {
            display: flex;
            gap: 8px;
        }

        .sub-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 10px 16px;
            border-radius: 11px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            white-space: nowrap;
        }

        .sub-btn:hover {
            background: #5A4BD6;
        }

        .sub-btn-outline {
            background: var(--card);
            border: 1.5px solid var(--line);
            color: var(--text);
        }

        .sub-btn-outline:hover {
            background: var(--card);
            border-color: var(--primary);
            color: var(--primary);
        }

        .mine-alert-error {
            background: var(--coral-soft);
            color: var(--coral);
        }

        @media (max-width: 575px) {
            .sub-buy,
            .sub-buttons,
            .sub-buttons form {
                width: 100%;
            }

            .sub-buttons form {
                flex: 1;
            }

            .sub-btn {
                width: 100%;
            }
        }
    </style>

    <div class="page fade-up">
        <div class="page-head">
            <div>
                <div class="greet-eyebrow">{{ __("O'yin bilan o'rganish") }}</div>
                <h1>{{ __("O'quv o'yinlari") }}</h1>
                <p class="page-sub">O'ynab o'rganing: o'quvchilar uchun turli usuldagi o'quv o'yinlari. To'plam yarating, QR kodni ko'rsating — o'quvchilar telefonidan o'ynaydi.</p>
            </div>
        </div>

        @include('layouts.partials.ai-coming-soon', [
            'aiTitle' => "SI bilan o'yinlarni tez tuzish",
            'aiText' => "Tez orada mavzu nomini yozishning o'zi kifoya bo'ladi — anagramma so'zlari, viktorina savollari va boshqa o'yinlar to'plamini sun'iy intellekt tayyorlaydi.",
            'aiFeatures' => ["Barcha o'yin turlari uchun", "Fan atamalaridan so'zlar", "Vaqtingizni tejaydi"],
            'aiFeature' => 'games',
            'aiLiveText' => "To'plamni oching yoki yangisini yarating — to'plam sahifasidagi \"SI bilan to'ldirish\" blokiga mavzuni yozing, qolganini SI qiladi.",
        ])

        @if (session('success'))
            <div class="mine-alert"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mine-alert mine-alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif

        @if ($showSubscription)
            <div class="sub-panel {{ $subscription ? 'is-active' : '' }}" id="obuna">
                <div class="sub-icon"><i class="bi {{ $subscription ? 'bi-patch-check-fill' : 'bi-stars' }}"></i></div>
                <div class="sub-text">
                    @if ($subscription)
                        <div class="sub-title">Obuna faol</div>
                        <div class="sub-desc">Barcha {{ count($premiumGames) + 2 }} ta o'yin ochiq —
                            <strong>{{ $subscription->expires_at?->format('d.m.Y') }}</strong> gacha.
                            Muddat tugagach, shu yerdan yangilaysiz.</div>
                    @else
                        <div class="sub-title">Barcha o'yinlarni oching</div>
                        <div class="sub-desc">Anagramma va Ha/Yo'q bepul. Oylik obuna bilan yana
                            {{ count($premiumGames) }} ta o'yin ochiladi: viktorina, so'z qidiruv, xotira o'yini va boshqalar.
                            Balansingiz: <strong>{{ number_format($balance, 0, '.', ' ') }} so'm</strong>.
                            @if (Route::has('teacher-plans.index') && auth()->user()->hasRole('teacher'))
                                <br><a href="{{ route('teacher-plans.index') }}#premium" style="font-weight:700;"><i class="bi bi-gem"></i>
                                    Premium paket: o'yinlar + guruhlar bitta obunada</a>
                            @endif
                        </div>
                    @endif
                </div>
                @unless ($subscription)
                    <div class="sub-buy">
                        <div class="sub-price">{{ number_format($plan->price, 0, '.', ' ') }} <span>so'm / oy</span></div>
                        <div class="sub-buttons">
                            <form action="{{ route('student-purchases.store', ['game_plan', $plan->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="sub-btn sub-btn-outline"><i class="bi bi-wallet2"></i> Balansdan</button>
                            </form>
                            <form action="{{ route('click.pay', ['game_plan', $plan->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="sub-btn"><i class="bi bi-bag-check"></i> Click orqali</button>
                            </form>
                        </div>
                    </div>
                @endunless
            </div>
        @endif

        <div class="games-grid">

            {{-- 1. Anagramma --}}
            <a href="{{ route('anagramma.index') }}" class="game-card">
                <div class="game-cover">
                    <span class="game-tag">So'z o'yini</span>
                    <span class="price-tag is-free"><i class="bi bi-gift-fill"></i> Bepul</span>
                    <div class="letter-tile">R</div>
                    <div class="letter-tile">S</div>
                    <div class="letter-tile">A</div>
                    <div class="letter-tile">D</div>
                    <div class="letter-tile">Q</div>
                </div>
                <div class="game-body">
                    <h3 class="game-title">Anagramma</h3>
                    <p class="game-desc">Aralashtirib yuborilgan harflardan to'g'ri so'zni toping. Fan atamalarini
                        yodlashning qiziqarli usuli.</p>
                    {{-- <div class="game-meta">
                        <span class="meta-chip"><i class="bi bi-clock"></i> 5-10 daqiqa</span>
                        <span class="meta-chip"><i class="bi bi-person"></i> Yakka</span>
                        <span class="meta-chip mint"><i class="bi bi-lightning-charge-fill"></i> Oson</span>
                    </div> --}}
                    <div class="game-foot">
                        <span>Boshlash</span>
                        <span class="arrow"><i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            </a>

            {{-- 2. Ha/Yo'q --}}
            <a href="{{ route('yesno.index') }}" class="game-card yn-card">
                <div class="game-cover yn">
                    <span class="game-tag">Ha/Yo'q o'yini</span>
                    <span class="price-tag is-free"><i class="bi bi-gift-fill"></i> Bepul</span>
                    <div class="yn-badge yes"><i class="bi bi-check-lg"></i></div>
                    <div class="yn-vs">?</div>
                    <div class="yn-badge no"><i class="bi bi-x-lg"></i></div>
                </div>
                <div class="game-body">
                    <h3 class="game-title">Ha/Yo'q</h3>
                    <p class="game-desc">Berilgan tasdiqlarni o'qing va ular to'g'ri yoki noto'g'riligini tez aniqlang.</p>
                    <div class="game-foot">
                        <span>Boshlash</span>
                        <span class="arrow"><i class="bi bi-arrow-right"></i></span>
                    </div>
                </div>
            </a>

            {{-- Obuna orqali ochiladigan o'yinlar --}}
            @foreach ($premiumGames as $premiumGame)
                <a href="{{ $canUsePremiumGames ? route('games.index', $premiumGame) : '#obuna' }}"
                    class="game-card premium-card {{ $canUsePremiumGames ? '' : 'is-locked' }}">
                    <div class="game-cover premium-cover" style="background: {{ $premiumGame->gradient() }};">
                        <span class="game-tag">{{ $premiumGame->tag() }}</span>
                        <span class="price-tag {{ $canUsePremiumGames ? 'is-open' : '' }}">
                            <i class="bi {{ $canUsePremiumGames ? 'bi-unlock-fill' : 'bi-lock-fill' }}"></i>
                            {{ $canUsePremiumGames ? 'Ochiq' : 'Obuna' }}
                        </span>
                        <div class="premium-icon"><i class="bi {{ $premiumGame->icon() }}" style="background-image: {{ $premiumGame->gradient() }};"></i></div>
                    </div>
                    <div class="game-body">
                        <h3 class="game-title">{{ $premiumGame->label() }}</h3>
                        <p class="game-desc">{{ $premiumGame->description() }}</p>
                        <div class="game-foot">
                            <span>{{ $canUsePremiumGames ? 'Boshlash' : 'Obuna bilan ochiladi' }}</span>
                            <span class="arrow"><i class="bi {{ $canUsePremiumGames ? 'bi-arrow-right' : 'bi-lock' }}"></i></span>
                        </div>
                    </div>
                </a>
            @endforeach

        </div>
    </div>
@endsection
