@extends('layouts.public', [
    'seoTitle' => __("Fanlar va o'qituvchilar — DarsQil"),
    'seoDescription' => __("DarsQil'dagi barcha fanlar: bepul video darslar, bo'limlar va tajribali o'qituvchilar. Ro'yxatdan o'tmasdan tanishib chiqing."),
    // Qidiruv natijalari sahifalari indeksga tushmasin.
    'seoRobots' => $searchTerm !== '' ? 'noindex, follow' : 'index, follow',
])

@use('App\Support\Localized')

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => __('Fanlar'),
        'itemListElement' => $active->values()->map(fn ($science, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $science->title,
            'url' => Localized::route('catalog.science', $science->slug()),
        ])->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="pub-hero">
        <div class="container">
            <h1 class="fw-bold mb-2">{{ __('Fanlar') }}</h1>
            <p class="lead mb-0">{{ __("Fanni tanlang — bo'limlar, bepul darslar va o'qituvchilar bilan tanishing.") }}</p>
            <div class="mt-4">@include('catalog.partials.search-form')</div>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        @if ($results)
            <section class="mb-5">
                <h2 class="h5 fw-bold mb-3">{{ __('":term" bo\'yicha natijalar', ['term' => $searchTerm]) }}</h2>
                @if (collect($results)->every->isEmpty())
                    <div class="pub-card text-muted">{{ __("Hech narsa topilmadi. Boshqa so'z bilan qidiring yoki quyidagi fanlardan birini tanlang.") }}</div>
                @endif
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($results['sciences'] as $science)
                        <a href="{{ Localized::route('catalog.science', $science->slug()) }}" class="pub-chip text-decoration-none"><i class="bi {{ $science->icon ?: 'bi-book' }}"></i> {{ $science->title }}</a>
                    @endforeach
                    @foreach ($results['teachers'] as $teacher)
                        <a href="{{ Localized::route('catalog.teacher', $teacher->publicSlug()) }}" class="pub-chip is-free text-decoration-none"><i class="bi bi-person"></i> {{ $teacher->name }}</a>
                    @endforeach
                </div>
                @if ($results['lessons']->isNotEmpty())
                    <div class="pub-card p-0 overflow-hidden">
                        @foreach ($results['lessons'] as $lesson)
                            <a href="{{ Localized::route('catalog.lesson', $lesson->publicSlug()) }}" class="search-lesson">
                                <i class="bi bi-play-circle"></i>
                                <span class="fw-semibold">{{ $lesson->title }}</span>
                                <span class="text-muted small ms-auto">{{ $lesson->science->title }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <div class="row g-3">
            @forelse ($active as $science)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ Localized::route('catalog.science', $science->slug()) }}" class="pub-card d-block h-100 text-decoration-none text-reset science-tile">
                        <div class="science-tile-icon" style="background:{{ $science->color ?: 'var(--navy)' }};"><i class="bi {{ $science->icon ?: 'bi-book' }}"></i></div>
                        <div class="fw-bold mt-3">{{ $science->title }}</div>
                        <div class="text-muted small">
                            @if ($science->lessons_count)
                                {{ trans_choice(':count ta dars', $science->lessons_count) }} ·
                            @endif
                            {{ trans_choice(":count ta bo'lim", $science->sections_count) }}
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-muted">{{ __("Hozircha fanlar qo'shilmagan.") }}</div>
            @endforelse
        </div>

        @if ($upcoming->isNotEmpty())
            <h2 class="h5 fw-bold mt-5 mb-3">{{ __('Tez kunda') }}</h2>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($upcoming as $science)
                    <span class="pub-chip is-locked"><i class="bi {{ $science->icon ?: 'bi-book' }}"></i> {{ $science->title }}</span>
                @endforeach
            </div>
        @endif

        @if ($teachers->isNotEmpty())
            <h2 class="h5 fw-bold mt-5 mb-3">{{ __("O'qituvchilar") }}</h2>
            <div class="row g-3">
                @foreach ($teachers as $teacher)
                    <div class="col-12 col-md-6 col-lg-4">
                        @include('catalog.partials.teacher-card', ['teacher' => $teacher])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .search-lesson { display: flex; align-items: center; gap: 10px; padding: 12px 18px; color: inherit; text-decoration: none; border-bottom: 1px solid var(--line); }
        .search-lesson:last-child { border-bottom: 0; }
        .search-lesson:hover { background: var(--paper); }
        .science-tile { transition: transform .15s, box-shadow .15s; }
        .science-tile:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(20, 27, 51, .08); }
        .science-tile-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.3rem; }
    </style>
@endpush
