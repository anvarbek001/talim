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
        <div class="group-sub">{{ $count }} ta {{ $unit }}</div>
    </div>
    <div class="group-sub-status">
        @if ($subscription)
            <span class="sub-pill is-active">
                <i class="bi bi-patch-check-fill"></i>
                Obunangiz faol — {{ $subscription->expires_at?->format('d.m.Y') ?? 'muddatsiz' }} gacha
            </span>
        @elseif ($teacher && $teacher->subscription_price > 0)
            <form action="{{ route('student-purchases.store', ['teacher', $teacher->id]) }}" method="POST">
                @csrf
                <button type="submit" class="sub-pill is-offer">
                    <i class="bi bi-star-fill"></i>
                    Obuna bo'lish — {{ number_format($teacher->subscription_price, 0, '.', ' ') }} so'm/oy
                </button>
            </form>
        @endif
    </div>
</div>
