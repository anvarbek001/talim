@extends($layout)

@section('title', $science->label())

@section('content')
    <div class="page">
        <div class="page-head">
            <div>
                @include('interactive.partials.trail')
                <h1>{{ $science->label() }}</h1>
                <p class="page-sub">{{ __("Sinfni tanlang: ichida shu sinf mavzulari tartib bilan turibdi.") }}</p>
            </div>
        </div>

        @if ($featured)
            <a href="{{ route('interactive.show', $featured) }}" class="im-featured" id="{{ $featured->value }}">
                <span class="im-featured-cells" aria-hidden="true">
                    @foreach (['H' => 1, 'C' => 6, 'O' => 8, 'Fe' => 26] as $symbol => $number)
                        <span><small>{{ $number }}</small>{{ $symbol }}</span>
                    @endforeach
                </span>
                <span class="im-featured-body">
                    <strong>{{ $featured->label() }}</strong>
                    <span>{{ $featured->description() }}</span>
                </span>
                <span class="im-featured-open">{{ __('Jadvalni ochish') }} <i class="bi bi-arrow-right"></i></span>
            </a>
        @endif

        <div class="im-grades">
            @foreach ($grades as $grade => $content)
                <a href="{{ route('interactive.grade', [$science, $grade]) }}" class="card im-grade">
                    <span class="im-grade-number" aria-hidden="true">{{ $grade }}</span>
                    <span class="im-card-body">
                        <strong>{{ __(':grade-sinf', ['grade' => $grade]) }}</strong>
                        <span class="im-grade-count">{{ trans_choice(':count ta mavzu', $content['count']) }}</span>
                        <span>{{ implode(' · ', $content['preview']) }}…</span>
                    </span>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
    </div>

    @include('interactive.partials.card-styles')
    <style>
        .im-featured { display: flex; align-items: center; gap: 18px; margin-bottom: 22px; padding: 20px 22px; border-radius: 18px; color: #fff; text-decoration: none; background: linear-gradient(120deg, #7C3AED, #2563EB); transition: transform .2s; }
        .im-featured:hover { color: #fff; transform: translateY(-3px); }
        .im-featured-cells { display: grid; grid-template-columns: repeat(2, 38px); gap: 5px; flex-shrink: 0; }
        .im-featured-cells > span { position: relative; height: 38px; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 3px; border-radius: 8px; font-weight: 700; background: rgba(255, 255, 255, .2); }
        .im-featured-cells small { position: absolute; top: 2px; left: 5px; font-size: .58rem; font-weight: 500; }
        .im-featured-body { display: flex; flex: 1; flex-direction: column; gap: 4px; min-width: 0; font-size: .92rem; line-height: 1.5; }
        .im-featured-body strong { font-size: 1.25rem; line-height: 1.3; }
        .im-featured-open { flex-shrink: 0; padding: 10px 18px; border-radius: 999px; font-weight: 600; color: #5B21B6; background: #fff; }
        @media (max-width: 640px) { .im-featured { flex-wrap: wrap; } .im-featured-body { flex-basis: 60%; } .im-featured-open { width: 100%; text-align: center; } }
        @media (prefers-reduced-motion: reduce) { .im-featured { transition: none; } .im-featured:hover { transform: none; } }
        .im-grades { display: grid; gap: 14px; }
        .im-grade { display: flex; gap: 18px; align-items: center; margin: 0; padding: 18px 20px; color: var(--text); text-decoration: none; transition: border-color .2s, transform .2s; }
        .im-grade:hover { color: var(--text); border-color: var(--primary); transform: translateY(-2px); }
        .im-grade > .bi { color: var(--primary); }
        .im-grade strong { color: var(--text); font-size: 1.15rem; }
        .im-grade .im-card-body { flex: 1; }
        .im-grade-number { width: 62px; height: 62px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 17px; color: #fff; font-size: 1.7rem; font-weight: 800; background: linear-gradient(120deg, #7C3AED, #2563EB); }
        .im-grade-count { color: var(--primary); font-weight: 600; }
        @media (prefers-reduced-motion: reduce) { .im-grade { transition: none; } .im-grade:hover { transform: none; } }
    </style>
@endsection
