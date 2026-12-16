{{--
    Ochiq sahifadagi darslar ro'yxati: bepul darslar o'z sahifasiga havola,
    pullik darslar qulf belgisi bilan (ular ham sahifaga olib boradi, lekin
    video faqat sotib olgandan keyin kabinetda ko'rinadi).

    @param string|null $title
    @param \Illuminate\Support\Collection $lessons
    @param list<int> $freeLessonIds
--}}
@if ($title)
    <h2 class="h6 fw-bold mt-1 mb-2">{{ $title }}</h2>
@endif
<ul class="list-unstyled mb-0 pub-lessons">
    @foreach ($lessons as $lesson)
        @php($isFreeLesson = in_array($lesson->id, $freeLessonIds, true))
        <li class="d-flex justify-content-between align-items-center gap-2 py-2 border-top">
            <a href="{{ \App\Support\Localized::route('catalog.lesson', $lesson->publicSlug()) }}" class="text-decoration-none text-reset d-flex align-items-center gap-2">
                <i class="bi {{ $isFreeLesson ? 'bi-play-circle-fill text-success' : 'bi-lock-fill text-secondary' }}"></i>
                <span>
                    {{ $lesson->title }}
                    @if ($lesson->topic)
                        <span class="text-muted small">· {{ $lesson->topic->title }}</span>
                    @endif
                </span>
            </a>
            @if ($isFreeLesson)
                <span class="pub-chip is-free">{{ __('Bepul') }}</span>
            @else
                <span class="pub-chip is-locked">{{ __('Obuna bilan') }}</span>
            @endif
        </li>
    @endforeach
</ul>
