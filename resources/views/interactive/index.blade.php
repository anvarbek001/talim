@extends($layout)

@section('title', __('Interaktiv mavzular'))

@section('content')
    <div class="page">
        <div class="page-head">
            <div>
                <h1>{{ __('Interaktiv mavzular') }}</h1>
                <p class="page-sub">{{ __("Mavzuni tanlang, bosing va jonli ko'ring: 3D modellar va animatsiyalar bilan.") }}</p>
            </div>
        </div>

        <div class="mine-grid">
            @foreach ($topics as $topic)
                <a href="{{ route('interactive.show', $topic) }}" class="card im-card">
                    <span class="im-card-icon"><i class="bi {{ $topic->icon() }}"></i></span>
                    <span class="im-card-science">{{ $topic->science() }}</span>
                    <strong>{{ $topic->label() }}</strong>
                    <span class="im-card-text">{{ $topic->description() }}</span>
                    <span class="im-card-open">{{ __('Ochish') }} <i class="bi bi-arrow-right"></i></span>
                </a>
            @endforeach
        </div>

        <p class="page-sub im-soon">{{ __("Fizika, matematika, biologiya va geografiya mavzulari ham qo'shiladi.") }}</p>
    </div>

    <style>
        .im-card { display: flex; flex-direction: column; gap: 6px; margin: 0; color: var(--text); text-decoration: none; transition: border-color .2s, transform .2s; }
        .im-card:hover { color: var(--text); border-color: var(--primary); transform: translateY(-3px); }
        .im-card-icon { width: 52px; height: 52px; margin-bottom: 8px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: #fff; background: linear-gradient(120deg, #7C3AED, #2563EB); }
        .im-card-science { font-size: .8rem; font-weight: 600; color: var(--primary); }
        .im-card strong { font-size: 1.1rem; }
        .im-card-text { color: var(--muted); font-size: .88rem; line-height: 1.55; }
        .im-card-open { margin-top: auto; padding-top: 10px; font-weight: 700; font-size: .88rem; color: var(--primary); }
        .im-soon { margin-top: 20px; }
    </style>
@endsection
