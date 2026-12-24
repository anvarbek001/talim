@extends($layout)

@section('title', $topic->label())

@php
    $asset = fn (string $path): string => asset($path).'?v='.@filemtime(public_path($path));
@endphp

@section('content')
    <link rel="stylesheet" href="{{ $asset('css/pages/interactive-lab.css') }}">

    <div class="page">
        <div class="page-head">
            <div>
                @include('interactive.partials.back-link', ['class' => 'lab-back'])
                <h1>{{ $topic->label() }}</h1>
                <p class="page-sub">{{ $topic->description() }}</p>
            </div>
        </div>

        <div class="lab">
            <div class="lab-main">
                <div class="lab-stage" id="labStage">
                    <canvas id="labCanvas" role="img" aria-label="{{ $topic->label() }}"></canvas>
                    <p class="lab-message" id="labMessage" hidden></p>
                    <div class="lab-tools">
                        <button type="button" id="labZoomIn" aria-label="{{ __('Yaqinlashtirish') }}" hidden><i class="bi bi-plus-lg"></i></button>
                        <button type="button" id="labZoomOut" aria-label="{{ __('Uzoqlashtirish') }}" hidden><i class="bi bi-dash-lg"></i></button>
                        <button type="button" id="labPlay" aria-label="{{ __("To'xtatish yoki davom ettirish") }}"><i class="bi bi-pause-fill"></i></button>
                        <button type="button" id="labFull" aria-label="{{ __('Butun ekran') }}"><i class="bi bi-arrows-fullscreen"></i></button>
                    </div>
                </div>
                <div class="lab-info" id="labInfo" aria-live="polite" hidden></div>
            </div>

            <aside class="card lab-panel">
                <div class="lab-controls" id="labControls"></div>
                <dl class="lab-readouts" id="labReadouts"></dl>
            </aside>
        </div>

        <div class="lab-notes">
            <section class="card">
                <h2>{{ __('Qanday ishlaydi') }}</h2>
                @if ($lab['formula'])
                    <p class="lab-formula">{{ $lab['formula'] }}</p>
                @endif
                <p>{{ $lab['theory'] }}</p>
            </section>
            <section class="card">
                <h2>{{ __("Sinab ko'ring") }}</h2>
                <ol>
                    @foreach ($lab['tasks'] as $task)
                        <li>{{ $task }}</li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="application/json" id="labData">{!! json_encode([
        'controls' => $lab['controls'],
        'readouts' => $lab['readouts'],
        'labels' => $lab['labels'],
        'is3d' => $topic->is3d(),
        'module' => $asset('js/interactive/labs/'.$topic->value.'.js'),
        'three' => asset('vendor/three-0.180.0/three.module.min.js'),
        'realism' => $asset('js/interactive/realism.js'),
        'kit' => $topic->science()->usesModelKit() ? $asset('js/interactive/kit3d.js') : null,
        'failed' => __("Animatsiya ochilmadi. Internetni tekshirib, sahifani yangilang."),
        'noWebgl' => __("Qurilmangiz 3D ko'rinishni qo'llamaydi. Boshqa brauzer yoki qurilmada ochib ko'ring."),
    ], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    <script type="module" src="{{ $asset('js/interactive/lab.js') }}"></script>
@endsection
