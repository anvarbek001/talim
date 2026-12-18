{{-- Ochiq katalog qidiruvi: fan, o'qituvchi va darslar (qarang: PublicCatalogService::search). --}}
<form method="GET" action="{{ \App\Support\Localized::route('catalog.index') }}" role="search" class="pub-search {{ $searchClass ?? '' }}">
    <i class="bi bi-search" aria-hidden="true"></i>
    <input type="search" name="q" value="{{ $searchTerm ?? '' }}" maxlength="80" required
        placeholder="{{ __("Fan, o'qituvchi yoki dars nomi") }}" aria-label="{{ __("Fan, o'qituvchi yoki dars nomi") }}">
    <button type="submit" class="btn btn-gold px-4">{{ __('Qidirish') }}</button>
</form>

@pushOnce('styles')
    <style>
        .pub-search { display: flex; align-items: center; gap: 10px; max-width: 560px; padding: 6px 6px 6px 18px; border-radius: 14px; background: #fff; color: var(--muted); }
        .pub-search:focus-within { box-shadow: 0 0 0 3px rgba(242, 169, 59, .55); }
        .pub-search input { flex: 1; min-width: 0; border: 0; outline: 0; background: transparent; color: var(--ink); padding: 8px 0; }
    </style>
@endPushOnce
