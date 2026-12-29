@extends('layouts.teacher')

@section('title', __('Analitika').' — '.$group->name)

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Guruh analitikasi') }}</h1>
                <p class="page-sub">{{ $group->name }} · {{ $group->members->count() }} {{ __("a'zo") }} · {{ $progress->count() }} {{ __('vazifa') }}</p>
            </div>
            <a href="{{ route('groups.show', $group) }}" class="btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Guruhga qaytish') }}</a>
        </div>

        @if ($progress->isEmpty())
            <div class="panel fade-up">
                <div class="empty-inline">{{ __("Analitika uchun guruhga kamida bitta vazifa bering — o'quvchilar topshirgach natijalar shu yerda chiqadi.") }}</div>
            </div>
        @else
            <div class="panel fade-up">
                <div class="panel-head"><h2><i class="bi bi-journal-check"></i> {{ __('Vazifalar kesimida') }}</h2></div>
                <div class="table-responsive">
                    <table class="table align-middle analytics-table">
                        <thead>
                            <tr>
                                <th>{{ __('Test') }}</th>
                                <th>{{ __('Muddat') }}</th>
                                <th>{{ __('Topshirdi') }}</th>
                                <th>{{ __("O'rtacha natija") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($progress as $row)
                                <tr>
                                    <td>{{ $row['assignment']->testable->title }}</td>
                                    <td>{{ $row['assignment']->due_at->format('d.m.Y H:i') }}</td>
                                    <td>{{ $row['submitted']->count() }}/{{ $group->members->count() }}</td>
                                    <td>
                                        @if ($row['averagePercent'] === null)
                                            —
                                        @else
                                            <div class="analytics-bar"><span style="width: {{ $row['averagePercent'] }}%"></span></div>
                                            {{ $row['averagePercent'] }}%
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel fade-up">
                <div class="panel-head"><h2><i class="bi bi-people-fill"></i> {{ __("O'quvchilar kesimida") }}</h2></div>
                <p class="hint-text">{{ __("Eng past natijali o'quvchilar yuqorida — kimga ko'proq e'tibor kerakligini ko'rasiz.") }}</p>
                <div class="table-responsive">
                    <table class="table align-middle analytics-table">
                        <thead>
                            <tr>
                                <th>{{ __("O'quvchi") }}</th>
                                <th>{{ __('Topshirgan vazifalar') }}</th>
                                <th>{{ __("O'rtacha natija") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($memberSummary as $row)
                                <tr>
                                    <td>{{ $row['member']->name }}</td>
                                    <td>{{ $row['done'] }}/{{ $row['total'] }}</td>
                                    <td>{{ $row['averagePercent'] === null ? '—' : $row['averagePercent'].'%' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel fade-up">
                <div class="panel-head"><h2><i class="bi bi-exclamation-triangle"></i> {{ __("Eng ko'p xato qilingan savollar") }}</h2></div>
                @if ($hardestQuestions->isEmpty())
                    <div class="empty-inline">{{ __("Hozircha xato javoblar yo'q.") }}</div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle analytics-table">
                            <thead>
                                <tr>
                                    <th>{{ __('Savol') }}</th>
                                    <th>{{ __('Test') }}</th>
                                    <th>{{ __('Xato') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hardestQuestions as $row)
                                    <tr>
                                        <td>
                                            {{ \Illuminate\Support\Str::limit($row['question']->question, 140) }}
                                            @if ($row['question']->imageUrl())
                                                <img src="{{ $row['question']->imageUrl() }}" alt="{{ __('Savol rasmi') }}" class="analytics-image" loading="lazy">
                                            @endif
                                        </td>
                                        <td>{{ $row['test'] }}</td>
                                        <td><strong>{{ $row['wrongPercent'] }}%</strong> <span class="text-muted">({{ $row['wrong'] }}/{{ $row['total'] }})</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>

    @include('groups.partials.styles')
    <style>
        .panel + .panel { margin-top: 20px; }
        .analytics-table { font-size: .92rem; margin: 0; }
        .analytics-image { display: block; max-width: 100%; max-height: 160px; margin-top: 6px; border-radius: 10px; }
        .analytics-bar { display: inline-block; width: 90px; height: 8px; border-radius: 6px; background: var(--line); overflow: hidden; vertical-align: middle; margin-right: 6px; }
        .analytics-bar span { display: block; height: 100%; background: var(--mint); }
    </style>
@endsection
