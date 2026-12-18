@php
    // Marshrutdan oldin yuz bergan 404'da til middleware'i ishlamaydi — manzilga qaraladi.
    if (request()->is('ru', 'ru/*')) {
        app()->setLocale('ru');
    }
@endphp
@extends('layouts.public', [
    'seoTitle' => __('Sahifa topilmadi — DarsQil'),
    'seoDescription' => __("Bu manzilda sahifa yo'q. Fan, o'qituvchi yoki darsni qidirib ko'ring."),
    'seoRobots' => 'noindex, follow',
])

@use('App\Support\Localized')

@section('content')
    <section class="pub-hero nf-hero">
        <div class="container text-center">
            <div class="nf-code" aria-hidden="true">4<span>0</span>4</div>
            <h1 class="fw-bold mb-2">{{ __('Bunday sahifa topilmadi') }}</h1>
            <p class="lead mb-4">{{ __("Havola eskirgan yoki manzil noto'g'ri yozilgan bo'lishi mumkin. Kerakli darsni qidirib ko'ring.") }}</p>

            @include('catalog.partials.search-form', ['searchClass' => 'mx-auto'])

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a href="{{ Localized::route('catalog.index') }}" class="btn btn-gold px-4"><i class="bi bi-grid"></i> {{ __('Fanlar') }}</a>
                <a href="{{ Localized::route('welcome') }}" class="btn btn-outline-light px-4"><i class="bi bi-house"></i> {{ __('Bosh sahifa') }}</a>
                <a href="{{ Localized::route('dtm-trial') }}" class="btn btn-outline-light px-4"><i class="bi bi-mortarboard"></i> {{ __('DTM sinov testi') }}</a>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .nf-hero { padding: 72px 0 80px; }
        .nf-code { font-family: 'Sora', sans-serif; font-weight: 800; font-size: clamp(5rem, 18vw, 9rem); line-height: 1; letter-spacing: -.04em; margin-bottom: 12px; }
        .nf-code span { color: var(--gold); }
        .nf-hero + .container, .pub-footer { margin-top: 0 !important; }
    </style>
@endpush
