@extends('layouts.public', [
    'seoTitle' => __("Narxlar va tariflar — DarsQil"),
    'seoDescription' => __("DarsQil'da nima bepul va nima pullik: bepul video darslar, o'qituvchi obunasi, bo'limlar narxi, o'qituvchilar uchun Premium paket va tariflar."),
])

@use('App\Support\Localized')

@php
    $money = fn (int $amount): string => number_format($amount, 0, '.', ' ').' '.__("so'm");
    $range = fn (array $range): ?string => $range['min'] > 0
        ? ($range['min'] === $range['max'] ? $money($range['min']) : __(':min — :max', ['min' => $money($range['min']), 'max' => $money($range['max'])]))
        : null;
    $offers = collect([
        $premium ? ['@type' => 'Offer', 'name' => $premium->name, 'price' => (int) $premium->price, 'priceCurrency' => 'UZS'] : null,
        $gamePlan ? ['@type' => 'Offer', 'name' => $gamePlan->name, 'price' => (int) $gamePlan->price, 'priceCurrency' => 'UZS'] : null,
    ])->merge($groupPlans->map(fn ($plan) => ['@type' => 'Offer', 'name' => $plan->name, 'price' => (int) $plan->price, 'priceCurrency' => 'UZS']))->filter()->values();
@endphp

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => __("DarsQil o'qituvchi tariflari"),
        'brand' => ['@type' => 'Brand', 'name' => 'DarsQil'],
        'offers' => $offers->all(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <section class="pub-hero">
        <div class="container">
            <h1 class="fw-bold mb-2">{{ __('Narxlar') }}</h1>
            <p class="lead mb-0">{{ __("Ro'yxatdan o'tish bepul. Barcha to'lovlar oylik, balans yoki Click orqali.") }}</p>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <h2 class="h4 fw-bold mb-3">{{ __("O'quvchilar uchun") }}</h2>
        <div class="row g-3 mb-5">
            <div class="col-md-6">
                <div class="pub-card h-100">
                    <span class="pub-chip is-free mb-2">{{ __('Bepul') }}</span>
                    <ul class="pricing-list">
                        <li>{{ __("Ro'yxatdan o'tish va shaxsiy kabinet") }}</li>
                        <li>{{ trans_choice("Har bir fandan dastlabki :count ta video dars", \App\Models\Lesson::FREE_PREVIEW_COUNT) }}</li>
                        <li>{{ __("Narxi 0 bo'lgan bo'limlar va ularning testlari") }}</li>
                        <li><a href="{{ Localized::route('dtm-trial') }}">{{ __('DTM sinov testi') }}</a> {{ __("va zaif fanlar tahlili") }}</li>
                        <li>{{ __('Reyting va yutuqlar') }}</li>
                        <li>{{ __("Sun'iy intellektni 1 marta bepul sinab ko'rish") }}</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="pub-card h-100">
                    <span class="pub-chip mb-2">{{ __('Pullik') }}</span>
                    <ul class="pricing-list">
                        <li>
                            <strong>{{ __("O'qituvchi obunasi") }}</strong>@if ($range($subscriptionRange)) — {{ $range($subscriptionRange) }} / {{ __('oy') }}@endif.
                            {{ __("O'qituvchining barcha bo'limlari, darslari va testlari ochiladi.") }}
                        </li>
                        <li>
                            <strong>{{ __("Alohida bo'lim") }}</strong>@if ($range($sectionRange)) — {{ $range($sectionRange) }} / {{ __('oy') }}@endif.
                        </li>
                        <li>{{ __("Bonus: obuna davomida sun'iy intellekt yordamchisi (test rejimida — har vazifadan kuniga :count ta).", ['count' => $aiDailyLimit]) }}</li>
                        <li>{{ __("Bonus: Claude'ni (claude.ai) hisobingizga ulash — natijalar va xatolar tahlili suhbat orqali") }}</li>
                    </ul>
                    <p class="small text-muted mb-0">{{ __("Narxni har bir o'qituvchi o'zi belgilaydi — aniq narx o'qituvchi sahifasida ko'rsatilgan.") }}</p>
                </div>
            </div>
        </div>

        <h2 class="h4 fw-bold mb-3">{{ __("O'qituvchilar uchun") }}</h2>
        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="pub-card h-100">
                    <span class="pub-chip is-free mb-2">{{ __('Bepul') }}</span>
                    <ul class="pricing-list">
                        <li>{{ __("Bo'lim, mavzu, video dars va testlar joylash") }}</li>
                        <li>{{ __("O'z narxingizni belgilab sotish") }}</li>
                        <li>{{ $groupLimitsEnabled ? trans_choice(':count ta guruh (jonli darslar)', $freeGroupSlots) : __('Cheklanmagan guruh va jonli darslar') }}</li>
                        @if ($freeLiveMinutes > 0)
                            <li>{{ __('Oyiga :minutes ishtirokchi-daqiqa jonli dars', ['minutes' => number_format($freeLiveMinutes, 0, '.', ' ')]) }}</li>
                        @endif
                        <li>{{ __("O'quvchilar natijalari") }}</li>
                        <li>{{ __("Sun'iy intellektni 1 marta bepul sinab ko'rish") }}</li>
                    </ul>
                </div>
            </div>
            @if ($premium)
                <div class="col-md-6 col-lg-4">
                    <div class="pub-card h-100 border-warning border-2">
                        <span class="pub-chip mb-2"><i class="bi bi-star-fill"></i> {{ $premium->name }}</span>
                        @php
                            $premiumSeparateTotal = (int) ($gamePlan?->price ?? 0)
                                + (int) ($groupPlans->sortBy('max_groups')->firstWhere('max_groups', '>=', $premium->max_groups)?->price ?? 0);
                        @endphp
                        @if ($premiumSeparateTotal > (int) $premium->price)
                            <div class="text-muted small"><s>{{ $money($premiumSeparateTotal) }}</s> · {{ __('chegirma :amount', ['amount' => $money($premiumSeparateTotal - (int) $premium->price)]) }}</div>
                        @endif
                        <div class="fs-3 fw-bold">{{ $money((int) $premium->price) }} <span class="fs-6 fw-normal text-muted">/ {{ __('oy') }}</span></div>
                        <ul class="pricing-list">
                            <li>{{ $groupLimitsEnabled ? trans_choice(':count tagacha guruh', $premium->max_groups) : __('Cheklanmagan guruh va jonli darslar') }}</li>
                            <li>{{ __("Barcha pullik o'yinlar") }}</li>
                            <li>{{ __("Bonus: sun'iy intellekt yordamchisi (test generatsiyasi va boshqalar)") }}</li>
                            <li>{{ __("Bonus: Claude'ni (claude.ai) ulash — suhbat orqali bo'lim, mavzu va test tuzish") }}</li>
                        </ul>
                    </div>
                </div>
            @endif
            <div class="col-md-12 col-lg-4">
                <div class="pub-card h-100">
                    <span class="pub-chip mb-2">{{ __('Alohida tariflar') }}</span>
                    <ul class="pricing-list">
                        @if ($gamePlan)
                            <li>{{ $gamePlan->name }} — {{ $money((int) $gamePlan->price) }} / {{ __('oy') }}</li>
                        @endif
                        @foreach ($groupPlans as $plan)
                            <li>{{ $plan->name }} ({{ trans_choice(':count ta guruh', $plan->max_groups) }}) — {{ $money((int) $plan->price) }} / {{ __('oy') }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="pub-card mt-4 small text-muted">
            {{ __("Ishlatilmagan balans qaytarilmaydi; texnik nosozlik bo'lsa mablag' balansga qaytariladi. Batafsil:") }}
            <a href="{{ route('legal.offer') }}">{{ __('Ommaviy oferta') }}</a>.
        </div>

        <div class="text-center mt-4">
            @guest
                <a href="{{ route('register') }}" class="btn btn-gold btn-lg px-4">{{ __("Bepul ro'yxatdan o'tish") }}</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-gold btn-lg px-4">{{ __('Kabinetim') }}</a>
            @endguest
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .pricing-list { padding-left: 1.1rem; margin: 10px 0; }
        .pricing-list li { margin-bottom: 6px; }
    </style>
@endpush
