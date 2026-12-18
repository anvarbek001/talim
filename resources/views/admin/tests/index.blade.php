@extends('layouts.admin')

@section('title', 'Testlar')

@php
    $tests = $lists[$type];
    $typeLabels = ['topic' => 'Mavzu testlari', 'dtm' => 'DTM testlari', 'sertifikat' => 'Sertifikat testlari', 'language-exam' => 'Til imtihonlari'];
    $columns = match ($type) {
        'topic' => ['Mavzu' => fn ($test) => $test->topic?->title],
        'dtm' => ['1-blok' => fn ($test) => $test->block1Science?->title, '2-blok' => fn ($test) => $test->block2Science?->title],
        'sertifikat' => ['Fan' => fn ($test) => $test->science?->title, 'Daraja' => fn ($test) => $test->level],
        default => ['Til' => fn ($test) => $test->science?->title, 'Turi' => fn ($test) => $test->examTypeLabel(), 'Daraja' => fn ($test) => $test->level],
    };
@endphp

@section('content')
    <div class="page">

        <div class="page-head fade-up">
            <div>
                <h1>Testlar</h1>
                <p class="page-sub">Barcha o'qituvchilarning mavzu, DTM, sertifikat va til imtihoni testlarini ko'rish va o'chirish.</p>
            </div>
            <a href="{{ route('tests.index') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Test qo'shish</a>
        </div>

        @if (session('success'))
            <div class="empty-hint is-success">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="empty-hint is-error">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.tests.index') }}" class="filter-bar fade-up">
            @if (request('type'))
                <input type="hidden" name="type" value="{{ $type }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Test nomi bo'yicha qidirish..." class="filter-input">
            <select name="teacher" class="filter-select" onchange="this.form.submit()">
                <option value="">Barcha o'qituvchilar</option>
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ (string) request('teacher') === (string) $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline"><i class="bi bi-search"></i> Qidirish</button>
            @if (request('q') || request('teacher'))
                <a href="{{ route('admin.tests.index') }}" class="filter-reset">Tozalash</a>
            @endif
        </form>

        <div class="admin-tabs fade-up">
            @foreach ($lists as $key => $list)
                <a href="{{ route('admin.tests.index', ['type' => $key] + request()->only(['q', 'teacher'])) }}"
                    class="admin-tab {{ $key === $type ? 'active' : '' }}" @if ($key === $type) aria-current="page" @endif>
                    {{ $typeLabels[$key] }} <span>{{ $list->total() }}</span>
                </a>
            @endforeach
        </div>

        <div class="card fade-up" style="animation-delay:.05s;">
            @if ($tests->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Bu turda test topilmadi.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nomi</th>
                                <th>O'qituvchi</th>
                                @foreach ($columns as $label => $value)
                                    <th>{{ $label }}</th>
                                @endforeach
                                <th>Davomiyligi</th>
                                <th>Amallar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tests as $test)
                                <tr>
                                    <td class="cell-strong" data-label="Nomi">{{ $test->title }}</td>
                                    <td data-label="O'qituvchi">{{ $test->user->name }}</td>
                                    @foreach ($columns as $label => $value)
                                        <td class="cell-muted" data-label="{{ $label }}">{{ $value($test) ?: '—' }}</td>
                                    @endforeach
                                    <td data-label="Davomiyligi">{{ $test->duration_minutes }} daqiqa</td>
                                    <td class="actions-cell">
                                        <form action="{{ route('admin.tests.'.$type.'.destroy', $test) }}" method="POST"
                                            onsubmit="return confirm('Rostdan ham o\'chirmoqchimisiz?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="O'chirish" aria-label="O'chirish"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('admin.partials.pager', ['paginator' => $tests])
            @endif
        </div>
    </div>
@endsection
