@extends('layouts.student')

@section('title', __('Xatolar ustida ishlash'))

@section('content')
    <div class="page">
        <div class="review-head fade-up">
            <div>
                <h1 class="review-title">{{ __('Xatolar ustida ishlash') }}</h1>
                <p class="review-sub">{{ __("Testlarda xato qilgan savollaringiz oraliq takrorlash usulida qayta beriladi: to'g'ri javob — keyingi takrorlash uzoqroq kunga suriladi, xato — ertaga yana beriladi.") }}</p>
            </div>
            @include('student.partials.daily-goal', ['activity' => $activity, 'compact' => true])
        </div>

        @if ($lastResult)
            <div class="review-result {{ $lastResult['correct'] ? 'is-correct' : 'is-wrong' }} fade-up">
                <i class="bi {{ $lastResult['correct'] ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                <div>
                    @if ($lastResult['correct'])
                        <strong>{{ __("To'g'ri!") }}</strong>
                        @if ($lastResult['mastered'])
                            {{ __("Bu savolni o'zlashtirdingiz — u ro'yxatdan chiqarildi.") }}
                        @elseif ($lastResult['nextDueAt'])
                            {{ __('Keyingi takrorlash: :date', ['date' => \Illuminate\Support\Carbon::parse($lastResult['nextDueAt'])->format('d.m.Y')]) }}
                        @endif
                    @else
                        <strong>{{ __("Noto'g'ri.") }}</strong>
                        {{ __("To'g'ri javob") }}: <b>{{ $lastResult['answer'] }}</b>. {{ __('Bu savol ertaga yana beriladi.') }}
                    @endif
                </div>
            </div>
        @endif

        @if ($item)
            @php($question = $item->questionable)
            <div class="card review-card fade-up">
                <div class="review-meta">
                    <span><i class="bi bi-hourglass-split"></i> {{ __('Navbatda: :count ta', ['count' => $dueCount]) }}</span>
                    <span><i class="bi bi-box-seam"></i> {{ __(':box-quti', ['box' => $item->box]) }}</span>
                    @if ($item->wrong_count > 1)
                        <span class="review-hot"><i class="bi bi-fire"></i> {{ __(':count marta xato qilingan', ['count' => $item->wrong_count]) }}</span>
                    @endif
                </div>
                <div class="review-question">{{ $question->question }}</div>
                @if ($question->imageUrl())
                    <img src="{{ $question->imageUrl() }}" alt="{{ __('Savol rasmi') }}" class="review-image" loading="lazy">
                @endif
                <form method="POST" action="{{ route('student-review.answer', $item) }}">
                    @csrf
                    <div class="review-options">
                        @foreach ($question->options as $option)
                            <label class="review-option">
                                <input type="radio" name="option_id" value="{{ $option->id }}" required>
                                <span>{{ $option->option_text }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('option_id')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="review-btn"><i class="bi bi-check2-circle"></i> {{ __('Tekshirish') }}</button>
                </form>
            </div>
        @else
            <div class="card review-empty fade-up">
                <i class="bi bi-emoji-smile"></i>
                @if ($totalCount === 0)
                    <h2>{{ __("Takrorlash uchun savol yo'q") }}</h2>
                    <p>{{ __("Test yeching — xato qilgan savollaringiz shu yerga avtomatik tushadi.") }}</p>
                @else
                    <h2>{{ __('Bugungi takrorlash tugadi!') }}</h2>
                    <p>
                        {{ __("Ro'yxatda :count ta savol bor.", ['count' => $totalCount]) }}
                        @if ($upcoming)
                            {{ __('Keyingisi: :date', ['date' => $upcoming->due_at->format('d.m.Y')]) }}
                        @endif
                    </p>
                @endif
                <a href="{{ route('student-tests.index') }}" class="review-btn"><i class="bi bi-patch-question"></i> {{ __('Testlarga o\'tish') }}</a>
            </div>
        @endif
    </div>

    @if ($isProtected ?? false)
        @include('layouts.partials.content-guard', ['watermark' => $watermark])
    @endif

    <style>
        .review-head { display: flex; justify-content: space-between; gap: 18px; flex-wrap: wrap; align-items: flex-start; margin-bottom: 18px; }
        .review-title { font-size: 1.6rem; font-weight: 800; margin: 0 0 6px; }
        .review-sub { color: var(--muted); max-width: 620px; margin: 0; }
        .review-card, .review-empty { padding: 24px; }
        .review-meta { display: flex; gap: 14px; flex-wrap: wrap; color: var(--muted); font-size: .85rem; margin-bottom: 14px; }
        .review-hot { color: var(--coral); }
        .review-question { font-size: 1.1rem; font-weight: 600; margin-bottom: 16px; white-space: pre-line; }
        .review-image { max-width: 100%; max-height: 320px; border-radius: 12px; margin-bottom: 16px; }
        .review-options { display: grid; gap: 10px; margin-bottom: 18px; }
        .review-option { display: flex; gap: 10px; align-items: center; padding: 12px 14px; border: 1.5px solid var(--line); border-radius: 12px; cursor: pointer; }
        .review-option:has(input:checked) { border-color: var(--primary); background: var(--primary-soft); }
        .review-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; border: 0; border-radius: 12px; background: var(--primary); color: #fff; font-weight: 700; text-decoration: none; }
        .review-btn:hover { color: #fff; opacity: .92; }
        .review-result { display: flex; gap: 12px; align-items: flex-start; padding: 14px 16px; border-radius: 14px; margin-bottom: 16px; }
        .review-result i { font-size: 1.3rem; }
        .review-result.is-correct { background: var(--mint-soft); color: var(--mint); }
        .review-result.is-wrong { background: var(--coral-soft); color: var(--coral); }
        .review-result div { color: var(--text); }
        .review-empty { text-align: center; }
        .review-empty > i { font-size: 2.4rem; color: var(--mint); }
        .review-empty h2 { font-size: 1.25rem; font-weight: 800; margin: 10px 0 6px; }
        .review-empty p { color: var(--muted); }
    </style>
@endsection
