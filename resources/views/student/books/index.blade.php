@extends('layouts.student')

@section('title', __('Kitoblarim'))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <h1>{{ __('Kitoblarim') }}</h1>
            <p class="page-sub">{{ __("O'qituvchilar tomonidan joylangan kitob va qo'llanmalarni shu yerdan o'qing.") }}</p>
        </div>

        @if (session('success'))
            <div class="alert-success fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error fade-up"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('student-books.index') }}" class="book-filter-bar fade-up" style="animation-delay:.03s;">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __("Kitob nomi, tavsifi yoki o'qituvchi bo'yicha qidirish...") }}" class="book-filter-input">
            <select name="teacher" class="book-filter-select" onchange="this.form.submit()">
                <option value="">{{ __("Barcha o'qituvchilar") }}</option>
                @foreach ($teachers as $teacherOption)
                    <option value="{{ $teacherOption->id }}" @selected((string) request('teacher') === (string) $teacherOption->id)>{{ $teacherOption->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary book-filter-btn"><i class="bi bi-search"></i> {{ __('Qidirish') }}</button>
            @if (request('q') || request('teacher'))
                <a href="{{ route('student-books.index') }}" class="book-filter-reset">{{ __('Tozalash') }}</a>
            @endif
        </form>
        <div class="card fade-up" style="animation-delay:.06s;">
            <div class="card-head">
                <div class="card-title">{{ __('Mavjud kitoblar') }} <span class="catalog-total">{{ $catalog->total() }}</span></div>
            </div>
            @if ($catalog->isEmpty())
                <div class="empty-hint">
                    <i class="bi bi-info-circle"></i>
                    @if (request('q') || request('teacher'))
                        {{ __("Qidiruv bo'yicha kitob topilmadi.") }}
                    @else
                        {{ __('Hozircha hech qanday kitob joylanmagan.') }}
                    @endif
                </div>
            @else
                @foreach ($catalog->getCollection()->groupBy(fn ($item) => $item['teacher']->id) as $groupItems)
                    @php($firstItem = $groupItems->first())
                    <section class="catalog-group">
                        @include('student.partials.teacher-group-head', [
                            'teacher' => $firstItem['teacher'],
                            'subscription' => $firstItem['subscription'],
                            'count' => $groupItems->count(),
                            'unit' => 'kitob',
                        ])
                        <div class="book-grid">
                            @foreach ($groupItems as $item)
                                <div class="book-card">
                                    <div class="book-card-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                                    <div class="book-card-title">{{ $item['title'] }}</div>
                                    <div class="book-card-meta">
                                        <span><i class="bi bi-person"></i> {{ $item['author'] }}</span>
                                        <span><i class="bi bi-files"></i> {{ trans_choice(':v1 fayl', $item['files_count'], ['v1' => $item['files_count']]) }}</span>
                                    </div>
                                    @if ($item['description'])
                                        <div class="book-card-desc">{{ \Illuminate\Support\Str::limit($item['description'], 90) }}</div>
                                    @endif
                                    <div class="card-foot">
                                    @if ($item['via_subscription'])
                                        <div class="access-pill is-subscription">
                                            <i class="bi bi-patch-check-fill"></i> {{ __(':v1 obunasi orqali ochiq', ['v1' => $item['author']]) }}
                                        </div>
                                    @elseif ($item['price'] > 0 && $item['purchased'])
                                        <div class="access-pill is-bought"><i class="bi bi-bag-check-fill"></i> {{ __('Sotib olingan') }}</div>
                                    @else
                                        @if ($item['price'] > 0)
                                            <div class="access-pill is-price"><i class="bi bi-tag-fill"></i> {{ __(":amount so'm", ['amount' => number_format($item['price'], 0, '.', ' ')]) }}</div>
                                        @else
                                            <div class="access-pill is-free"><i class="bi bi-gift-fill"></i> {{ __('Bepul') }}</div>
                                        @endif
                                    @endif
                                    @if ($item['price'] > 0 && ! $item['purchased'])
                                        <div class="buy-btn-row">
                                            <form action="{{ route('student-purchases.store', ['book', $item['id']]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-outline book-card-btn">
                                                    <i class="bi bi-wallet2"></i> {{ __('Sotib olish') }}
                                                </button>
                                            </form>
                                            <form action="{{ route('click.pay', ['book', $item['id']]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-primary book-card-btn">
                                                    <i class="bi bi-bag-check"></i> Click
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <a href="{{ route('books.view', $item['id']) }}" class="btn-primary book-card-btn">
                                            <i class="bi bi-eye"></i> {{ __('Ochish') }}
                                        </a>
                                    @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
                {{ $catalog->links() }}
            @endif
        </div>
    </div>

    <style>
        .page-head {
            margin-bottom: 22px;
        }

        .page-head h1 {
            font-size: 1.5rem;
            margin: 4px 0 6px;
        }

        .page-sub {
            color: var(--muted);
            font-size: .88rem;
            margin: 0;
            max-width: 620px;
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--mint-soft);
            color: var(--mint);
            border-radius: 12px;
            padding: 13px 16px;
            font-weight: 600;
            font-size: .88rem;
            margin-bottom: 20px;
        }

        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--coral-soft);
            color: var(--coral);
            border-radius: 12px;
            padding: 13px 16px;
            font-weight: 600;
            font-size: .88rem;
            margin-bottom: 20px;
        }

        .empty-hint {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 13px;
            border-radius: 10px;
            background: var(--amber-soft);
            color: #8A6100;
            font-size: .84rem;
            border: 1px dashed #E0B24C;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(260px, 100%), 1fr));
            gap: 16px;
        }

        .book-card {
            background: var(--bg-soft);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .book-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--coral-soft);
            color: var(--coral);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .book-card-title {
            font-weight: 700;
            font-size: .96rem;
            line-height: 1.35;
        }

        .book-card-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: .78rem;
            color: var(--muted);
        }

        .book-card-meta i {
            width: 16px;
            text-align: center;
        }

        .book-card-desc {
            font-size: .8rem;
            color: var(--muted);
            line-height: 1.4;
        }

        .book-card-price {
            font-weight: 700;
            font-size: .84rem;
            color: var(--primary);
        }

        .book-card-price.is-free {
            color: var(--mint);
        }

        .book-card-btn {
            width: 100%;
            justify-content: center;
            margin-top: 4px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
        }

        .btn-primary:hover {
            background: #5A4BD6;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: transparent;
            color: var(--muted);
            font-weight: 700;
            font-size: .88rem;
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .buy-btn-row {
            display: flex;
            gap: 8px;
        }

        .buy-btn-row form {
            flex: 1;
        }

        @media (max-width:767px) {
            .page-head h1 {
                font-size: 1.25rem;
            }

            .book-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .book-card {
                padding: 16px;
            }

            .card {
                padding: 16px;
            }
        }

        .book-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .book-filter-input {
            flex: 1 1 260px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .86rem;
            background: var(--card);
            color: var(--text);
        }

        .book-filter-select {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: .86rem;
            background: var(--card);
            color: var(--text);
        }

        .book-filter-btn {
            flex-shrink: 0;
        }

        .book-filter-reset {
            display: inline-flex;
            align-items: center;
            font-size: .84rem;
            font-weight: 600;
            color: var(--muted);
        }

        .book-filter-reset:hover {
            color: var(--coral);
        }
    </style>
@endsection
