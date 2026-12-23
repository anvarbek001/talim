@extends('layouts.teacher')

@section('title', $test->title.' — '.__('Savollar bazasi'))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ $test->title }}</h1>
                <p class="page-sub">
                    {{ $test->science?->title }} · {{ $test->grade?->title }} · {{ __(':count ta savol', ['count' => $test->questions->count()]) }} ·
                    {{ __('Muallif') }}: {{ $test->user?->name }}
                </p>
            </div>
            <a href="{{ route('question-bank.index') }}" class="btn-ghost"><i class="bi bi-arrow-left"></i> {{ __('Bazaga qaytish') }}</a>
        </div>

        @if ((int) $test->user_id !== (int) auth()->id())
            <form method="POST" action="{{ route('question-bank.copy', $test) }}" class="card bank-copy fade-up">
                @csrf
                <div class="card-head">
                    <div class="card-title"><i class="bi bi-copy"></i> {{ __("O'zimga nusxa olish") }}</div>
                </div>
                @if ($topics->isEmpty())
                    <p class="page-sub">{{ __('Nusxa olish uchun avval') }} <a href="{{ route('topics.index') }}">{{ __("bo'lim va mavzu yarating") }}</a>.</p>
                @else
                    @include('layouts.partials.topic-picker', ['selectId' => 'bank_topic_id'])
                    @error('topic_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn-primary mt-3"><i class="bi bi-download"></i> {{ __('Nusxa olish') }}</button>
                    <p class="page-sub mt-2">{{ __("Nusxa sizning testingizga aylanadi: istalgancha tahrirlay olasiz, asl test o'zgarmaydi.") }}</p>
                @endif
            </form>
        @endif

        <div class="card fade-up">
            <div class="card-head">
                <div class="card-title">{{ __('Savollar') }}</div>
            </div>
            <ol class="bank-questions">
                @foreach ($test->questions as $question)
                    <li>
                        <div class="bank-question">{{ $question->question }}</div>
                        @if ($question->imageUrl())
                            <img src="{{ $question->imageUrl() }}" alt="{{ __('Savol rasmi') }}" class="bank-image" loading="lazy">
                        @endif
                        <ul class="bank-options">
                            @foreach ($question->options as $option)
                                <li class="{{ $option->is_correct ? 'is-correct' : '' }}">
                                    @if ($option->is_correct)
                                        <i class="bi bi-check-circle-fill"></i>
                                    @endif
                                    {{ $option->option_text }}
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <style>
        .bank-copy { padding: 18px; margin-bottom: 16px; }
        .bank-questions { padding-left: 1.2rem; margin: 0; }
        .bank-questions > li { padding: 12px 0; border-bottom: 1px solid var(--line); }
        .bank-question { font-weight: 600; margin-bottom: 8px; white-space: pre-line; }
        .bank-image { max-width: 100%; max-height: 240px; border-radius: 10px; margin-bottom: 8px; }
        .bank-options { list-style: none; padding: 0; margin: 0; display: grid; gap: 4px; font-size: .9rem; }
        .bank-options li.is-correct { color: #1F8A70; font-weight: 600; }
    </style>
@endsection
