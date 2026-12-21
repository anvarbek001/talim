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
            <div class="empty-hint is-success">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="empty-hint is-error">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="empty-hint is-error">
                <i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="stats-grid is-three fade-up" style="animation-delay:.05s;">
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
                <div class="stat-icon" style="background:var(--amber-soft);color:var(--amber);"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-num">{{ number_format($totalOwed, 0, '.', ' ') }}</div>
                <div class="stat-lbl">Berilishi kerak (so'm)</div>
            </div>
        </div>

        <div class="admin-tabs fade-up">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.payouts.index', ['tab' => $key] + ($key === 'teachers' ? request()->only('q') : request()->only('teacher'))) }}"
                    class="admin-tab {{ $key === $tab ? 'active' : '' }}" @if ($key === $tab) aria-current="page" @endif>
                    {{ $label }} <span>{{ $key === 'requests' ? $pendingRequestsCount : ['teachers' => $teachers, 'earnings' => $earnings, 'payouts' => $payouts][$key]->total() }}</span>
                </a>
            @endforeach
        </div>

        @if ($tab === 'requests')
        <div class="card fade-up" style="animation-delay:.08s;">
            <div class="card-head">
                <div class="card-title">Pul yechib olish so'rovlari{{ $selectedTeacher ? ' — '.$selectedTeacher->name : '' }}</div>
            </div>
            @if ($payoutRequests->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Hozircha so'rovlar yo'q.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sana</th>
                                <th>O'qituvchi</th>
                                <th>Summa</th>
                                <th>Karta</th>
                                <th>Holat</th>
                                <th>Amal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payoutRequests as $payoutRequest)
                                <tr>
                                    <td class="cell-muted" data-label="Sana">{{ $payoutRequest->created_at->format('d.m.Y H:i') }}</td>
                                    <td data-label="O'qituvchi">
                                        <span class="cell-strong">{{ $payoutRequest->teacher?->name ?? '—' }}</span>
                                        <div class="cell-muted">{{ $payoutRequest->teacher?->email }}</div>
                                    </td>
                                    <td class="cell-strong" data-label="Summa">{{ number_format($payoutRequest->amount, 0, '.', ' ') }} so'm</td>
                                    <td data-label="Karta">
                                        @if ($payoutRequest->isPending())
                                            <span class="cell-strong" style="font-family:monospace;letter-spacing:.5px;">{{ $payoutRequest->formattedCard() }}</span>
                                        @else
                                            <span class="cell-muted">{{ $payoutRequest->maskedCard() }}</span>
                                        @endif
                                        <div class="cell-muted">{{ $payoutRequest->card_holder }}</div>
                                    </td>
                                    <td data-label="Holat">
                                        @php($statusColor = ['pending' => 'amber', 'paid' => 'mint', 'rejected' => 'coral'][$payoutRequest->status] ?? 'amber')
                                        <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:.74rem;font-weight:700;color:var(--{{ $statusColor }});background:var(--{{ $statusColor }}-soft);">{{ \App\Models\PayoutRequest::STATUS_LABELS[$payoutRequest->status] ?? $payoutRequest->status }}</span>
                                        @if ($payoutRequest->admin_note)
                                            <div class="cell-muted">{{ $payoutRequest->admin_note }}</div>
                                        @endif
                                    </td>
                                    <td class="actions-cell">
                                        @if ($payoutRequest->isPending())
                                            <form method="POST" action="{{ route('admin.payouts.requests.paid', $payoutRequest) }}" style="display:inline;"
                                                onsubmit="return confirm('Pulni kartaga o\'tkazdingizmi? Summa o\'qituvchi balansidan yechiladi.');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check2"></i> To'landi</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.payouts.requests.reject', $payoutRequest) }}" style="display:inline;"
                                                onsubmit="const reason = prompt('Rad etish sababi (o\'qituvchi ko\'radi):'); if (!reason) return false; this.admin_note.value = reason; return true;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="admin_note">
                                                <button type="submit" class="btn btn-outline btn-sm"><i class="bi bi-x-lg"></i> Rad etish</button>
                                            </form>
                                        @else
                                            <span class="cell-muted">{{ $payoutRequest->processed_at?->format('d.m.Y') ?? '—' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('admin.partials.pager', ['paginator' => $payoutRequests])
            @endif
        </div>

        @elseif ($tab === 'teachers')
        <form method="GET" action="{{ route('admin.payouts.index') }}" class="filter-bar fade-up">
            <input type="hidden" name="tab" value="teachers">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="O'qituvchi ismi yoki email..." class="filter-input">
            <button type="submit" class="btn btn-outline"><i class="bi bi-search"></i> Qidirish</button>
            @if (request('q'))
                <a href="{{ route('admin.payouts.index') }}" class="filter-reset">Tozalash</a>
            @endif
        </form>

        <div class="card fade-up" style="animation-delay:.08s;">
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
                                        <a href="{{ route('admin.payouts.index', ['tab' => 'earnings', 'teacher' => $teacher->id]) }}" class="cell-strong">{{ $teacher->name }}</a>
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
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#payoutModal"
                                                data-action="{{ route('admin.payouts.store', $teacher) }}"
                                                data-name="{{ $teacher->name }}" data-amount="{{ $teacher->withdrawable }}">
                                                <i class="bi bi-cash-coin"></i> Berish
                                            </button>
                                        @else
                                            <span class="cell-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('admin.partials.pager', ['paginator' => $teachers])
            @endif
        </div>

        @elseif ($tab === 'earnings')
        <div class="card fade-up" style="animation-delay:.08s;">
            <div class="card-head">
                <div class="card-title">Sotuvlardan tushgan daromadlar{{ $selectedTeacher ? ' — '.$selectedTeacher->name : '' }}</div>
                @if ($selectedTeacher)
                    <a href="{{ route('admin.payouts.index', ['tab' => 'earnings']) }}" class="filter-reset">Barcha o'qituvchilar</a>
                @endif
            </div>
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
                @include('admin.partials.pager', ['paginator' => $earnings])
            @endif
        </div>

        @else
        <div class="card fade-up" style="animation-delay:.08s;">
            <div class="card-head">
                <div class="card-title">Berilgan pullar tarixi{{ $selectedTeacher ? ' — '.$selectedTeacher->name : '' }}</div>
                @if ($selectedTeacher)
                    <a href="{{ route('admin.payouts.index', ['tab' => 'payouts']) }}" class="filter-reset">Barcha o'qituvchilar</a>
                @endif
            </div>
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
                @include('admin.partials.pager', ['paginator' => $payouts])
            @endif
        </div>
        @endif
    </div>

    <div class="modal fade" id="payoutModal" tabindex="-1" aria-labelledby="payoutModalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="payoutForm" method="POST"
                    onsubmit="return confirm('Pul berilganini tasdiqlaysizmi? Summa o\'qituvchi balansidan yechiladi.');">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="payoutModalTitle">Pul berish</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Yopish"></button>
                    </div>
                    <div class="modal-body">
                        <div style="margin-bottom:12px;">
                            <label class="form-label" for="payout_amount">Summa (so'm)</label>
                            <input type="number" name="amount" id="payout_amount" min="1" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label" for="payout_note">Izoh (ixtiyoriy)</label>
                            <input type="text" name="note" id="payout_note" maxlength="255" placeholder="Karta, naqd..." class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Bekor qilish</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Berildi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('payoutModal').addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const amount = document.getElementById('payout_amount');
            document.getElementById('payoutForm').action = btn.dataset.action;
            document.getElementById('payoutModalTitle').textContent = btn.dataset.name + ' — pul berish';
            amount.max = btn.dataset.amount;
            amount.value = btn.dataset.amount;
            document.getElementById('payout_note').value = '';
        });
    </script>
@endsection
