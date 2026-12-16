{{-- Kirish/ro'yxatdan o'tish sahifalarida til almashtirish (SetPublicLocale ?lang= orqali sessiyaga yozadi). --}}
<div class="auth-lang text-center mb-4">
    <a href="{{ request()->fullUrlWithQuery(['lang' => 'uz']) }}" @class(['active' => app()->getLocale() === 'uz']) hreflang="uz">O'zbekcha</a>
    <span>·</span>
    <a href="{{ request()->fullUrlWithQuery(['lang' => 'ru']) }}" @class(['active' => app()->getLocale() === 'ru']) hreflang="ru">Русский</a>
</div>
<style>
    .auth-lang { font-size: .85rem; color: rgba(255, 255, 255, .4); }
    .auth-lang a { color: rgba(255, 255, 255, .6); text-decoration: none; font-weight: 600; margin: 0 4px; }
    .auth-lang a.active { color: #f2a93b; }
</style>
