@extends('layouts.admin')

@section('title', "O'qituvchi hisoblari")

@section('content')
    <div class="page">

        <div class="page-head fade-up">
            <div>
                <h1>O'qituvchi hisoblari</h1>
                <p class="page-sub">O'quvchilar o'qituvchi resurslarini sotib olganda tushgan daromad, o'qituvchilarga berilgan va berilishi kerak bo'lgan pullar.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="empty-hint" style="background:var(--mint-soft);color:var(--mint);border-color:var(--mint);margin-bottom:16px;">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="empty-hint" style="background:var(--coral-soft, #fde8e4);color:var(--coral);border-color:var(--coral);margin-bottom:16px;">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="empty-hint" style="color:var(--coral);border-color:var(--coral);margin-bottom:16px;">
                <i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="stats-grid fade-up" style="animation-delay:.05s;">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--primary-soft);color:var(--primary);"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="stat-num">{{ number_format($totalEarned, 0, '.', ' ') }}</div>
                <div class="stat-lbl">Jami o'qituvchi daromadi (so'm)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--mint-soft);color:var(--mint);"><i class="bi bi-cash-coin"></i></div>
                <div class="stat-num">{{ number_format($totalPaidOut, 0, '.', ' ') }}</div>
                <div class="stat-lbl">Berilgan (so'm)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--amber-soft);color:#8A6100;"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-num">{{ number_format($totalOwed, 0, '.', ' ') }}</div>
                <div class="stat-lbl">Berilishi kerak (so'm)</div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.payouts.index') }}" class="filter-bar fade-up">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="O'qituvchi ismi yoki email..." class="filter-input">
            <button type="submit" class="btn btn-outline"><i class="bi bi-search"></i> Qidirish</button>
            @if (request('q') || request('teacher'))
                <a href="{{ route('admin.payouts.index') }}" class="filter-reset">Tozalash</a>
            @endif
        </form>

        <div class="card fade-up" style="animation-delay:.08s;margin-bottom:18px;">
            @if ($teachers->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> O'qituvchi topilmadi.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>O'qituvchi</th>
                                <th>Sotuvlar</th>
                                <th>Jami daromad</th>
                                <th>Berilgan</th>
                                <th>Balans</th>
                                <th>Berilishi kerak</th>
                                <th>Pul berish</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teachers as $teacher)
                                <tr>
                                    <td data-label="O'qituvchi">
                                        <a href="{{ route('admin.payouts.index', ['teacher' => $teacher->id]) }}" class="cell-strong">{{ $teacher->name }}</a>
                                        <div class="cell-muted">{{ $teacher->email }}</div>
                                    </td>
                                    <td data-label="Sotuvlar">{{ $teacher->sales_count }}</td>
                                    <td data-label="Jami daromad">{{ number_format((int) $teacher->earned_total, 0, '.', ' ') }} so'm</td>
                                    <td data-label="Berilgan">{{ number_format((int) $teacher->paid_total, 0, '.', ' ') }} so'm</td>
                                    <td data-label="Balans">{{ number_format((int) $teacher->balance, 0, '.', ' ') }} so'm</td>
                                    <td data-label="Berilishi kerak" class="cell-strong" style="color:{{ $teacher->withdrawable > 0 ? 'var(--mint)' : 'var(--muted)' }};">
                                        {{ number_format($teacher->withdrawable, 0, '.', ' ') }} so'm
                                    </td>
                                    <td class="actions-cell">
                                        @if ($teacher->withdrawable > 0)
                                            <form action="{{ route('admin.payouts.store', $teacher) }}" method="POST"
                                                style="display:flex;gap:6px;flex-wrap:wrap;"
                                                onsubmit="return confirm('Pul berilganini tasdiqlaysizmi? Summa o\'qituvchi balansidan yechiladi.');">
                                                @csrf
                                                <input type="number" name="amount" min="1" max="{{ $teacher->withdrawable }}"
                                                    value="{{ $teacher->withdrawable }}" class="filter-input" style="width:120px;" required>
                                                <input type="text" name="note" placeholder="Izoh (karta, naqd...)" class="filter-input" style="width:150px;">
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check2"></i> Berildi</button>
                                            </form>
                                        @else
                                            <span class="cell-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $teachers->links() }}
            @endif
        </div>

        <div class="card fade-up" style="animation-delay:.1s;margin-bottom:18px;">
            <h3 style="margin:0 0 12px;">
                <i class="bi bi-receipt"></i> Sotuvlardan tushgan daromadlar
                @if ($selectedTeacher)
                    — {{ $selectedTeacher->name }}
                @endif
            </h3>
            @if ($earnings->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Hozircha daromad yozuvlari yo'q.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sana</th>
                                <th>O'qituvchi</th>
                                <th>Xaridor</th>
                                <th>Material</th>
                                <th>To'langan</th>
                                <th>O'qituvchiga</th>
                                <th>Usul</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($earnings as $earning)
                                <tr>
                                    <td class="cell-muted" data-label="Sana">{{ $earning->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="cell-strong" data-label="O'qituvchi">{{ $earning->teacher?->name ?? '—' }}</td>
                                    <td data-label="Xaridor">{{ $earning->buyer?->name ?? "O'chirilgan foydalanuvchi" }}</td>
                                    <td data-label="Material">
                                        <span class="cell-muted">{{ $typeLabels[$earning->purchasable_type] ?? class_basename($earning->purchasable_type) }}:</span>
                                        {{ $earning->purchasable instanceof \App\Models\User ? 'Oylik obuna' : ($earning->purchasable->title ?? '—') }}
                                    </td>
                                    <td data-label="To'langan">{{ number_format($earning->price, 0, '.', ' ') }} so'm</td>
                                    <td data-label="O'qituvchiga" class="cell-strong">{{ number_format($earning->amount, 0, '.', ' ') }} so'm</td>
                                    <td class="cell-muted" data-label="Usul">{{ $earning->source === 'click' ? 'Click' : 'Balans' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $earnings->links() }}
            @endif
        </div>

        <div class="card fade-up" style="animation-delay:.12s;">
            <h3 style="margin:0 0 12px;"><i class="bi bi-cash-coin"></i> Berilgan pullar tarixi</h3>
            @if ($payouts->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Hozircha pul berilmagan.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sana</th>
                                <th>O'qituvchi</th>
                                <th>Summa</th>
                                <th>Izoh</th>
                                <th>Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payouts as $payout)
                                <tr>
                                    <td class="cell-muted" data-label="Sana">{{ $payout->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="cell-strong" data-label="O'qituvchi">{{ $payout->teacher?->name ?? '—' }}</td>
                                    <td data-label="Summa">{{ number_format($payout->amount, 0, '.', ' ') }} so'm</td>
                                    <td data-label="Izoh">{{ $payout->note ?? '—' }}</td>
                                    <td class="cell-muted" data-label="Admin">{{ $payout->admin?->name ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
