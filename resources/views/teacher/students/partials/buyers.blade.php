{{-- "O'quvchilarim" → "Sotib olganlar": material yoki obuna sotib olgan o'quvchilar. --}}
@if ($buyers->isEmpty())
    <div class="students-empty fade-up">
        <div class="students-empty-icon"><i class="bi bi-bag"></i></div>
        <div class="students-empty-title">{{ __('Hozircha xaridor yo\'q') }}</div>
        <div class="students-empty-sub">{{ __("O'quvchilar pullik bo'lim, kitob, test yoki obunangizni sotib olishi bilan shu yerda ko'rinadi.") }}</div>
    </div>
@else
    <div class="students-list">
        @foreach ($buyers as $index => $row)
            @php($student = $row['student'])
            <div class="student-card fade-up" style="animation-delay:{{ min($index * 0.05, 0.3) }}s;">
                <div class="student-head" data-toggle-attempts>
                    <div class="student-avatar">{{ $student?->initials() ?? '?' }}</div>
                    <div class="student-info">
                        <div class="student-name">
                            {{ $student->name ?? __("O'chirilgan foydalanuvchi") }}
                            @if ($row['is_subscriber'])
                                <span class="buyer-badge"><i class="bi bi-star-fill"></i> {{ __('Obunachi') }}</span>
                            @endif
                        </div>
                        <div class="student-email">{{ $student?->email }}</div>
                    </div>
                    <div class="student-stats">
                        <div class="student-stat">
                            <div class="student-stat-num">{{ $row['purchases_count'] }}</div>
                            <div class="student-stat-lbl">{{ __('xarid') }}</div>
                        </div>
                        <div class="student-stat">
                            <div class="student-stat-num">{{ number_format($row['total_price'], 0, '.', ' ') }}</div>
                            <div class="student-stat-lbl">{{ __("so'm") }}</div>
                        </div>
                    </div>
                    <button type="button" class="toggle-btn" aria-label="{{ __('Xaridlarni ko\'rsatish') }}">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
                <div class="student-attempts">
                    @foreach ($row['sales'] as $sale)
                        <div class="attempt-row">
                            <span class="attempt-type">{{ $typeLabels[$sale->purchasable_type] ?? '' }}</span>
                            <div class="attempt-title">
                                {{ $sale->purchasable instanceof \App\Models\User ? __('Oylik obuna') : ($sale->purchasable->title ?? '—') }}
                            </div>
                            <div class="attempt-score">{{ __(":amount so'm", ['amount' => number_format($sale->price, 0, '.', ' ')]) }}</div>
                            <div class="attempt-date">{{ $sale->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    {{ $buyers->appends(['tab' => 'xaridorlar'])->links() }}
@endif

@once
    <style>
        .buyer-badge { display: inline-flex; align-items: center; gap: 4px; margin-left: 6px; padding: 2px 8px; border-radius: 999px; font-size: .68rem; font-weight: 800; background: rgba(242, 169, 59, .16); color: #D98A10; vertical-align: middle; }
    </style>
@endonce
