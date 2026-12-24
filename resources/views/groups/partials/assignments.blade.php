{{-- Guruh vazifalari: o'qituvchi beradi va kim topshirganini ko'radi, o'quvchi o'z holatini ko'radi. --}}
<div class="panel fade-up" id="vazifalar">
    <div class="panel-head">
        <h2><i class="bi bi-journal-check"></i> {{ __('Vazifalar') }}</h2>
        @if ($isTeacher)
            <a href="{{ route('groups.analytics', $group) }}" class="btn-secondary btn-sm"><i class="bi bi-bar-chart-line"></i> {{ __('Analitika') }}</a>
        @endif
    </div>

    @if ($isTeacher && ! ($isLocked ?? false))
        @if ($assignableTests->isEmpty())
            <p class="hint-text">{{ __('Vazifa berish uchun avval') }} <a href="{{ route('tests.index') }}">{{ __('test tuzing') }}</a>.</p>
        @else
            <form method="POST" action="{{ route('group-assignments.store', $group) }}" class="task-form">
                @csrf
                <label class="task-field is-wide">
                    <span>{{ __('Test') }}</span>
                    <select name="test" required>
                        <option value="">{{ __('Test tanlang') }}</option>
                        @foreach ($assignableTests as $key => $label)
                            <option value="{{ $key }}" @selected(old('test') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="task-field">
                    <span>{{ __('Muddat') }}</span>
                    <input type="datetime-local" name="due_at" required value="{{ old('due_at', now()->addDays(3)->setTime(20, 0)->format('Y-m-d\TH:i')) }}">
                </label>
                <button type="submit" class="btn-primary"><i class="bi bi-send-check"></i> {{ __('Vazifa berish') }}</button>
            </form>
            <p class="hint-text">{{ __("Vazifa qilingan test guruh a'zolari uchun bepul ochiladi. Telegram'ni ulagan o'quvchilarga xabar va muddatdan bir kun oldin eslatma boradi.") }}</p>
            @error('test')
                <div class="form-error">{{ $message }}</div>
            @enderror
            @error('due_at')
                <div class="form-error">{{ $message }}</div>
            @enderror
        @endif
    @endif

    @if ($assignments->isEmpty())
        <div class="task-empty"><i class="bi bi-journal-plus"></i> {{ __('Hali vazifa berilmagan.') }}</div>
    @else
        <div class="task-list">
            @foreach ($assignments as $row)
                @php
                    $assignment = $row['assignment'];
                    $isOverdue = $assignment->isOverdue();
                    $isDone = $isTeacher ? $group->members->isNotEmpty() && $row['pending']->isEmpty() : (bool) $row['attempt'];
                    [$tone, $icon, $status] = match (true) {
                        $isDone => ['done', 'bi-check2-circle', $isTeacher ? __('Hamma topshirdi') : __('Topshirildi')],
                        $isOverdue => ['late', 'bi-alarm', __("Muddati o'tgan")],
                        default => ['open', 'bi-hourglass-split', $isTeacher ? __('Davom etmoqda') : __('Topshirilmagan')],
                    };
                @endphp
                <article class="task-card is-{{ $tone }}">
                    <span class="task-icon"><i class="bi {{ $icon }}"></i></span>
                    <div class="task-body">
                        <div class="task-top">
                            <h3>{{ $assignment->testable->title }}</h3>
                            <span class="task-chip">{{ $status }}</span>
                        </div>
                        <div class="task-meta">
                            <span><i class="bi bi-calendar-event"></i> {{ $assignment->due_at->format('d.m.Y H:i') }}</span>
                            @unless ($isOverdue || $isDone)
                                <span><i class="bi bi-clock"></i> {{ $assignment->due_at->diffForHumans() }}</span>
                            @endunless
                            @if ($isTeacher && $row['averagePercent'] !== null)
                                <span><i class="bi bi-graph-up"></i> {{ __("O'rtacha") }}: {{ $row['averagePercent'] }}%</span>
                            @elseif (! $isTeacher && $row['attempt'])
                                <span><i class="bi bi-award"></i> {{ __('Natija') }}: {{ (float) $row['attempt']->score }}/{{ (float) $row['attempt']->max_score }}</span>
                            @endif
                        </div>
                        @if ($isTeacher && $group->members->isNotEmpty())
                            <div class="task-progress">
                                <progress max="{{ $group->members->count() }}" value="{{ $row['submitted']->count() }}" aria-label="{{ __('Topshirdi') }}"></progress>
                                <span>{{ __('Topshirdi') }}: {{ $row['submitted']->count() }}/{{ $group->members->count() }}</span>
                            </div>
                            @if ($row['pending']->isNotEmpty())
                                <details class="task-pending">
                                    <summary>{{ __('Topshirmaganlar') }} ({{ $row['pending']->count() }})</summary>
                                    <div>
                                        @foreach ($row['pending'] as $member)
                                            <span>{{ $member->name }}</span>
                                        @endforeach
                                    </div>
                                </details>
                            @endif
                        @endif
                    </div>
                    <div class="task-actions">
                        @if ($isTeacher)
                            <form method="POST" action="{{ route('group-assignments.destroy', $assignment) }}"
                                onsubmit="return confirm(@js(__('Vazifa olib tashlansinmi?')));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn-sm" title="{{ __('Olib tashlash') }}" aria-label="{{ __('Olib tashlash') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        @elseif ($row['attempt'])
                            <a href="{{ route('student-tests.result', $row['attempt']) }}" class="btn-secondary btn-sm">{{ __('Natija') }}</a>
                        @else
                            <form method="POST" action="{{ route('student-tests.start', [$row['type'], $assignment->testable_id]) }}">
                                @csrf
                                <button type="submit" class="btn-primary btn-sm"><i class="bi bi-play-fill"></i> {{ __('Boshlash') }}</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
