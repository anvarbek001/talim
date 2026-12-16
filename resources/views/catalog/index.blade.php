@extends('layouts.public', [
    'seoTitle' => __("Fanlar va o'qituvchilar — DarsQil"),
    'seoDescription' => __("DarsQil'dagi barcha fanlar: bepul video darslar, bo'limlar va tajribali o'qituvchilar. Ro'yxatdan o'tmasdan tanishib chiqing."),
])

@use('App\Support\Localized')

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => __('Fanlar'),
        'itemListElement' => $active->values()->map(fn ($science, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $science->title,
            'url' => Localized::route('catalog.science', $science->slug()),
        ])->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="pub-hero">
        <div class="container">
            <h1 class="fw-bold mb-2">{{ __('Fanlar') }}</h1>
            <p class="lead mb-0">{{ __("Fanni tanlang — bo'limlar, bepul darslar va o'qituvchilar bilan tanishing.") }}</p>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <div class="row g-3">
            @forelse ($active as $science)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ Localized::route('catalog.science', $science->slug()) }}" class="pub-card d-block h-100 text-decoration-none text-reset science-tile">
                        <div class="science-tile-icon" style="background:{{ $science->color ?: 'var(--navy)' }};"><i class="bi {{ $science->icon ?: 'bi-book' }}"></i></div>
                        <div class="fw-bold mt-3">{{ $science->title }}</div>
                        <div class="text-muted small">
                            @if ($science->lessons_count)
                                {{ __(':count ta dars', ['count' => $science->lessons_count]) }} ·
                            @endif
                            {{ __(":count ta bo'lim", ['count' => $science->sections_count]) }}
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
        .science-tile { transition: transform .15s, box-shadow .15s; }
        .science-tile:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(20, 27, 51, .08); }
        .science-tile-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.3rem; }
    </style>
@endpush
