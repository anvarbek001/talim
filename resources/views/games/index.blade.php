@extends(auth()->user()->isUniversityUser() ? 'layouts.university' : 'layouts.teacher')

@section('title', $game->label())
@section('body')
    <style>
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            font-weight: 600;
            font-size: .85rem;
            margin-bottom: 10px;
            transition: .2s;
        }

        .back-link:hover {
            color: var(--primary);
        }

        /* Yaratish formasi */
        .create-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .create-row .input-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .create-row .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
        }

        .create-row input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border-radius: 12px;
            border: 1.5px solid var(--line);
            background: var(--bg-soft);
            color: var(--text);
            font-family: inherit;
            font-size: .92rem;
            outline: none;
            transition: .2s;
        }

        .create-row input:focus {
            border-color: var(--primary);
            background: var(--card);
            box-shadow: 0 0 0 4px var(--primary-soft);
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
            transition: .2s;
        }

        .btn-main:hover {
            opacity: .9;
            transform: translateY(-2px);
        }

        /* Guruhlar to'ri */
        .groups-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(260px, 100%), 1fr));
            gap: 16px;
        }

        .group-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: .25s;
            position: relative;
            overflow: hidden;
        }

        .group-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: var(--shadow);
        }

        .group-top {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .group-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .group-icon.game-tone {
            color: #fff;
        }

        .tone-0 .group-icon {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .tone-1 .group-icon {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .tone-2 .group-icon {
            background: var(--amber-soft);
            color: var(--amber);
        }

        .tone-3 .group-icon {
            background: var(--coral-soft);
            color: var(--coral);
        }

        .group-name {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            margin: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .group-date {
            font-size: .75rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .group-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .g-stat {
            background: var(--bg-soft);
            border-radius: 12px;
            padding: 10px 12px;
        }

        .g-stat .lbl {
            font-size: .66rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .g-stat .val {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            margin-top: 2px;
        }

        .group-actions {
            display: flex;
            gap: 8px;
            margin-top: auto;
        }

        .btn-open {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            border-radius: 11px;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
            font-size: .85rem;
            transition: .2s;
        }

        .btn-open:hover {
            background: var(--primary);
            color: #fff;
        }

        .act-btn {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .act-btn.danger:hover {
            color: var(--coral);
            border-color: var(--coral);
            background: var(--coral-soft);
        }

        /* Bo'sh holat */
        .empty {
            text-align: center;
            padding: 46px 16px;
            color: var(--muted);
            background: var(--card);
            border: 1.5px dashed var(--line);
            border-radius: 18px;
        }

        .empty i {
            font-size: 2.4rem;
            display: block;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .empty b {
            display: block;
            color: var(--text);
            font-family: 'Sora', sans-serif;
            margin-bottom: 4px;
        }
    </style>

    <div class="page fade-up">
        <a href="{{ route('interesting.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> {{ __("Barcha o'yinlar") }}
        </a>

        <div class="page-head">
            <div>
                <div class="greet-eyebrow">{{ $game->tag() }}</div>
                <h1>{{ $game->label() }}</h1>
                <p class="page-sub">{{ $game->description() }} Har bir sinf yoki mavzu uchun alohida to'plam yarating —
                    {{ __("har birining o'z QR kodi va natijalari bo'ladi.") }}</p>
            </div>
        </div>

        @include('layouts.partials.ai-coming-soon', [
            'aiTitle' => __("SI bilan o'yin tuzish"),
            'aiText' => __("Mavzuni yozing — sun'iy intellekt bu o'yin uchun so'zlar, savollar va juftliklarni o'zi tayyorlab beradi."),
            'aiFeatures' => [__("Bir bosishda to'plam"), __("Sinf darajasiga moslash"), __("Tahrirlash imkoni")],
            'aiFeature' => 'games',
            'aiLiveText' => __("To'plamni oching yoki yangisini yarating — to'plam sahifasidagi \"SI bilan to'ldirish\" blokiga mavzuni yozing, qolganini SI qiladi."),
        ])

        @if (session('success'))
            <div class="mine-alert"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __("Yangi to'plam") }}</div>
                    <div class="card-sub-text">{{ __('Masalan: 7-A sinf, Biologiya 3-mavzu') }}</div>
                </div>
            </div>

            <form action="{{ route('games.sets.store', $game) }}" method="POST" class="create-row" autocomplete="off">
                @csrf
                <div class="input-wrap">
                    <i class="bi bi-collection"></i>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('7-A sinf') }}" required maxlength="100">
                </div>
                <button type="submit" class="btn-main"><i class="bi bi-plus-lg"></i> {{ __("To'plam yaratish") }}</button>
            </form>
            @error('name')
                <div style="color:var(--coral); font-size:.82rem; margin-top:8px;">{{ $message }}</div>
            @enderror
        </div>

        @if ($sets->isEmpty())
            <div class="empty">
                <i class="bi {{ $game->icon() }}"></i>
                <b>{{ __("Hali to'plam yo'q") }}</b>
                {{ __("Yuqoridagi forma orqali birinchi to'plamni yarating.") }}
            </div>
        @else
            <div class="groups-grid">
                @foreach ($sets as $set)
                    <div class="group-card">
                        <div class="group-top">
                            <div class="group-icon game-tone" style="background: {{ $game->gradient() }};"><i class="bi {{ $game->icon() }}"></i></div>
                            <div style="min-width:0;">
                                <h3 class="group-name" title="{{ $set->name }}">{{ $set->name }}</h3>
                                <div class="group-date">{{ $set->created_at->format('d.m.Y') }} da yaratilgan</div>
                            </div>
                        </div>

                        <div class="group-stats">
                            <div class="g-stat">
                                <div class="lbl"><i class="bi bi-list-ul"></i> {{ __($game->itemLabel().'lar') }}</div>
                                <div class="val">{{ $set->items_count }}</div>
                            </div>
                            <div class="g-stat">
                                <div class="lbl"><i class="bi bi-trophy"></i> {{ __('Natijalar') }}</div>
                                <div class="val">{{ $set->results_count }}</div>
                            </div>
                        </div>

                        <div class="group-actions">
                            <a href="{{ route('games.sets.show', $set) }}" class="btn-open">
                                {{ __('Ochish') }} <i class="bi bi-arrow-right"></i>
                            </a>
                            <form action="{{ route('games.sets.destroy', $set) }}" method="POST"
                                onsubmit="return confirm(@js(__("To'plam, uning elementlari va natijalari o'chadi. Davom etasizmi?")))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="act-btn danger" title="{{ __("O'chirish") }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
