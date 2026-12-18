@extends('layouts.admin')

@section('title', 'Fikr-mulohazalar')

@section('content')
    <div class="page">

        <div class="page-head fade-up">
            <div>
                <h1>Fikr-mulohazalar</h1>
                <p class="page-sub">Bosh sahifadan yuborilgan fikrlar. Faqat <strong>"Ko'rsatiladi"</strong> holatidagilar saytda chiqadi.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#feedbackModal"
                data-mode="create">
                <i class="bi bi-plus-lg"></i> Yangi fikr
            </button>
        </div>

        @if (session('success'))
            <div class="empty-hint" style="background:var(--mint-soft);color:var(--mint);border-color:var(--mint);margin-bottom:16px;">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="empty-hint" style="color:var(--coral);border-color:var(--coral);margin-bottom:16px;">
                <i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="fb-tabs fade-up">
            <a href="{{ route('admin.feedback.index', array_filter(['q' => request('q')])) }}"
                class="fb-tab {{ request('status') ? '' : 'active' }}">Barchasi <span>{{ $counts->sum() }}</span></a>
            @foreach ($statuses as $statusOption)
                <a href="{{ route('admin.feedback.index', array_filter(['status' => $statusOption->value, 'q' => request('q')])) }}"
                    class="fb-tab {{ request('status') === $statusOption->value ? 'active' : '' }}">
                    {{ $statusOption->label() }} <span>{{ $counts[$statusOption->value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.feedback.index') }}" class="filter-bar fade-up">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ism yoki matn bo'yicha qidirish..." class="filter-input">
            <button type="submit" class="btn btn-outline"><i class="bi bi-search"></i> Qidirish</button>
            @if (request('q') || request('status'))
                <a href="{{ route('admin.feedback.index') }}" class="filter-reset">Tozalash</a>
            @endif
        </form>

        @if ($feedbacks->isEmpty())
            <div class="card fade-up">
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Fikrlar topilmadi.</div>
            </div>
        @else
            <div class="fb-grid">
                @foreach ($feedbacks as $feedback)
                    <div class="card fb-card fade-up" style="animation-delay:{{ min($loop->index, 8) * 0.03 }}s;">
                        <div class="fb-head">
                            <div class="fb-avatar">{{ $feedback->initial() }}</div>
                            <div class="fb-who">
                                <div class="cell-strong">{{ $feedback->name }}</div>
                                <div class="cell-muted">{{ $feedback->role ?: '—' }} · {{ $feedback->created_at->format('d.m.Y H:i') }}</div>
                            </div>
                            <span class="fb-status" style="color:{{ $feedback->status->color() }};border-color:{{ $feedback->status->color() }};">
                                {{ $feedback->status->label() }}
                            </span>
                        </div>
                        <div class="fb-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        <p class="fb-message">{{ $feedback->message }}</p>
                        <div class="fb-actions">
                            @foreach ($statuses as $statusOption)
                                @continue($feedback->status === $statusOption)
                                <form action="{{ route('admin.feedback.status', $feedback) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $statusOption->value }}">
                                    <button type="submit" class="btn btn-sm {{ $statusOption === \App\Enums\FeedbackStatus::Approved ? 'btn-primary' : 'btn-outline' }}">
                                        @if ($statusOption === \App\Enums\FeedbackStatus::Approved)
                                            <i class="bi bi-eye"></i> Ko'rsatish
                                        @elseif ($statusOption === \App\Enums\FeedbackStatus::Rejected)
                                            <i class="bi bi-eye-slash"></i> Rad etish
                                        @else
                                            <i class="bi bi-hourglass"></i> Tekshiruvga
                                        @endif
                                    </button>
                                </form>
                            @endforeach
                            <span style="flex:1;"></span>
                            <button type="button" class="btn btn-outline btn-sm" data-bs-toggle="modal"
                                data-bs-target="#feedbackModal" data-mode="edit"
                                data-action="{{ route('admin.feedback.update', $feedback) }}"
                                data-name="{{ $feedback->name }}" data-role="{{ $feedback->role }}"
                                data-rating="{{ $feedback->rating }}" data-status="{{ $feedback->status->value }}"
                                data-message="{{ $feedback->message }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.feedback.destroy', $feedback) }}" method="POST"
                                onsubmit="return confirm('Rostdan ham o\'chirmoqchimisiz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $feedbacks->links() }}
        @endif
    </div>

    {{-- Qo'shish / tahrirlash modali --}}
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="feedbackForm" action="{{ route('admin.feedback.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="feedbackMethod" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="feedbackModalTitle">Yangi fikr</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div style="margin-bottom:12px;">
                            <label class="form-label">Ism</label>
                            <input type="text" name="name" id="fb_name" class="form-control" maxlength="100" required>
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="form-label">Kim (masalan: 11-sinf o'quvchisi)</label>
                            <input type="text" name="role" id="fb_role" class="form-control" maxlength="100">
                        </div>
                        <div style="display:flex;gap:12px;margin-bottom:12px;">
                            <div style="flex:1;">
                                <label class="form-label">Baho</label>
                                <select name="rating" id="fb_rating" class="form-select" required>
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}">{{ $i }} ★</option>
                                    @endfor
                                </select>
                            </div>
                            <div style="flex:1;">
                                <label class="form-label">Holat</label>
                                <select name="status" id="fb_status" class="form-select" required>
                                    @foreach ($statuses as $statusOption)
                                        <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Fikr matni</label>
                            <textarea name="message" id="fb_message" class="form-control" rows="4" maxlength="1000" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Bekor qilish</button>
                        <button type="submit" class="btn btn-primary">Saqlash</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .fb-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .fb-tab { padding: 8px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--card); color: var(--text); text-decoration: none; font-weight: 600; font-size: .84rem; transition: .2s; }
        .fb-tab span { margin-left: 4px; padding: 1px 8px; border-radius: 999px; background: var(--bg-soft); font-size: .75rem; }
        .fb-tab.active, .fb-tab:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .fb-tab.active span { background: rgba(255, 255, 255, .25); }
        .fb-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(320px, 100%), 1fr)); gap: 16px; margin-bottom: 16px; }
        .fb-card { display: flex; flex-direction: column; gap: 10px; }
        .fb-head { display: flex; align-items: center; gap: 10px; }
        .fb-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0; }
        .fb-who { flex: 1; min-width: 0; }
        .fb-status { font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; border: 1px solid; white-space: nowrap; }
        .fb-stars { color: #F2A93B; font-size: .85rem; letter-spacing: 2px; }
        .fb-message { margin: 0; font-size: .9rem; line-height: 1.55; white-space: pre-line; word-break: break-word; flex: 1; }
        .fb-actions { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; border-top: 1px solid var(--line); padding-top: 10px; }
    </style>
@endsection

@section('scripts')
    <script>
        document.getElementById('feedbackModal').addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const form = document.getElementById('feedbackForm');
            const isEdit = btn && btn.dataset.mode === 'edit';

            form.action = isEdit ? btn.dataset.action : '{{ route('admin.feedback.store') }}';
            document.getElementById('feedbackMethod').value = isEdit ? 'PUT' : 'POST';
            document.getElementById('feedbackModalTitle').textContent = isEdit ? 'Fikrni tahrirlash' : 'Yangi fikr';
            document.getElementById('fb_name').value = isEdit ? btn.dataset.name : '';
            document.getElementById('fb_role').value = isEdit ? (btn.dataset.role || '') : '';
            document.getElementById('fb_rating').value = isEdit ? btn.dataset.rating : '5';
            document.getElementById('fb_status').value = isEdit ? btn.dataset.status : 'approved';
            document.getElementById('fb_message').value = isEdit ? btn.dataset.message : '';
        });
    </script>
@endsection
