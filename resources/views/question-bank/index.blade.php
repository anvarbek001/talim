@extends('layouts.teacher')

@section('title', __('Savollar bazasi'))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Savollar bazasi') }}</h1>
                <p class="page-sub">{{ __("Boshqa o'qituvchilar ochiq qilgan mavzu testlari. Ko'rib chiqing va bir bosishda o'z mavzungizga nusxa oling. O'z testingizni ochiq qilish uchun \"Testlarim\"dagi ulashish tugmasini bosing.") }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('question-bank.index') }}" class="mine-filter-bar fade-up">
            <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="{{ __("Test nomi bo'yicha qidirish...") }}" class="mine-filter-input">
            <select name="science_id" class="mine-filter-input" aria-label="{{ __('Fan') }}">
                <option value="">{{ __('Barcha fanlar') }}</option>
                @foreach ($sciences as $science)
                    <option value="{{ $science->id }}" @selected($filters['science_id'] === $science->id)>{{ $science->title }}</option>
                @endforeach
            </select>
            <select name="grade_id" class="mine-filter-input" aria-label="{{ __('Sinf') }}">
                <option value="">{{ __('Barcha sinflar') }}</option>
                @foreach ($grades as $grade)
                    <option value="{{ $grade->id }}" @selected($filters['grade_id'] === $grade->id)>{{ $grade->title }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary"><i class="bi bi-search"></i> {{ __('Qidirish') }}</button>
        </form>

        @if ($tests->isEmpty())
            <div class="mine-empty fade-up">
                <div class="mine-empty-icon"><i class="bi bi-collection"></i></div>
                <div class="mine-empty-title">{{ __('Hozircha ochiq test topilmadi') }}</div>
                <div class="mine-empty-sub">{{ __("Birinchi bo'lib o'z testingizni ulashing — hamkasblaringizga yordam bo'ladi.") }}</div>
                <a href="{{ route('tests.index') }}" class="btn-primary">{{ __('Testlarimga o\'tish') }}</a>
            </div>
        @else
            <div class="bank-grid">
                @foreach ($tests as $test)
                    <a href="{{ route('question-bank.show', $test) }}" class="card bank-card fade-up">
                        <div class="bank-card-title">{{ $test->title }}</div>
                        <div class="bank-card-meta">
                            <span><i class="bi bi-book"></i> {{ $test->science?->title }}</span>
                            <span><i class="bi bi-mortarboard"></i> {{ $test->grade?->title }}</span>
                            <span><i class="bi bi-list-ol"></i> {{ __(':count ta savol', ['count' => $test->questions_count]) }}</span>
                        </div>
                        <div class="bank-card-topic">{{ $test->topic?->title }}</div>
                        <div class="bank-card-author"><i class="bi bi-person"></i> {{ $test->user?->name }}</div>
                    </a>
                @endforeach
            </div>
            <div class="mt-3">{{ $tests->links('partials.pagination') }}</div>
        @endif
    </div>

    <style>
        .bank-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 14px; }
        .bank-card { display: block; padding: 18px; color: var(--text); text-decoration: none; transition: transform .15s ease; }
        .bank-card:hover { transform: translateY(-2px); color: var(--text); }
        .bank-card-title { font-weight: 700; font-size: 1.02rem; margin-bottom: 8px; }
        .bank-card-meta { display: flex; flex-wrap: wrap; gap: 10px; font-size: .8rem; color: var(--muted); margin-bottom: 8px; }
        .bank-card-topic { font-size: .85rem; margin-bottom: 8px; }
        .bank-card-author { font-size: .8rem; color: var(--muted); }
    </style>
@endsection
