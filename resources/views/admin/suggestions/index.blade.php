@extends('layouts.admin')

@section('title', 'Taklif va kamchiliklar')

@section('content')
    <div class="page">

        <div class="page-head fade-up">
            <div>
                <h1>Taklif va kamchiliklar</h1>
                <p class="page-sub">O'quvchi, o'qituvchi va OTM foydalanuvchilari o'z panelidagi <i class="bi bi-lightbulb"></i> tugmasi orqali yuborgan xabarlar.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="empty-hint" style="background:var(--mint-soft);color:var(--mint);border-color:var(--mint);margin-bottom:16px;">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="sg-tabs fade-up">
            <a href="{{ route('admin.suggestions.index', array_filter(['q' => request('q'), 'type' => request('type')])) }}"
                class="sg-tab {{ request('status') ? '' : 'active' }}">Barchasi <span>{{ $counts->sum() }}</span></a>
            @foreach ($statuses as $statusOption)
                <a href="{{ route('admin.suggestions.index', array_filter(['status' => $statusOption->value, 'q' => request('q'), 'type' => request('type')])) }}"
                    class="sg-tab {{ request('status') === $statusOption->value ? 'active' : '' }}">
                    {{ $statusOption->label() }} <span>{{ $counts[$statusOption->value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.suggestions.index') }}" class="filter-bar fade-up">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Matn, ism yoki email bo'yicha qidirish..." class="filter-input">
            <select name="type" class="filter-input" style="max-width:200px;">
                <option value="">Barcha turlar</option>
                @foreach ($types as $typeOption)
                    <option value="{{ $typeOption->value }}" @selected(request('type') === $typeOption->value)>{{ $typeOption->label() }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline"><i class="bi bi-search"></i> Qidirish</button>
            @if (request('q') || request('status') || request('type'))
                <a href="{{ route('admin.suggestions.index') }}" class="filter-reset">Tozalash</a>
            @endif
        </form>

        @if ($suggestions->isEmpty())
            <div class="card fade-up">
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Xabarlar topilmadi.</div>
            </div>
        @else
            <div class="sg-list">
                @foreach ($suggestions as $suggestion)
                    <div class="card sg-card fade-up" style="animation-delay:{{ min($loop->index, 8) * 0.03 }}s;">
                        <div class="sg-card-head">
                            <span class="sg-type-badge sg-type-{{ $suggestion->type->value }}">
                                <i class="bi {{ $suggestion->type->icon() }}"></i> {{ $suggestion->type->label() }}
                            </span>
                            <div class="sg-who">
                                <div class="cell-strong">{{ $suggestion->user?->name ?? "O'chirilgan foydalanuvchi" }}</div>
                                <div class="cell-muted">
                                    @if ($suggestion->user)
                                        {{ $suggestion->user->isUniversityUser() ? 'OTM' : match ($suggestion->user->roles->first()?->name) { 'teacher' => "O'qituvchi", 'student' => "O'quvchi", 'admin' => 'Admin', default => 'Rol tanlanmagan' } }}
                                        · {{ $suggestion->user->email }} ·
                                    @endif
                                    {{ $suggestion->created_at->format('d.m.Y H:i') }}
                                </div>
                            </div>
                            <span class="sg-status" style="color:{{ $suggestion->status->color() }};border-color:{{ $suggestion->status->color() }};">
                                {{ $suggestion->status->label() }}
                            </span>
                        </div>
                        <p class="sg-message">{{ $suggestion->message }}</p>
                        @if ($suggestion->page_url)
                            <div class="cell-muted sg-url"><i class="bi bi-link-45deg"></i> {{ $suggestion->page_url }}</div>
                        @endif
                        <div class="sg-card-actions">
                            @foreach ($statuses as $statusOption)
                                @continue($suggestion->status === $statusOption)
                                <form action="{{ route('admin.suggestions.status', $suggestion) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $statusOption->value }}">
                                    <button type="submit" class="btn btn-sm {{ $statusOption === \App\Enums\SuggestionStatus::Resolved ? 'btn-primary' : 'btn-outline' }}">
                                        {{ $statusOption->label() }}
                                    </button>
                                </form>
                            @endforeach
                            <span style="flex:1;"></span>
                            <form action="{{ route('admin.suggestions.destroy', $suggestion) }}" method="POST"
                                onsubmit="return confirm('Rostdan ham o\'chirmoqchimisiz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $suggestions->links() }}
        @endif
    </div>

    <style>
        .sg-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .sg-tab { padding: 8px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--card); color: var(--text); text-decoration: none; font-weight: 600; font-size: .84rem; transition: .2s; }
        .sg-tab span { margin-left: 4px; padding: 1px 8px; border-radius: 999px; background: var(--bg-soft); font-size: .75rem; }
        .sg-tab.active, .sg-tab:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .sg-tab.active span { background: rgba(255, 255, 255, .25); }
        .sg-list { display: flex; flex-direction: column; gap: 14px; margin-bottom: 16px; }
        .sg-card { display: flex; flex-direction: column; gap: 10px; }
        .sg-card-head { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .sg-who { flex: 1; min-width: 180px; }
        .sg-type-badge { display: inline-flex; align-items: center; gap: 6px; font-size: .78rem; font-weight: 700; padding: 5px 12px; border-radius: 999px; background: var(--primary-soft); color: var(--primary); white-space: nowrap; }
        .sg-type-bug { background: rgba(255, 107, 107, .14); color: var(--coral); }
        .sg-type-suggestion { background: rgba(242, 169, 59, .16); color: #B87400; }
        .sg-status { font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; border: 1px solid; white-space: nowrap; }
        .sg-message { margin: 0; font-size: .92rem; line-height: 1.6; white-space: pre-line; word-break: break-word; }
        .sg-url { font-size: .78rem; word-break: break-all; }
        .sg-card-actions { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; border-top: 1px solid var(--line); padding-top: 10px; }
    </style>
@endsection
