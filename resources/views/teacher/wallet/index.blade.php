@extends('layouts.teacher')

@section('title', __('Hisobim'))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Hisobim') }}</h1>
                <p class="page-sub">{{ __("Balansingizni to'ldiring va undan obunalar uchun foydalaning. O'quvchilar bo'lim, kitob, test yoki obunangizni sotib olganda summa avtomatik hisobingizga tushadi.") }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="wal-alert wal-alert-success fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="wal-alert wal-alert-error fade-up"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
        @endif

        <div class="wal-grid">
            <div class="card fade-up">
                <div class="wal-card-title"><i class="bi bi-wallet2"></i> {{ __('Joriy balans') }}</div>
                <div class="wal-balance">{{ number_format($balance, 0, '.', ' ') }} <span>{{ __("so'm") }}</span></div>
                @if ($balance < 0)
                    <div class="wal-error" style="margin:-8px 0 14px;">{{ __("Balansingiz manfiy: eski sotuvlardan ortiqcha o'tkazilgan summa keyingi daromadingizdan ushlab qolinadi.") }}</div>
                @endif

                <form action="{{ route('click.topup') }}" method="POST" class="wal-form">
                    @csrf
                    <label for="amount" class="wal-label">{{ __("Hisobni to'ldirish (Click)") }}</label>
                    <div class="wal-input-row">
                        <input type="number" id="amount" name="amount" min="{{ $minTopUp }}" step="1000"
                            class="wal-input" placeholder="{{ __('Summa') }}" value="{{ old('amount') }}" required>
                        <button type="submit" class="wal-btn"><i class="bi bi-plus-lg"></i> {{ __("To'ldirish") }}</button>
                    </div>
                    @error('amount')
                        <div class="wal-error">{{ $message }}</div>
                    @enderror
                    <div class="wal-hint">{{ __("Eng kamida :v1 so'm. Balansdan", ['v1' => number_format($minTopUp, 0, '.', ' ')]) }}
                        <a href="{{ route('interesting.index') }}">{{ __("O'quv o'yinlari") }}</a> {{ __("obunasi va boshqa tariflarni to'lashingiz mumkin.") }}
                        {{ __("To'lov orqali") }} <a href="{{ route('legal.offer') }}" target="_blank">{{ __('Ommaviy oferta') }}</a> {{ __('shartlariga rozilik bildirasiz.') }}</div>
                </form>
            </div>

            <div class="card fade-up" style="animation-delay:.05s;">
                <div class="wal-card-title"><i class="bi bi-info-circle-fill"></i> {{ __('Daromad qanday olinadi?') }}</div>
                <ol class="wal-steps">
                    <li>{{ __("O'quvchi pullik materialingizni yoki oylik obunangizni sotib oladi.") }}</li>
                    <li>{{ __("Har bir sotuvdan to'lov tizimi (Click) uchun :click% va soliq uchun :tax% ushlab qolinadi, qolgan :teacher% balansingizga avtomatik qo'shiladi va quyidagi ro'yxatda ko'rinadi.", ['click' => \App\Support\SaleFees::percent('click_fee_percent'), 'tax' => \App\Support\SaleFees::percent('tax_percent'), 'teacher' => \App\Support\SaleFees::teacherPercent()]) }}</li>
                    <li>{{ __("Quyidagi «Pulni yechib olish» formasi orqali so'rov yuborasiz — admin pulni kartangizga o'tkazadi va summa balansdan yechiladi.") }}</li>
                </ol>
            </div>
        </div>

        <div class="wal-stats fade-up" style="animation-delay:.08s;">
            <div class="wal-stat">
                <div class="wal-stat-num">{{ number_format($totalEarned, 0, '.', ' ') }}</div>
                <div class="wal-stat-lbl">{{ __("Jami daromad (so'm)") }}</div>
            </div>
            <div class="wal-stat">
                <div class="wal-stat-num">{{ number_format($totalPaidOut, 0, '.', ' ') }}</div>
                <div class="wal-stat-lbl">{{ __("Sizga berilgan (so'm)") }}</div>
            </div>
            <div class="wal-stat">
                <div class="wal-stat-num">{{ number_format($withdrawable, 0, '.', ' ') }}</div>
                <div class="wal-stat-lbl">{{ __("Olishingiz mumkin (so'm)") }}</div>
            </div>
        </div>

        <div class="card fade-up" id="payout-request" style="animation-delay:.09s;margin-bottom:18px;">
            <div class="wal-card-title"><i class="bi bi-credit-card-2-front"></i> {{ __('Pulni yechib olish') }}</div>

            @if ($hasPendingRequest)
                <div class="wal-note"><i class="bi bi-hourglass-split"></i> {{ __("So'rovingiz ko'rib chiqilmoqda. Admin pulni o'tkazgach, bu yerda «To'landi» deb ko'rinadi.") }}</div>
            @elseif ($withdrawable <= 0)
                <div class="wal-note"><i class="bi bi-info-circle"></i> {{ __("Hozircha yechib olinadigan daromad yo'q. Sotuvlardan tushgan pul shu yerda chiqadi.") }}</div>
            @else
                <form action="{{ route('teacher-wallet.payout-requests.store') }}" method="POST" class="wal-payout-form">
                    @csrf
                    <div>
                        <label for="payout_amount" class="wal-label">{{ __("Summa (so'm)") }}</label>
                        <input type="number" id="payout_amount" name="payout_amount" min="1" max="{{ $withdrawable }}" step="1"
                            class="wal-input" value="{{ old('payout_amount', $withdrawable) }}" required>
                        @error('payout_amount', 'payoutRequest')
                            <div class="wal-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="card_number" class="wal-label">{{ __('Karta raqami') }}</label>
                        <input type="text" id="card_number" name="card_number" inputmode="numeric" autocomplete="cc-number" maxlength="19"
                            class="wal-input" placeholder="8600 0000 0000 0000" value="{{ old('card_number') }}" required>
                        @error('card_number', 'payoutRequest')
                            <div class="wal-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="card_holder" class="wal-label">{{ __('Karta egasi') }}</label>
                        <input type="text" id="card_holder" name="card_holder" maxlength="120" autocomplete="cc-name"
                            class="wal-input" placeholder="{{ __('Ism familiya') }}" value="{{ old('card_holder', auth()->user()->name) }}" required>
                        @error('card_holder', 'payoutRequest')
                            <div class="wal-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="wal-btn"><i class="bi bi-send"></i> {{ __("So'rov yuborish") }}</button>
                </form>
                <div class="wal-hint">{{ __("Eng ko'pi bilan :max so'm. Karta raqami shifrlangan holda saqlanadi va faqat adminga ko'rinadi.", ['max' => number_format($withdrawable, 0, '.', ' ')]) }}</div>
            @endif

            @if ($payoutRequests->isNotEmpty())
                <div class="table-wrap" style="margin-top:16px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __('Sana') }}</th>
                                <th>{{ __('Summa') }}</th>
                                <th>{{ __('Karta') }}</th>
                                <th>{{ __('Holat') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payoutRequests as $payoutRequest)
                                <tr>
                                    <td class="cell-muted">{{ $payoutRequest->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="cell-strong">{{ __(":amount so'm", ['amount' => number_format($payoutRequest->amount, 0, '.', ' ')]) }}</td>
                                    <td class="cell-muted">{{ $payoutRequest->maskedCard() }}</td>
                                    <td>
                                        <span class="wal-status is-{{ $payoutRequest->status }}">{{ __(\App\Models\PayoutRequest::STATUS_LABELS[$payoutRequest->status] ?? $payoutRequest->status) }}</span>
                                        @if ($payoutRequest->admin_note)
                                            <div class="cell-muted" style="font-size:.76rem;margin-top:3px;">{{ $payoutRequest->admin_note }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card fade-up" style="animation-delay:.1s;margin-bottom:18px;">
            <div class="wal-card-title"><i class="bi bi-graph-up-arrow"></i> {{ __('Sotuvlar') }}</div>

            @if ($earnings->isEmpty())
                <div class="wal-empty">{{ __("Hozircha sotuvlar yo'q.") }}</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __('Sana') }}</th>
                                <th>{{ __("O'quvchi") }}</th>
                                <th>{{ __('Material') }}</th>
                                <th>{{ __('Narxi') }}</th>
                                <th>{{ __('Ushlab qolindi') }}</th>
                                <th>{{ __('Hisobingizga') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($earnings as $earning)
                                <tr>
                                    <td class="cell-muted">{{ $earning->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="cell-strong">{{ $earning->buyer?->name ?? "O'chirilgan foydalanuvchi" }}</td>
                                    <td>
                                        <span class="cell-muted">{{ $typeLabels[$earning->purchasable_type] ?? class_basename($earning->purchasable_type) }}:</span>
                                        {{ $earning->purchasable instanceof \App\Models\User ? 'Oylik obuna' : ($earning->purchasable->title ?? '—') }}
                                    </td>
                                    <td>{{ __(":amount so'm", ['amount' => number_format($earning->price, 0, '.', ' ')]) }}</td>
                                    <td class="cell-muted">{{ __(":amount so'm", ['amount' => number_format($earning->price - $earning->amount, 0, '.', ' ')]) }}</td>
                                    <td class="cell-strong" style="color:var(--mint);">+{{ __(":amount so'm", ['amount' => number_format($earning->amount, 0, '.', ' ')]) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $earnings->links() }}
            @endif
        </div>

        <div class="card fade-up" style="animation-delay:.12s;">
            <div class="wal-card-title"><i class="bi bi-cash-coin"></i> {{ __('Sizga berilgan pullar') }}</div>

            @if ($payouts->isEmpty())
                <div class="wal-empty">{{ __('Hozircha pul berilmagan.') }}</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __('Sana') }}</th>
                                <th>{{ __('Summa') }}</th>
                                <th>{{ __('Izoh') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payouts as $payout)
                                <tr>
                                    <td class="cell-muted">{{ $payout->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="cell-strong">{{ __(":amount so'm", ['amount' => number_format($payout->amount, 0, '.', ' ')]) }}</td>
                                    <td>{{ $payout->note ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <style>
        .wal-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .wal-card-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .wal-card-title i {
            color: var(--primary);
        }

        .wal-balance {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 16px;
        }

        .wal-balance span {
            font-size: 1rem;
            color: var(--muted);
        }

        .wal-label {
            font-size: .8rem;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 6px;
            display: block;
        }

        .wal-input-row {
            display: flex;
            gap: 10px;
        }

        .wal-input {
            flex: 1;
            min-width: 0;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1.5px solid var(--line);
            background: var(--bg-soft);
            color: var(--text);
            font-weight: 700;
        }

        .wal-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .wal-btn {
            border: none;
            border-radius: 12px;
            padding: 11px 18px;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            white-space: nowrap;
        }

        .wal-hint,
        .wal-error {
            font-size: .78rem;
            margin-top: 8px;
            color: var(--muted);
        }

        .wal-hint a {
            color: var(--primary);
            font-weight: 700;
        }

        .wal-error {
            color: var(--coral);
        }

        .wal-steps {
            margin: 0;
            padding-left: 20px;
            font-size: .88rem;
            line-height: 1.6;
        }

        .wal-steps li+li {
            margin-top: 6px;
        }

        .wal-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .wal-stat {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 16px 18px;
        }

        .wal-stat-num {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
        }

        .wal-stat-lbl {
            font-size: .78rem;
            color: var(--muted);
        }

        .wal-empty {
            color: var(--muted);
            font-size: .88rem;
            padding: 10px 0;
        }

        .wal-alert {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .88rem;
            font-weight: 600;
        }

        .wal-alert-success {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .wal-alert-error {
            background: var(--bg-soft);
            color: var(--coral);
        }

        .wal-payout-form {
            display: grid;
            grid-template-columns: 1fr 1.4fr 1.4fr auto;
            gap: 12px;
            align-items: end;
        }

        .wal-payout-form .wal-input {
            width: 100%;
        }

        .wal-note {
            display: flex;
            gap: 8px;
            align-items: center;
            padding: 12px 14px;
            border-radius: 12px;
            background: var(--amber-soft);
            font-size: .86rem;
        }

        .wal-note i {
            color: var(--amber);
        }

        .wal-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: .74rem;
            font-weight: 700;
            color: var(--amber);
            background: var(--amber-soft);
        }

        .wal-status.is-paid {
            color: var(--mint);
            background: var(--mint-soft);
        }

        .wal-status.is-rejected {
            color: var(--coral);
            background: var(--coral-soft);
        }

        @media (max-width: 900px) {
            .wal-payout-form {
                grid-template-columns: 1fr;
            }


            .wal-grid,
            .wal-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
