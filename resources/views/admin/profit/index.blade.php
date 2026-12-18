@extends('layouts.admin')

@section('title', 'Platforma foydasi')

@php
    $money = fn (int $value): string => number_format($value, 0, '.', ' ')." so'm";
    $clickPercent = \App\Support\SaleFees::percent('click_fee_percent');
    $taxPercent = \App\Support\SaleFees::percent('tax_percent');
@endphp

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>Platforma foydasi</h1>
                <p class="page-sub">Har bir sotuvdan Click {{ $clickPercent }}%, soliq {{ $taxPercent }}% ushlanadi. O'qituvchi sotuvlarida qolgan
                    {{ \App\Support\SaleFees::teacherPercent() }}% o'qituvchiga tushadi, platforma tariflarida (Premium, guruhlar, o'yinlar) esa qolgani — foyda.</p>
            </div>
        </div>

        <div class="admin-tabs fade-up">
            @foreach ($periods as $key => $label)
                <a href="{{ route('admin.profit', ['davr' => $key]) }}" class="admin-tab {{ $key === $period ? 'active' : '' }}"
                    @if ($key === $period) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>

        <div class="card profit-card fade-up">
            <div class="stat-lbl">Sof foyda · {{ $periods[$period] }}</div>
            <div class="profit-num {{ $totals['profit'] < 0 ? 'is-negative' : '' }}">{{ $money($totals['profit']) }}</div>
            <dl class="profit-lines">
                <div><dt>Jami tushum ({{ $totals['sales_count'] }} ta sotuv)</dt><dd>{{ $money($totals['gross']) }}</dd></div>
                <div><dt>O'qituvchilarga</dt><dd>− {{ $money($totals['teacher_amount']) }}</dd></div>
                <div><dt>Click xizmati ({{ $clickPercent }}%)</dt><dd>− {{ $money($totals['click_fee']) }}</dd></div>
                <div><dt>Soliq ({{ $taxPercent }}%)</dt><dd>− {{ $money($totals['tax']) }}</dd></div>
            </dl>
        </div>

        <div class="card fade-up">
            <div class="card-head"><div class="card-title">Nimadan qancha foyda</div></div>
            @if ($byType->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Bu davrda sotuv bo'lmagan.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr><th>Mahsulot</th><th>Sotuvlar</th><th>Tushum</th><th>Click</th><th>Soliq</th><th>O'qituvchilarga</th><th>Foyda</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($byType as $type => $row)
                            <tr>
                                <td class="cell-strong" data-label="Mahsulot">{{ $typeLabels[$type] ?? class_basename($type) }}</td>
                                <td data-label="Sotuvlar">{{ $row['sales_count'] }}</td>
                                <td data-label="Tushum">{{ $money($row['gross']) }}</td>
                                <td data-label="Click">{{ $money($row['click_fee']) }}</td>
                                <td data-label="Soliq">{{ $money($row['tax']) }}</td>
                                <td data-label="O'qituvchilarga">{{ $money($row['teacher_amount']) }}</td>
                                <td class="cell-strong" data-label="Foyda">{{ $money($row['profit']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="card fade-up" id="sotuvlar">
            <div class="card-head"><div class="card-title">Sotuvlar</div></div>
            @if ($sales->isEmpty())
                <div class="empty-hint"><i class="bi bi-info-circle"></i> Bu davrda sotuv bo'lmagan.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr><th>Sana</th><th>Xaridor</th><th>Mahsulot</th><th>Narxi</th><th>Click</th><th>Soliq</th><th>O'qituvchiga</th><th>Foyda</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td class="cell-muted" data-label="Sana">{{ $sale->created_at->format('d.m.Y H:i') }}</td>
                                <td data-label="Xaridor">{{ $sale->buyer?->name ?? "O'chirilgan foydalanuvchi" }}</td>
                                <td data-label="Mahsulot">
                                    {{ $typeLabels[$sale->purchasable_type] ?? class_basename($sale->purchasable_type) }}
                                    @if ($sale->teacher)
                                        <div class="cell-muted">{{ $sale->teacher->name }}</div>
                                    @endif
                                </td>
                                <td data-label="Narxi">{{ $money($sale->price) }}</td>
                                <td data-label="Click">{{ $money($sale->click_fee) }}</td>
                                <td data-label="Soliq">{{ $money($sale->tax) }}</td>
                                <td data-label="O'qituvchiga">{{ $money($sale->teacher_amount) }}</td>
                                <td class="cell-strong" data-label="Foyda">{{ $money($sale->platform_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @include('admin.partials.pager', ['paginator' => $sales])
            @endif
        </div>

        <div class="card fade-up">
            <div class="card-head"><div class="card-title">Oylar bo'yicha (so'nggi 12 oy)</div></div>
            <table class="data-table">
                <thead>
                    <tr><th>Oy</th><th>Sotuvlar</th><th>Tushum</th><th>Click</th><th>Soliq</th><th>O'qituvchilarga</th><th>Foyda</th></tr>
                </thead>
                <tbody>
                    @foreach ($months as $row)
                        <tr>
                            <td class="cell-strong" data-label="Oy">{{ $row['label'] }}</td>
                            <td data-label="Sotuvlar">{{ $row['purchases_count'] }}</td>
                            <td data-label="Tushum">{{ $money($row['gross_revenue']) }}</td>
                            <td data-label="Click">{{ $money($row['click_fee']) }}</td>
                            <td data-label="Soliq">{{ $money($row['tax']) }}</td>
                            <td data-label="O'qituvchilarga">{{ $money($row['teacher_payouts']) }}</td>
                            <td class="cell-strong" data-label="Foyda">{{ $money($row['platform_profit']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .profit-card { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: 4px 32px; align-items: center; }
        .profit-card > .stat-lbl { align-self: end; }
        .profit-num { grid-column: 1; align-self: start; font-family: 'Sora', sans-serif; font-weight: 800; font-size: 2rem; color: var(--mint); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
        .profit-num.is-negative { color: var(--coral); }
        .profit-lines { grid-column: 2; grid-row: 1 / span 2; margin: 0; }
        .profit-lines div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-bottom: 1px solid var(--line); font-size: .88rem; }
        .profit-lines div:last-child { border-bottom: 0; }
        .profit-lines dt { color: var(--muted); font-weight: 500; }
        .profit-lines dd { margin: 0; font-weight: 700; font-variant-numeric: tabular-nums; white-space: nowrap; }
        @media (max-width: 767px) { .profit-card { grid-template-columns: minmax(0, 1fr); } .profit-lines { grid-column: 1; grid-row: auto; } .profit-num { font-size: 1.6rem; } }
    </style>
@endsection
