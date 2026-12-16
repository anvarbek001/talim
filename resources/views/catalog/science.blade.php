@extends('layouts.public', [
    'seoTitle' => __(':science — bepul video darslar va testlar | DarsQil', ['science' => $science->title]),
    'seoDescription' => __(":science fanidan bo'limlar, bepul video darslar, testlar va tajribali o'qituvchilar. DTM va maktab dasturi bo'yicha tayyorlaning.", ['science' => $science->title]),
])

@use('App\Support\Localized')

@php
    $siteUrl = rtrim(config('seo.url'), '/');
    $courses = $sections->map(fn ($section) => array_filter([
        '@type' => 'Course',
        'name' => $section->title,
        'description' => $section->description ?: __(':science fanidan :grade uchun kurs', ['science' => $science->title, 'grade' => $section->grade?->title]),
        'inLanguage' => 'uz',
        'educationalLevel' => $section->grade?->title,
        'provider' => ['@type' => 'Organization', 'name' => 'DarsQil', 'sameAs' => $siteUrl],
        'instructor' => $section->user ? ['@type' => 'Person', 'name' => $section->user->name] : null,
        'offers' => [
            '@type' => 'Offer',
            'category' => $section->isFree() ? 'Free' : 'Paid',
            'price' => (int) $section->price,
            'priceCurrency' => 'UZS',
        ],
        'hasCourseInstance' => ['@type' => 'CourseInstance', 'courseMode' => 'online', 'courseWorkload' => 'PT1H'],
    ]));
@endphp

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'DarsQil', 'item' => Localized::route('welcome')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => __('Fanlar'), 'item' => Localized::route('catalog.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $science->title, 'item' => Localized::route('catalog.science', $science->slug())],
                ],
            ],
            [
                '@type' => 'ItemList',
                'name' => $science->title,
                'itemListElement' => $courses->values()->map(fn ($course, $index) => ['@type' => 'ListItem', 'position' => $index + 1, 'item' => $course])->all(),
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <section class="pub-hero">
        <div class="container">
            <div class="pub-breadcrumb">
                <a href="{{ Localized::route('welcome') }}">DarsQil</a> /
                <a href="{{ Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a> /
                {{ $science->title }}
            </div>
            <h1 class="fw-bold mb-2">{{ $science->title }}</h1>
            <p class="lead mb-3">{{ __("Bo'limlar, video darslar va testlar. Belgilangan darslarni ro'yxatdan o'tmasdan bepul ko'rishingiz mumkin.") }}</p>
            <div class="d-flex flex-wrap gap-2">
                <span class="pub-chip">{{ __(":count ta bo'lim", ['count' => $sections->count()]) }}</span>
                <span class="pub-chip is-free"><i class="bi bi-play-circle"></i> {{ __(':count ta bepul dars', ['count' => count($freeLessonIds)]) }}</span>
            </div>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <div class="row g-4">
            <div class="col-lg-8">
                @if ($lessonsBySection->has(0))
                    @include('catalog.partials.lesson-list', ['title' => __('Umumiy darslar'), 'lessons' => $lessonsBySection->get(0)])
                @endif

                @forelse ($sections as $section)
                    <article class="pub-card mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h2 class="h5 fw-bold mb-1">{{ $section->title }}</h2>
                                <div class="text-muted small">
                                    {{ $section->grade?->title }}
                                    @if ($section->user)
                                        · {{ $section->user->name }}
                                    @endif
                                    · {{ __(':count ta mavzu', ['count' => $section->topics_count]) }}
                                </div>
                            </div>
                            @if ($section->isFree())
                                <span class="pub-chip is-free">{{ __('Bepul') }}</span>
                            @else
                                <span class="pub-chip">{{ number_format((int) $section->price, 0, '.', ' ') }} {{ __("so'm") }}</span>
                            @endif
                        </div>
                        @if ($section->description)
                            <p class="text-muted small mb-2">{{ $section->description }}</p>
                        @endif
                        @if ($lessonsBySection->has($section->id))
                            @include('catalog.partials.lesson-list', ['title' => null, 'lessons' => $lessonsBySection->get($section->id)])
                        @endif
                    </article>
                @empty
                    <div class="pub-card text-muted">{{ __("Bu fan bo'yicha kontent tez kunda qo'shiladi.") }}</div>
                @endforelse
            </div>

            <aside class="col-lg-4">
                <div class="pub-card mb-3">
                    <h2 class="h6 fw-bold">{{ __("To'liq kursga kirish") }}</h2>
                    <p class="small text-muted mb-3">{{ __("Pullik darslar, testlar va natijalar tahlili ro'yxatdan o'tib, bo'lim yoki o'qituvchi obunasini sotib olgandan keyin ochiladi.") }}</p>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-gold w-100 mb-2">{{ __("Bepul ro'yxatdan o'tish") }}</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-gold w-100 mb-2">{{ __('Kabinetim') }}</a>
                    @endguest
                    <a href="{{ Localized::route('pricing') }}" class="btn btn-outline-secondary w-100">{{ __('Narxlar') }}</a>
                </div>

                @if ($teachers->isNotEmpty())
                    <h2 class="h6 fw-bold mb-2">{{ __("O'qituvchilar") }}</h2>
                    <div class="d-grid gap-2">
                        @foreach ($teachers as $teacher)
                            @include('catalog.partials.teacher-card', ['teacher' => $teacher])
                        @endforeach
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
