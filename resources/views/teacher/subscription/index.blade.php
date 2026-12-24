@extends('layouts.teacher')

@section('title', __('Obuna'))

@section('content')
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Obuna') }}</h1>
                <p class="page-sub">{{ __("O'quvchilar sizga oylik obuna bo'lib, barcha pullik bo'lim va kitoblaringizni bitta to'lov bilan ocha oladi.") }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="sub-alert sub-alert-success fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="sub-alert sub-alert-warning fade-up"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('warning') }}</div>
        @elseif ($sectionsCount + $booksCount === 0)
            <div class="sub-alert sub-alert-warning fade-up">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ __("Sizda hozircha pullik bo'lim yoki kitob yo'q — bepul materiallar hammaga ochiq, shuning uchun obuna o'quvchiga qo'shimcha hech narsa ochmaydi. Obunani yoqishdan oldin bo'lim yoki kitobga narx qo'ying.") }}
            </div>
        @endif

        <div class="sub-grid">
            <div class="card fade-up sub-price-card">
                <div class="sub-card-title"><i class="bi bi-tag-fill"></i> {{ __('Oylik obuna narxi') }}</div>

                <div class="sub-status {{ $teacher->subscription_price > 0 ? 'is-on' : 'is-off' }}">
                    @if ($teacher->subscription_price > 0)
                        <i class="bi bi-broadcast"></i> {{ __('Obuna yoqilgan —') }}
                        <strong>{{ __(":amount so'm / oy", ['amount' => number_format($teacher->subscription_price, 0, '.', ' ')]) }}</strong>
                    @else
                        <i class="bi bi-slash-circle"></i> {{ __("Obuna o'chirilgan — o'quvchilar sizga obuna bo'la olmaydi") }}
                    @endif
                </div>

                <form action="{{ route('teacher-subscription.update') }}" method="POST" class="sub-form">
                    @csrf
                    @method('PUT')
                    <label for="subscription_price" class="sub-label">{{ __("Narx (so'm)") }}</label>
                    <div class="sub-input-row">
                        <input type="number" id="subscription_price" name="subscription_price" min="0" step="1000"
                            class="sub-input" value="{{ old('subscription_price', $teacher->subscription_price) }}" required>
                        <button type="submit" class="sub-btn"><i class="bi bi-check2"></i> {{ __('Saqlash') }}</button>
                    </div>
                    @error('subscription_price')
                        <div class="sub-error">{{ $message }}</div>
                    @enderror
                    <div class="sub-hint">{{ __("Obunani o'chirish uchun") }} <strong>0</strong> {{ __('kiriting.') }}</div>
                </form>
            </div>

            <div class="card fade-up sub-info-card" style="animation-delay:.05s;">
                <div class="sub-card-title"><i class="bi bi-info-circle-fill"></i> {{ __('Obuna qanday ishlaydi?') }}</div>
                <ol class="sub-steps">
                    <li>{{ __('Siz shu yerda oylik narxni belgilaysiz.') }}</li>
                    <li>{{ __("O'quvchi") }} <strong>{{ __('"O\'qituvchilar"') }}</strong> {{ __("bo'limida sizni topib, balansidan to'laydi. Pullik bo'lim yoki kitobingizni ochmoqchi bo'lganda ham obuna taklif qilinadi.") }}</li>
                    <li>{{ __('Obuna') }} <strong>{{ __("o'quvchi tanlagan muddatga (1 oydan :max oygacha)", ['max' => \App\Models\Purchase::MAX_MONTHS]) }}</strong> {{ __("amal qiladi. Shu vaqt ichida o'quvchi sizning") }}
                        <strong>{{ trans_choice(":v1 ta pullik bo'lim", $sectionsCount, ['v1' => $sectionsCount]) }}</strong> {{ __('va') }} <strong>{{ trans_choice(':v1 ta pullik kitobingizni', $booksCount, ['v1' => $booksCount]) }}</strong> {{ __("alohida to'lamasdan ochadi. Bepul materiallar obunasiz ham ochiq.") }}</li>
                    <li>{{ __("Muddat tugagach, o'quvchi obunani qayta sotib oladi.") }}</li>
                </ol>
            </div>
        </div>

        <div class="sub-stats fade-up" style="animation-delay:.08s;">
            <div class="sub-stat">
                <div class="sub-stat-num">{{ $activeCount }}</div>
                <div class="sub-stat-lbl">{{ __('Faol obunachi') }}</div>
            </div>
            <div class="sub-stat">
                <div class="sub-stat-num">{{ number_format($monthlyIncome, 0, '.', ' ') }}</div>
                <div class="sub-stat-lbl">{{ __("Faol obunalar summasi (so'm)") }}</div>
            </div>
            <div class="sub-stat">
                <div class="sub-stat-num">{{ $subscriptions->count() }}</div>
                <div class="sub-stat-lbl">{{ __("Jami obuna bo'lganlar") }}</div>
            </div>
        </div>

        <div class="card fade-up" style="animation-delay:.1s;">
            <div class="sub-card-title"><i class="bi bi-people-fill"></i> {{ __('Obunachilar') }}</div>

            @if ($subscriptions->isEmpty())
                <div class="sub-empty">{{ __("Hozircha obunachilar yo'q.") }}</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __("O'quvchi") }}</th>
                                <th>{{ __("To'lagan") }}</th>
                                <th>{{ __('Amal qilish muddati') }}</th>
                                <th>{{ __('Holat') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subscriptions as $subscription)
                                <tr>
                                    <td>
                                        <div class="cell-strong">{{ $subscription->user?->name ?? "O'chirilgan foydalanuvchi" }}</div>
                                        <div class="cell-muted">{{ $subscription->user?->email }}</div>
                                    </td>
                                    <td>{{ __(":amount so'm", ['amount' => number_format($subscription->price, 0, '.', ' ')]) }}</td>
                                    <td>{{ $subscription->expires_at?->format('d.m.Y') ?? 'Muddatsiz' }}</td>
                                    <td>
                                        @if ($subscription->isActive())
                                            <span class="badge-role">{{ __('Faol') }}</span>
                                        @else
                                            <span class="badge-role pending">{{ __('Tugagan') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <style>
        .sub-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .sub-card-title {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sub-card-title i {
            color: var(--primary);
        }

        .sub-status {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: .88rem;
            margin-bottom: 16px;
        }

        .sub-status.is-on {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .sub-status.is-off {
            background: var(--bg-soft);
            color: var(--muted);
        }

        .sub-label {
            font-size: .8rem;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 6px;
            display: block;
        }

        .sub-input-row {
            display: flex;
            gap: 10px;
        }

        .sub-input {
            flex: 1;
            min-width: 0;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1.5px solid var(--line);
            background: var(--bg-soft);
            color: var(--text);
            font-weight: 700;
        }

        .sub-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .sub-btn {
            border: none;
            border-radius: 12px;
            padding: 11px 18px;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            white-space: nowrap;
        }

        .sub-hint,
        .sub-error {
            font-size: .78rem;
            margin-top: 8px;
            color: var(--muted);
        }

        .sub-error {
            color: var(--coral);
        }

        .sub-steps {
            margin: 0;
            padding-left: 20px;
            font-size: .88rem;
            line-height: 1.6;
        }

        .sub-steps li+li {
            margin-top: 6px;
        }

        .sub-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .sub-stat {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 16px 18px;
        }

        .sub-stat-num {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
        }

        .sub-stat-lbl {
            font-size: .78rem;
            color: var(--muted);
        }

        .sub-empty {
            color: var(--muted);
            font-size: .88rem;
            padding: 10px 0;
        }

        .sub-alert {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: .88rem;
            font-weight: 600;
        }

        .sub-alert-success {
            background: var(--mint-soft);
            color: var(--mint);
        }

        .sub-alert-warning {
            background: rgba(242, 169, 59, .14);
            color: #B86E00;
            border: 1px solid rgba(242, 169, 59, .4);
        }

        [data-theme="dark"] .sub-alert-warning {
            color: #F2A93B;
        }

        @media (max-width: 900px) {

            .sub-grid,
            .sub-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
