@extends('layouts.admin')

@section('title', 'Trafik')

@section('content')
    @php
        $number = fn (int $value): string => number_format($value, 0, '.', ' ');
        $percent = fn (float $value): string => round($value, 1).'%';
        $pageName = fn (string $path): string => $path === '/' ? 'Bosh sahifa (/)' : $path;
        $funnel = [
            ['Saytga kirgan mehmonlar', $summary['visits'], 'bi-people'],
            ['Bir nechta sahifa ochganlar', $summary['engaged'], 'bi-files'],
            ["\"Ro'yxatdan o'tish\" sahifasini ochganlar", $summary['reached_register'], 'bi-door-open'],
            ["Ro'yxatdan o'tganlar", $summary['registered'], 'bi-person-check'],
        ];
    @endphp
    <div class="page">
        <div class="page-head fade-up">
            <h1>Trafik</h1>
            <p class="page-sub">Ro'yxatdan o'tmagan mehmonlar qayerdan kelyapti, qaysi sahifadan kiryapti va qayerda ketib qolyapti.
                Qidiruv robotlari sanalmaydi, yozuvlar {{ \App\Models\Visit::KEEP_DAYS }} kun saqlanadi.</p>
        </div>

        <div class="traffic-periods fade-up">
            @foreach ($periods as $value => $label)
                <a href="{{ route('admin.traffic', ['days' => $value]) }}" @class(['traffic-period', 'is-active' => $value === $days])
                    @if ($value === $days) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>

        <div class="traffic-funnel fade-up">
            @foreach ($funnel as [$label, $count, $icon])
                <div class="traffic-step">
                    <i class="bi {{ $icon }}"></i>
                    <div class="traffic-num">{{ $number($count) }}</div>
                    <div class="traffic-lbl">{{ $label }}</div>
                    @unless ($loop->first)
                        <div class="traffic-share">{{ $percent($summary['visits'] > 0 ? $count / $summary['visits'] * 100 : 0) }}</div>
                    @endunless
                </div>
            @endforeach
        </div>

        <p class="traffic-note">
            Ro'yxatdan o'tmay ketganlar: <b>{{ $number($summary['left']) }}</b> ·
            hisobiga kirgan eski foydalanuvchilar: <b>{{ $number($summary['logged_in']) }}</b> ·
            telefondan kelganlar: <b>{{ $number($summary['mobile']) }}</b>
        </p>

        @foreach ([
            ['Qayerdan kelishyapti', 'Manba', $summary['sources'], false],
            ['Qaysi sahifadan kirishyapti', 'Birinchi sahifa', $summary['landings'], true],
        ] as [$title, $column, $rows, $isPath])
            <div class="traffic-card fade-up">
                <h2>{{ $title }}</h2>
                @if ($rows)
                    <div class="traffic-scroll">
                        <table>
                            <thead>
                                <tr><th>{{ $column }}</th><th>Tashriflar</th><th>Ro'yxatdan o'tgan</th><th>Ulushi</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $row)
                                    <tr>
                                        <td>{{ $isPath ? $pageName($row['name']) : $row['name'] }}</td>
                                        <td>{{ $number($row['visits']) }}</td>
                                        <td>{{ $number($row['registered']) }}</td>
                                        <td>{{ $percent($row['conversion']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="traffic-empty">Bu davr uchun ma'lumot hali yo'q.</p>
                @endif
            </div>
        @endforeach

        <div class="traffic-card fade-up">
            <h2>Qaysi sahifada ro'yxatdan o'tmay ketishyapti</h2>
            @if ($summary['exits'])
                <div class="traffic-scroll">
                    <table>
                        <thead>
                            <tr><th>Oxirgi ochilgan sahifa</th><th>Ketganlar</th><th>Ulushi</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($summary['exits'] as $row)
                                <tr>
                                    <td>{{ $pageName($row['name']) }}</td>
                                    <td>{{ $number($row['visits']) }}</td>
                                    <td>{{ $percent($row['share']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="traffic-empty">Bu davr uchun ma'lumot hali yo'q.</p>
            @endif
        </div>

        <div class="traffic-card fade-up">
            <h2>Tashqi xizmatlar</h2>
            <ul class="traffic-services">
                @foreach ($connected as $service => $isConnected)
                    <li><i class="bi {{ $isConnected ? 'bi-check-circle-fill' : 'bi-dash-circle' }}"></i> {{ $service }} — {{ $isConnected ? 'ulangan' : 'ulanmagan' }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <style>
        .traffic-periods { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .traffic-period { padding: 8px 16px; border-radius: 999px; border: 1px solid var(--line); background: var(--card); color: var(--text); font-size: .85rem; font-weight: 600; text-decoration: none; }
        .traffic-period.is-active { background: var(--primary); border-color: var(--primary); color: #fff; }
        .traffic-funnel { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .traffic-step, .traffic-card { background: var(--card); border: 1px solid var(--line); border-radius: 18px; padding: 20px; box-shadow: var(--shadow-sm); }
        .traffic-step > i { color: var(--primary); font-size: 1.2rem; }
        .traffic-num { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 1.6rem; margin-top: 8px; font-variant-numeric: tabular-nums; }
        .traffic-lbl { color: var(--muted); font-size: .82rem; }
        .traffic-share { margin-top: 6px; font-size: .82rem; font-weight: 700; }
        .traffic-note { color: var(--muted); font-size: .88rem; margin: 16px 0; }
        .traffic-card { margin-bottom: 18px; }
        .traffic-card h2 { font-size: 1rem; font-weight: 700; margin-bottom: 14px; }
        .traffic-scroll { overflow-x: auto; }
        .traffic-card table { width: 100%; border-collapse: collapse; font-size: .86rem; }
        .traffic-card th, .traffic-card td { padding: 10px 12px; text-align: right; border-bottom: 1px solid var(--line); font-variant-numeric: tabular-nums; white-space: nowrap; }
        .traffic-card th { color: var(--muted); font-size: .76rem; }
        .traffic-card th:first-child, .traffic-card td:first-child { text-align: left; white-space: normal; overflow-wrap: anywhere; }
        .traffic-card tbody tr:last-child td { border-bottom: none; }
        .traffic-empty { color: var(--muted); font-size: .86rem; margin: 0; }
        .traffic-services { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; font-size: .88rem; }
        .traffic-services .bi-check-circle-fill { color: var(--mint); }
        .traffic-services .bi-dash-circle { color: var(--muted); }
        @media (max-width: 900px) { .traffic-funnel { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } }
    </style>
@endsection
