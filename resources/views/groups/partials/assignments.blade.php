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
            <form method="POST" action="{{ route('group-assignments.store', $group) }}" class="session-form">
                @csrf
                <select name="test" required aria-label="{{ __('Test') }}">
                    <option value="">{{ __('Test tanlang') }}</option>
                    @foreach ($assignableTests as $key => $label)
                        <option value="{{ $key }}" @selected(old('test') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="datetime-local" name="due_at" required value="{{ old('due_at', now()->addDays(3)->setTime(20, 0)->format('Y-m-d\TH:i')) }}" aria-label="{{ __('Muddat') }}">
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
        <div class="empty-inline">{{ __('Hali vazifa berilmagan.') }}</div>
    @else
        <div class="session-list">
            @foreach ($assignments as $row)
                @php($assignment = $row['assignment'])
                <div class="session-item">
                    <div class="session-item-main">
                        @if ($isTeacher)
                            <span class="status-dot status-{{ $row['pending']->isEmpty() ? 'ended' : ($assignment->isOverdue() ? 'cancelled' : 'scheduled') }}"></span>
                        @else
                            <span class="status-dot status-{{ $row['attempt'] ? 'ended' : ($assignment->isOverdue() ? 'cancelled' : 'live') }}"></span>
                        @endif
                        <div>
                            <div class="session-item-title">{{ $assignment->testable->title }}</div>
                            <div class="session-item-meta">
                                {{ __('Muddat') }}: {{ $assignment->due_at->format('d.m.Y H:i') }}
                                @if ($assignment->isOverdue())
                                    · <span class="text-danger">{{ __("muddati o'tgan") }}</span>
                                @endif
                                @if ($isTeacher)
                                    · {{ __('Topshirdi') }}: {{ $row['submitted']->count() }}/{{ $group->members->count() }}
                                    @if ($row['averagePercent'] !== null)
                                        · {{ __("O'rtacha") }}: {{ $row['averagePercent'] }}%
                                    @endif
                                @elseif ($row['attempt'])
                                    · {{ __('Natija') }}: {{ (float) $row['attempt']->score }}/{{ (float) $row['attempt']->max_score }}
                                @endif
                            </div>
                            @if ($isTeacher && $row['pending']->isNotEmpty())
                                <details class="session-item-meta">
                                    <summary>{{ __('Topshirmaganlar') }} ({{ $row['pending']->count() }})</summary>
                                    {{ $row['pending']->pluck('name')->implode(', ') }}
                                </details>
                            @endif
                        </div>
                    </div>
                    <div class="session-item-actions">
                        @if ($isTeacher)
                            <form method="POST" action="{{ route('group-assignments.destroy', $assignment) }}"
                                onsubmit="return confirm(@js(__('Vazifa olib tashlansinmi?')));">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn-sm" title="{{ __('Olib tashlash') }}"><i class="bi bi-x-lg"></i></button>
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
                </div>
            @endforeach
        </div>
    @endif
</div>
