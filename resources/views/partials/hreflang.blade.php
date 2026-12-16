{{-- Sahifaning o'zbekcha va ruscha nusxalari (qarang: App\Support\Localized::alternates). --}}
@if (! empty($alternates))
    <link rel="alternate" hreflang="uz" href="{{ $alternates['uz'] }}">
    <link rel="alternate" hreflang="ru" href="{{ $alternates['ru'] }}">
    <link rel="alternate" hreflang="x-default" href="{{ $alternates['uz'] }}">
@endif
