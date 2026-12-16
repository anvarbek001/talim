{{-- O'qituvchi kartochkasi (ochiq sahifalar). @param \App\Models\User $teacher (lessons_count, sections_count bilan) --}}
<a href="{{ \App\Support\Localized::route('catalog.teacher', $teacher->publicSlug()) }}" class="pub-card d-flex align-items-center gap-3 text-decoration-none text-reset h-100">
    @if ($teacher->avatarUrl())
        <img src="{{ $teacher->avatarUrl() }}" alt="{{ $teacher->name }}" width="52" height="52" class="rounded-circle object-fit-cover" loading="lazy">
    @else
        <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width:52px;height:52px;background:var(--gold-soft);color:var(--navy);">{{ $teacher->initials() }}</span>
    @endif
    <span>
        <span class="d-block fw-bold">{{ $teacher->name }}</span>
        <span class="d-block text-muted small">
            {{ __(':count ta dars', ['count' => (int) $teacher->lessons_count]) }} · {{ __(":count ta bo'lim", ['count' => (int) $teacher->sections_count]) }}
        </span>
    </span>
</a>
