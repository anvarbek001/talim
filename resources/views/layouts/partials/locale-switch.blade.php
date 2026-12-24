{{-- Kabinet topbaridagi til almashtirgich (qarang: LocaleController). --}}
<form method="POST" action="{{ route('locale.switch') }}" class="locale-switch" aria-label="{{ __('Til') }}">
    @csrf
    @foreach (['uz' => 'UZ', 'ru' => 'RU'] as $code => $label)
        <button type="submit" name="locale" value="{{ $code }}" @class(['is-active' => app()->getLocale() === $code]) @disabled(app()->getLocale() === $code)>{{ $label }}</button>
    @endforeach
</form>
<style>
    .locale-switch { display: inline-flex; border: 1px solid var(--border, #c3cddb); border-radius: 10px; overflow: hidden; height: 38px; }
    .locale-switch button { border: 0; background: transparent; color: inherit; font-weight: 700; font-size: .78rem; padding: 0 10px; cursor: pointer; opacity: .6; }
    .locale-switch button.is-active { background: var(--navy, #141b33); color: #fff; opacity: 1; cursor: default; }
    /* Telefonda joy tejash: faqat almashtiriladigan til ko'rinadi. */
    @media (max-width: 480px) { .locale-switch button.is-active { display: none; } }
</style>
