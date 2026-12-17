{{--
    Headerdagi foydalanuvchi ismi — faol obunaga qarab rangli bo'ladi
    (Premium — tilla) va yonida obuna yorlig'i chiqadi.
    Qarang: App\Models\User::subscriptionBadge().

    @param string $name       Ko'rsatiladigan ism.
    @param bool   $withBadge  Yonida yorliq chiqsinmi (default: true).
    @param bool   $onlyBadge  Faqat yorliqni chiqarish (ism gap ichida alohida chiqqanda).

    Uslublar: layouts/partials/user-name-styles (layoutga bir marta qo'shiladi).
--}}
@php($subscriptionBadge = auth()->user()->subscriptionBadge())
@unless ($onlyBadge ?? false)
<span class="uname {{ $subscriptionBadge ? 'uname--'.$subscriptionBadge['tier'] : '' }}">{{ $name }}</span>
@endunless
@if ($subscriptionBadge && ($withBadge ?? true))
    <span class="uname-badge uname-badge--{{ $subscriptionBadge['tier'] }}" title="{{ __('Faol obuna') }}">
        <i class="bi {{ $subscriptionBadge['icon'] }}"></i>{{ $subscriptionBadge['label'] }}
    </span>
@endif

