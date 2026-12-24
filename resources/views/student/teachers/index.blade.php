@extends('layouts.student')

@section('title', __("O'qituvchilar"))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __("O'qituvchilar") }}</h1>
                <p class="page-sub">{{ __("O'qituvchiga obuna bo'lsangiz, uning barcha pullik bo'lim va kitoblari tanlagan muddatingiz davomida siz uchun ochiladi.") }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="tch-alert tch-alert-success fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="tch-alert tch-alert-error fade-up">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <a href="{{ route('student-payments.index') }}">{{ __("Hisobni to'ldirish") }} <i class="bi bi-arrow-right"></i></a>
            </div>
        @endif

        <div class="tch-toolbar fade-up">
            <div class="tch-balance">
                <i class="bi bi-wallet2"></i>
                {{ __('Balansingiz:') }} <strong>{{ __(":amount so'm", ['amount' => number_format($balance, 0, '.', ' ')]) }}</strong>
                <a href="{{ route('student-payments.index') }}" class="tch-topup">{{ __("To'ldirish") }}</a>
            </div>
            <form method="GET" action="{{ route('student-teachers.index') }}" class="tch-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="{{ $search }}" placeholder="{{ __("O'qituvchini qidirish...") }}">
            </form>
        </div>

        @if ($teachers->isEmpty())
            <div class="card tch-empty fade-up">{{ __("O'qituvchi topilmadi.") }}</div>
        @else
            <div class="tch-grid">
                @foreach ($teachers as $index => $teacher)
                    @php
                        $subscription = $subscriptions->get($teacher->id);
                        $isActive = $subscription?->isActive();
                    @endphp
                    <div class="card tch-card fade-up {{ $isActive ? 'is-subscribed' : '' }}" style="animation-delay:{{ min($index * 0.04, 0.3) }}s;">
                        <div class="tch-head">
                            <div class="tch-avatar">
                                @if ($teacher->avatarUrl())
                                    <img src="{{ $teacher->avatarUrl() }}" alt="{{ $teacher->name }}">
                                @else
                                    {{ $teacher->initials() }}
                                @endif
                            </div>
                            <div class="tch-name">{{ $teacher->name }}</div>
                        </div>

                        <div class="tch-counts">
                            <span><i class="bi bi-collection-play"></i> {{ $teacher->sections_count }} bo'lim</span>
                            <span><i class="bi bi-journal-bookmark"></i> {{ $teacher->books_count }} kitob</span>
                            <span><i class="bi bi-patch-question"></i> {{ $teacher->topic_tests_count }} test</span>
                        </div>

                        <div class="tch-foot">
                            @if ($isActive)
                                <div class="tch-active">
                                    <i class="bi bi-patch-check-fill"></i>
                                    {{ __('Obuna faol — :date gacha', ['date' => $subscription->expires_at?->format('d.m.Y') ?? __('muddatsiz')]) }}
                                </div>
                            @elseif ($teacher->subscription_price > 0)
                                <form action="{{ route('student-purchases.store', ['teacher', $teacher->id]) }}" method="POST">
                                    @csrf
                                    @include('partials.months-field', ['price' => $teacher->subscription_price])
                                    <button type="submit" class="tch-btn">
                                        <i class="bi bi-star-fill"></i>
                                        {{ $subscription ? 'Obunani yangilash' : "Obuna bo'lish" }} —
                                        {{ __(":amount so'm/oy", ['amount' => number_format($teacher->subscription_price, 0, '.', ' ')]) }}
                                    </button>
                                </form>
                                @if ($subscription)
                                    <div class="tch-note">Oldingi obuna {{ $subscription->expires_at?->format('d.m.Y') }} da tugagan.</div>
                                @endif
                            @else
                                <div class="tch-note">{{ __("Bu o'qituvchi obuna taklif qilmaydi — materiallarini alohida sotib olishingiz mumkin.") }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="tch-pagination">{{ $teachers->links() }}</div>
        @endif
    </div>

    <style>
        .tch-alert {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .88rem;
            font-weight: 600;
        }

        .tch-alert a {
            margin-left: auto;
            text-decoration: underline;
        }

        .tch-alert-success {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .tch-alert-error {
            background: var(--coral-soft);
            color: var(--coral);
        }

        .tch-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .tch-balance {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .88rem;
        }

        .tch-balance i {
            color: var(--primary);
        }

        .tch-topup {
            padding: 5px 10px;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
            font-size: .78rem;
        }

        .tch-search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--card);
            border: 1.5px solid var(--line);
            border-radius: 12px;
            padding: 8px 12px;
            min-width: 240px;
        }

        .tch-search input {
            border: none;
            background: none;
            outline: none;
            color: var(--text);
            width: 100%;
        }

        .tch-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(260px, 100%), 1fr));
            gap: 16px;
        }

        .tch-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            border: 1.5px solid transparent;
        }

        .tch-card.is-subscribed {
            border-color: var(--mint);
        }

        .tch-head {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tch-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            flex-shrink: 0;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary), #9C8CFF);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Sora', sans-serif;
            font-weight: 700;
        }

        .tch-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tch-name {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
        }

        .tch-counts {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            font-size: .78rem;
            color: var(--muted);
        }

        .tch-counts span {
            background: var(--bg-soft);
            border-radius: 8px;
            padding: 4px 8px;
        }

        .tch-foot {
            margin-top: auto;
        }

        .tch-btn {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 11px 14px;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .86rem;
        }

        .tch-active {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 12px;
            border-radius: 12px;
            background: var(--mint-soft);
            color: var(--mint);
            font-weight: 700;
            font-size: .84rem;
        }

        .tch-note {
            font-size: .78rem;
            color: var(--muted);
            margin-top: 6px;
        }

        .tch-empty {
            color: var(--muted);
        }

        .tch-pagination {
            margin-top: 18px;
        }
    </style>
@endsection
