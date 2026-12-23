@extends($layout)

@section('title', $topic->label())

@php
    $asset = fn (string $path): string => asset($path).'?v='.@filemtime(public_path($path));
@endphp

@section('content')
    <link rel="stylesheet" href="{{ $asset('css/pages/periodic-table.css') }}">

    <div class="page pt-page">
        <div class="page-head">
            <div>
                <a href="{{ route('interactive.science', $topic->science()) }}" class="pt-back"><i class="bi bi-arrow-left"></i> {{ $topic->science()->label() }}</a>
                <h1>{{ $topic->label() }}</h1>
                <p class="page-sub">{{ __('Elementni bosing: atomi, xossalari va reaksiyalari ochiladi.') }}</p>
            </div>
            <input type="search" id="ptSearch" class="mine-filter-input pt-search" autocomplete="off"
                placeholder="{{ __('Nomi, belgisi yoki raqami') }}" aria-label="{{ __('Element qidirish') }}">
        </div>

        <div class="pt-legend" role="group" aria-label="{{ __('Turkum bo\'yicha ajratish') }}">
            @foreach ($categories as $key => $category)
                <button type="button" data-category="{{ $key }}" aria-pressed="false" style="--c: {{ $category['color'] }}"><i></i>{{ $category['label'] }}</button>
            @endforeach
            <button type="button" data-category="reactions" aria-pressed="false" class="pt-legend-reactions"><i></i>{{ __('Reaksiyalari bor') }}</button>
        </div>

        <div class="pt-scroll">
            <div class="pt-grid" id="ptGrid">
                @foreach ($elements as $element)
                    <button type="button" @class(['pt-cell', 'has-reactions' => $element['reactions'] !== []])
                        data-z="{{ $element['z'] }}" data-category="{{ $element['category'] }}"
                        style="--c: {{ $categories[$element['category']]['color'] }}; grid-area: {{ $element['row'] }} / {{ $element['column'] }}"
                        aria-label="{{ $element['z'] }}, {{ $element['name'] }}, {{ $element['symbol'] }}">
                        <small>{{ $element['z'] }}</small>
                        <b>{{ $element['symbol'] }}</b>
                        <span>{{ $element['name'] }}</span>
                    </button>
                @endforeach
                <div class="pt-range" style="grid-area: 6 / 3">57–71</div>
                <div class="pt-range" style="grid-area: 7 / 3">89–103</div>
            </div>
        </div>
        <p class="pt-empty" id="ptEmpty" hidden>{{ __('Bunday element topilmadi.') }}</p>
    </div>

    <dialog class="pt-dialog" id="ptDialog" aria-labelledby="ptName">
        <header class="pt-dialog-head">
            <div class="pt-badge"><small id="ptNumber"></small><b id="ptSymbol"></b></div>
            <div class="pt-title">
                <h2 id="ptName"></h2>
                <span id="ptCategory"></span>
            </div>
            <button type="button" class="pt-icon" id="ptPrev" aria-label="{{ __('Oldingi element') }}"><i class="bi bi-chevron-left"></i></button>
            <button type="button" class="pt-icon" id="ptNext" aria-label="{{ __('Keyingi element') }}"><i class="bi bi-chevron-right"></i></button>
            <button type="button" class="pt-icon" id="ptClose" aria-label="{{ __('Yopish') }}"><i class="bi bi-x-lg"></i></button>
        </header>

        <div class="pt-body">
            <section class="pt-atom">
                <div class="pt-stage" id="ptAtom"></div>
                <div class="pt-atom-foot">
                    <span id="ptShells"></span>
                    <div class="pt-switch" role="group" aria-label="{{ __("Ko'rinish") }}">
                        <button type="button" data-mode="3d">3D</button>
                        <button type="button" data-mode="2d">2D</button>
                    </div>
                </div>
                <p class="pt-note">{{ __("Model sxematik: haqiqiy atomda elektronlar aniq aylana bo'ylab emas, bulut ko'rinishida harakatlanadi.") }}</p>
            </section>

            <section class="pt-info">
                <dl class="pt-props" id="ptProps"></dl>
                <h3>{{ __("Qo'llanilishi") }}</h3>
                <p id="ptUses"></p>

                <div id="ptReactions">
                    <h3>{{ __('Reaksiyalari') }}</h3>
                    <div class="pt-equations" id="ptEquations"></div>
                    <canvas class="pt-reaction" id="ptReaction" role="img" aria-label="{{ __('Reaksiya animatsiyasi') }}"></canvas>
                    <div class="pt-reaction-foot">
                        <p id="ptReactionNote"></p>
                        <button type="button" class="btn-ghost" id="ptReplay"><i class="bi bi-arrow-clockwise"></i> {{ __('Qayta') }}</button>
                    </div>
                </div>
            </section>
        </div>
    </dialog>
@endsection

@section('scripts')
    <script type="application/json" id="ptData">{!! json_encode([
        'elements' => $elements,
        'categories' => $categories,
        'urls' => [
            'atom' => $asset('js/interactive/atom-viewer.js'),
            'reaction' => $asset('js/interactive/reaction-player.js'),
            'three' => asset('vendor/three-0.180.0/three.module.min.js'),
        ],
        'labels' => [
            'mass' => __('Atom massasi'),
            'position' => __('Davr / guruh'),
            'phase' => __('Holati (25 °C)'),
            'melting' => __('Suyuqlanish'),
            'boiling' => __('Qaynash'),
            'sublimation' => __('Sublimatsiya'),
            'electronegativity' => __('Elektrmanfiylik'),
            'oxidation' => __('Oksidlanish darajasi'),
            'particles' => __('Proton / elektron'),
            'shells' => __('Qobiqlar'),
            'unknown' => __("Ma'lumot yo'q"),
            'phases' => [
                'solid' => __('Qattiq'),
                'liquid' => __('Suyuq'),
                'gas' => __('Gaz'),
                'unknown' => __("Ma'lumot yo'q"),
            ],
        ],
    ], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    <script type="module" src="{{ $asset('js/pages/periodic-table.js') }}"></script>
@endsection
