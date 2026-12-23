@extends('layouts.public', [
    'seoTitle' => __(":name — o'qituvchi | DarsQil", ['name' => $teacher->name]),
    'seoDescription' => __(":name: :sciences bo'yicha video darslar, bo'limlar va testlar. Bepul darslarni ko'ring va obuna bo'ling.", ['name' => $teacher->name, 'sciences' => $sciences->pluck('title')->join(', ')]),
    'seoType' => 'profile',
])

@use('App\Support\Localized')

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'Person',
                'name' => $teacher->name,
                'jobTitle' => $teacher->teaching_subject ? __(':subject o\'qituvchisi', ['subject' => $teacher->teaching_subject]) : __("O'qituvchi"),
                'description' => $teacher->bio ? \Illuminate\Support\Str::limit($teacher->bio, 300) : null,
                'sameAs' => array_values($teacher->socialLinks()) ?: null,
                'url' => Localized::route('catalog.teacher', $teacher->publicSlug()),
                'image' => $teacher->avatarUrl(),
                'knowsAbout' => $sciences->pluck('title')->values()->all(),
                'worksFor' => ['@type' => 'EducationalOrganization', 'name' => 'DarsQil', 'url' => rtrim(config('seo.url'), '/').'/'],
            ]),
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'DarsQil', 'item' => Localized::route('welcome')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => __('Fanlar'), 'item' => Localized::route('catalog.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $teacher->name, 'item' => Localized::route('catalog.teacher', $teacher->publicSlug())],
                ],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="pub-hero">
        <div class="container">
            <div class="pub-breadcrumb">
                <a href="{{ Localized::route('welcome') }}">DarsQil</a> /
                <a href="{{ Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a> /
                {{ $teacher->name }}
            </div>
            <div class="d-flex align-items-center gap-3">
                @if ($teacher->avatarUrl())
                    <img src="{{ $teacher->avatarUrl() }}" alt="{{ $teacher->name }}" width="76" height="76" class="rounded-circle object-fit-cover border border-2 border-light">
                @else
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-4" style="width:76px;height:76px;background:var(--gold);color:var(--navy);">{{ $teacher->initials() }}</span>
                @endif
                <div>
                    <h1 class="fw-bold mb-1">{{ $teacher->name }}</h1>
                    @php
                        $teacherMeta = collect([
                            $teacher->teaching_subject ? __(':subject o\'qituvchisi', ['subject' => $teacher->teaching_subject]) : null,
                            $teacher->experience_years ? __(':count yillik tajriba', ['count' => $teacher->experience_years]) : null,
                        ])->filter();
                        $socialIcons = ['telegram' => 'bi-telegram', 'instagram' => 'bi-instagram', 'youtube' => 'bi-youtube'];
                    @endphp
                    @if ($teacherMeta->isNotEmpty())
                        <div class="mb-2 opacity-75">{{ $teacherMeta->implode(' · ') }}</div>
                    @endif
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($sciences as $science)
                            <a href="{{ Localized::route('catalog.science', $science->slug()) }}" class="pub-chip text-decoration-none">{{ $science->title }}</a>
                        @endforeach
                    </div>
                    @if ($teacher->socialLinks())
                        <div class="d-flex gap-2 mt-2 teacher-social">
                            @foreach ($teacher->socialLinks() as $network => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener nofollow" class="pub-chip text-decoration-none" title="{{ ucfirst($network) }}" aria-label="{{ ucfirst($network) }}">
                                    <i class="bi {{ $socialIcons[$network] }}"></i> {{ ucfirst($network) }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <div class="row g-3 mb-4">
            <div class="col-4"><div class="pub-card text-center"><div class="fs-4 fw-bold">{{ $lessonsCount }}</div><div class="small text-muted">{{ __('Video dars') }}</div></div></div>
            <div class="col-4"><div class="pub-card text-center"><div class="fs-4 fw-bold">{{ $sections->count() }}</div><div class="small text-muted">{{ __("Bo'lim") }}</div></div></div>
            <div class="col-4"><div class="pub-card text-center"><div class="fs-4 fw-bold">{{ $studentsCount }}</div><div class="small text-muted">{{ __("O'quvchilar") }}</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                @if (filled($teacher->bio))
                    <div class="pub-card mb-3">
                        <h2 class="h5 fw-bold mb-2">{{ __("O'qituvchi haqida") }}</h2>
                        <p class="mb-0" style="white-space:pre-line;">{{ $teacher->bio }}</p>
                    </div>
                @endif

                @if ($freeLessons->isNotEmpty())
                    <div class="pub-card mb-3">
                        @include('catalog.partials.lesson-list', ['title' => __('Bepul darslar'), 'lessons' => $freeLessons, 'freeLessonIds' => $freeLessons->pluck('id')->all()])
                    </div>
                @endif

                <h2 class="h5 fw-bold mb-3">{{ __("Bo'limlar") }}</h2>
                @forelse ($sections as $section)
                    <div class="pub-card mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-bold">{{ $section->title }}</div>
                            <div class="small text-muted">
                                {{ collect([$section->science?->title, $section->grade?->badgeTitle()])->filter()->implode(' · ') }}
                                · {{ trans_choice(':count ta dars', $section->lessons_count) }}
                                · {{ trans_choice(':count ta mavzu', $section->topics_count) }}
                            </div>
                        </div>
                        @if ($section->isFree())
                            <span class="pub-chip is-free">{{ __('Bepul') }}</span>
                        @else
                            <span class="pub-chip">{{ number_format((int) $section->price, 0, '.', ' ') }} {{ __("so'm") }}</span>
                        @endif
                    </div>
                @empty
                    <div class="pub-card text-muted">{{ __("Bo'limlar tez kunda qo'shiladi.") }}</div>
                @endforelse
            </div>

            <aside class="col-lg-4">
                <div class="pub-card">
                    <h2 class="h6 fw-bold">{{ __("O'qituvchi obunasi") }}</h2>
                    @if ((int) $teacher->subscription_price > 0)
                        <div class="fs-4 fw-bold mb-1">{{ number_format((int) $teacher->subscription_price, 0, '.', ' ') }} {{ __("so'm") }} <span class="fs-6 fw-normal text-muted">/ {{ __('oy') }}</span></div>
                    @endif
                    <p class="small text-muted">{{ __("Obuna bilan o'qituvchining barcha bo'limlari, darslari va testlari ochiladi. Bonus sifatida — sun'iy intellekt yordamchisi.") }}</p>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-gold w-100">{{ __("Ro'yxatdan o'tib obuna bo'lish") }}</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-gold w-100">{{ __('Kabinetim') }}</a>
                    @endguest
                </div>
            </aside>
        </div>
    </div>
@endsection
