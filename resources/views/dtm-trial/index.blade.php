@extends('layouts.public', [
    'seoTitle' => __("Bepul DTM sinov testi onlayn — natija va zaif fanlar tahlili | DarsQil"),
    'seoDescription' => __("DTM formatidagi bepul sinov testini onlayn ishlang: 2 ta asosiy fan va majburiy fanlar, darhol natija va qaysi fanlarni kuchaytirish kerakligi bo'yicha tahlil."),
])

@use('App\Support\Localized')

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => __('DTM sinov testi'),
        'itemListElement' => $tests->values()->map(fn ($test, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => [
                '@type' => 'Quiz',
                'name' => $test->title,
                'educationalLevel' => \App\Models\DtmTest::GRADE_TITLE,
                'isAccessibleForFree' => true,
                'about' => collect([$test->block1Science?->title, $test->block2Science?->title])->filter()->values()->all(),
            ],
        ])->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="pub-hero">
        <div class="container">
            <h1 class="fw-bold mb-2">{{ __('Bepul DTM sinov testi') }}</h1>
            <p class="lead mb-3">{{ __("Haqiqiy imtihon formatida o'zingizni sinang: test tugashi bilan ball va fanlar bo'yicha tahlil — qaysi fanni kuchaytirish kerakligini ko'rasiz.") }}</p>
            <div class="d-flex flex-wrap gap-2">
                <span class="pub-chip is-free"><i class="bi bi-gift"></i> {{ __('Bepul') }}</span>
                <span class="pub-chip"><i class="bi bi-bar-chart"></i> {{ __('Zaif fanlar tahlili') }}</span>
                <span class="pub-chip"><i class="bi bi-arrow-repeat"></i> {{ __('Qayta ishlash mumkin') }}</span>
            </div>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <div class="row g-3 mb-4">
            @foreach ([
                ['bi-1-circle', trans_choice("1-blok: asosiy fan (:count savol)", \App\Models\DtmTest::BLOCK1_QUESTION_COUNT)],
                ['bi-2-circle', trans_choice("2-blok: ikkinchi fan (:count savol)", \App\Models\DtmTest::BLOCK2_QUESTION_COUNT)],
                ['bi-3-circle', trans_choice("Majburiy fanlar: :subjects (har biridan :count savol)", \App\Models\DtmTest::BLOCK3_SUBJECT_QUESTION_COUNT, ['subjects' => implode(', ', $mandatorySubjects), 'count' => \App\Models\DtmTest::BLOCK3_SUBJECT_QUESTION_COUNT])],
            ] as [$icon, $text])
                <div class="col-md-4">
                    <div class="pub-card h-100 d-flex gap-2"><i class="bi {{ $icon }} fs-4 text-warning"></i><span>{{ $text }}</span></div>
                </div>
            @endforeach
        </div>

        <h2 class="h5 fw-bold mb-3">{{ __('Testni tanlang') }}</h2>
        <div class="row g-3">
            @forelse ($tests as $test)
                <div class="col-md-6">
                    <div class="pub-card h-100 d-flex flex-column">
                        <div class="fw-bold mb-1">{{ $test->title }}</div>
                        <div class="small text-muted mb-2">
                            {{ collect([$test->block1Science?->title, $test->block2Science?->title])->filter()->join(' + ') }}
                            · {{ trans_choice(':count ta savol', $test->questions_count) }}
                            @if ($test->duration_minutes)
                                · {{ __(':count daqiqa', ['count' => $test->duration_minutes]) }}
                            @endif
                        </div>
                        @if ($test->description)
                            <p class="small mb-3">{{ $test->description }}</p>
                        @endif
                        <div class="mt-auto">
                            @auth
                                <form method="POST" action="{{ route('student-tests.start', ['dtm', $test->id]) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-gold">{{ __('Testni boshlash') }}</button>
                                </form>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-gold">{{ __("Ro'yxatdan o'tib boshlash") }}</a>
                                <a href="{{ route('login') }}" class="btn btn-link">{{ __('Kirish') }}</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="pub-card text-muted">{{ __("Bepul DTM sinov testlari tez kunda joylanadi.") }}</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
