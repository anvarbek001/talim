@extends($layout)

@section('title', __('Interaktiv mavzular'))

@section('content')
    <div class="page">
        <div class="page-head">
            <div>
                <h1>{{ __('Interaktiv mavzular') }}</h1>
                <p class="page-sub">{{ __("Fanni tanlang: ichida shu fanning animatsiyali mavzulari bor.") }}</p>
            </div>
        </div>

        <div class="im-grid">
            @foreach ($sciences as $science)
                <a href="{{ route('interactive.science', $science) }}" class="card im-card">
                    <span class="im-card-icon"><i class="bi {{ $science->icon() }}"></i></span>
                    <span class="im-card-body">
                        <strong>{{ $science->label() }}</strong>
                        <span>{{ trans_choice(':count ta mavzu', count($science->topics())) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    @include('interactive.partials.card-styles')
@endsection
