{{--
    O'qituvchi bo'yicha guruh sarlavhasi: ism, materiallar soni va o'quvchining shu o'qituvchiga obunasi holati.
    Parametrlar: $teacher (User|null), $subscription (Purchase|null — faol obuna), $count (int), $unit (string)
--}}
<div class="group-head">
    <div class="group-avatar">
        @if ($teacher?->avatarUrl())
            <img src="{{ $teacher->avatarUrl() }}" alt="{{ $teacher->name }}">
        @else
            {{ $teacher?->initials() ?? '?' }}
        @endif
    </div>
    <div class="group-info">
        <div class="group-title">{{ $teacher?->name ?? "Noma'lum o'qituvchi" }}</div>
        <div class="group-sub">{{ trans_choice(':count ta '.$unit, $count) }}</div>
    </div>
    <div class="group-sub-status">
        @if ($subscription)
            <span class="sub-pill is-active">
                <i class="bi bi-patch-check-fill"></i>
                {{ __('Obunangiz faol — :date gacha', ['date' => $subscription->expires_at?->format('d.m.Y') ?? __('muddatsiz')]) }}
            </span>
        @elseif ($teacher && $teacher->subscription_price > 0)
            <form action="{{ route('student-purchases.store', ['teacher', $teacher->id]) }}" method="POST">
                @csrf
                @include('partials.months-field', ['price' => $teacher->subscription_price])
                <button type="submit" class="sub-pill is-offer">
                    <i class="bi bi-star-fill"></i>
                    {{ __("Obuna bo'lish") }} — {{ __(":amount so'm/oy", ['amount' => number_format($teacher->subscription_price, 0, '.', ' ')]) }}
                </button>
            </form>
        @endif
    </div>
</div>
