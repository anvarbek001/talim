{{-- Bo'limlar yo'li: Fanlar / Kimyo / 7-sinf. Oxirgi bo'lak sahifa sarlavhasida turadi. --}}
<nav class="im-trail" aria-label="{{ __("Bo'limlar yo'li") }}">
    <a href="{{ route('interactive.index') }}"><i class="bi bi-arrow-left"></i> {{ __('Fanlar') }}</a>
    @isset($grade)
        <span aria-hidden="true">/</span>
        <a href="{{ route('interactive.science', $science) }}">{{ $science->label() }}</a>
    @endisset
</nav>
<style>
    .im-trail { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 6px; font-size: .88rem; font-weight: 600; color: var(--muted); }
    .im-trail a { color: var(--primary); text-decoration: none; }
</style>
