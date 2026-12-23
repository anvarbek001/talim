@extends('layouts.public', [
    'seoTitle' => __(':lesson — :science video dars | DarsQil', ['lesson' => $lesson->title, 'science' => $lesson->science->title]),
    'seoDescription' => \Illuminate\Support\Str::limit($lesson->description ?: __(':science fanidan video dars: :lesson. DarsQil — onlayn ta\'lim platformasi.', ['science' => $lesson->science->title, 'lesson' => $lesson->title]), 160),
    'seoType' => 'article',
])

@use('App\Support\Localized')

@php
    $lessonUrl = Localized::route('catalog.lesson', $lesson->publicSlug());
    $videoVersion = $video ? substr(md5((string) $video->youtube_id), 0, 8) : null;
    $thumbnailUrl = $video ? route('lesson-files.thumbnail', ['lessonFile' => $video, 'v' => $videoVersion]) : null;
    $schema = array_filter([
        '@type' => $isFree && $video ? 'VideoObject' : 'LearningResource',
        'name' => $lesson->title,
        'description' => $lesson->description ?: $lesson->title,
        'url' => $lessonUrl,
        'inLanguage' => 'uz',
        'thumbnailUrl' => $thumbnailUrl,
        'uploadDate' => $isFree && $video ? $lesson->created_at?->toIso8601String() : null,
        'educationalLevel' => $lesson->grade?->title,
        'about' => $lesson->science->title,
        'isAccessibleForFree' => $isFree,
        'author' => $lesson->user ? ['@type' => 'Person', 'name' => $lesson->user->name] : null,
        'provider' => ['@type' => 'Organization', 'name' => 'DarsQil'],
    ], fn ($value) => $value !== null);
@endphp

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@graph' => [
            $schema,
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => __('Fanlar'), 'item' => Localized::route('catalog.index')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $lesson->science->title, 'item' => Localized::route('catalog.science', $lesson->science->slug())],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $lesson->title, 'item' => $lessonUrl],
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
                <a href="{{ Localized::route('catalog.index') }}">{{ __('Fanlar') }}</a> /
                <a href="{{ Localized::route('catalog.science', $lesson->science->slug()) }}">{{ $lesson->science->title }}</a>
                @if ($lesson->section)
                    / {{ $lesson->section->title }}
                @endif
            </div>
            <h1 class="fw-bold mb-2">{{ $lesson->title }}</h1>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                @if ($isFree)
                    <span class="pub-chip is-free"><i class="bi bi-unlock"></i> {{ __('Bepul dars') }}</span>
                @else
                    <span class="pub-chip is-locked"><i class="bi bi-lock"></i> {{ __('Obuna bilan') }}</span>
                @endif
                @if ($lesson->grade?->badgeTitle())
                    <span class="pub-chip">{{ $lesson->grade->badgeTitle() }}</span>
                @endif
                @if ($lesson->user)
                    <a href="{{ Localized::route('catalog.teacher', $lesson->user->publicSlug()) }}" class="pub-chip text-decoration-none"><i class="bi bi-person"></i> {{ $lesson->user->name }}</a>
                @endif
            </div>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="pub-video mb-3">
                    @if ($isFree && $video)
                        <button type="button" class="pub-video-facade" data-embed-url="{{ route('lesson-files.embed', $video) }}" aria-label="{{ __("Videoni ko'rish") }}">
                            <img src="{{ $thumbnailUrl }}" alt="{{ $lesson->title }}" width="480" height="360" fetchpriority="high">
                            <span class="pub-video-play"><i class="bi bi-play-fill"></i></span>
                        </button>
                    @else
                        <div class="pub-video-locked">
                            @if ($thumbnailUrl)
                                <img src="{{ $thumbnailUrl }}" alt="{{ $lesson->title }}" width="480" height="360" loading="lazy">
                            @endif
                            <div class="pub-video-lock-overlay text-center p-3">
                                <i class="bi {{ $video ? 'bi-lock-fill' : 'bi-camera-video-off' }} fs-1"></i>
                                @if ($isFree)
                                    <p class="mb-0 mt-2">{{ __('Video tez orada joylanadi.') }}</p>
                                @else
                                    <p class="mb-3 mt-2">{{ __("Bu dars ro'yxatdan o'tib, bo'lim yoki o'qituvchi obunasini sotib olgandan keyin ochiladi.") }}</p>
                                    @guest
                                        <a href="{{ route('register') }}" class="btn btn-gold">{{ __("Ro'yxatdan o'tish") }}</a>
                                    @else
                                        <a href="{{ auth()->user()->hasRole('student') ? route('student-lessons.show', $lesson) : route('dashboard') }}" class="btn btn-gold">{{ __('Kabinetda ochish') }}</a>
                                    @endguest
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                @if ($lesson->description)
                    <div class="pub-card">
                        <h2 class="h6 fw-bold">{{ __('Dars haqida') }}</h2>
                        <p class="mb-0" style="white-space: pre-line;">{{ $lesson->description }}</p>
                    </div>
                @endif
            </div>

            <aside class="col-lg-4">
                <div class="pub-card">
                    @include('catalog.partials.lesson-list', [
                        'title' => $lesson->section?->title ?? __('Shu fandagi darslar'),
                        'lessons' => $sectionLessons,
                        'freeLessonIds' => $freeLessonIds,
                    ])
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .pub-video { position: relative; aspect-ratio: 16 / 9; border-radius: 16px; overflow: hidden; background: #0d1226; }
        .pub-video img, .pub-video iframe { width: 100%; height: 100%; object-fit: cover; border: 0; display: block; }
        .pub-video-facade { all: unset; cursor: pointer; display: block; width: 100%; height: 100%; position: relative; }
        .pub-video-play { position: absolute; inset: 0; margin: auto; width: 72px; height: 72px; border-radius: 50%; background: var(--gold); color: var(--navy); display: flex; align-items: center; justify-content: center; font-size: 2.4rem; box-shadow: 0 8px 26px rgba(0, 0, 0, .35); }
        .pub-video-locked { position: relative; width: 100%; height: 100%; }
        .pub-video-locked img { filter: blur(6px) brightness(.55); }
        .pub-video-lock-overlay { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #fff; }
    </style>
@endpush

@push('scripts')
    <script>
        // Pleer faqat bosilganda yuklanadi (sahifa tez ochilishi uchun).
        document.querySelectorAll('.pub-video-facade').forEach((facade) => {
            facade.addEventListener('click', async () => {
                facade.disabled = true;
                try {
                    const response = await fetch(facade.dataset.embedUrl, { headers: { Accept: 'application/json' } });
                    if (!response.ok) throw new Error(response.status);
                    const { embedUrl } = await response.json();
                    const iframe = document.createElement('iframe');
                    iframe.src = embedUrl + '&autoplay=1';
                    iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
                    iframe.allowFullscreen = true;
                    iframe.title = @json($lesson->title);
                    facade.replaceWith(iframe);
                } catch (error) {
                    facade.disabled = false;
                }
            });
        });
    </script>
@endpush
