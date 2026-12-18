{{-- Ijtimoiy tarmoq havolalari va ulardan kirganlar. $platforms: TrafficReportService::platforms(), $periodLabel: davr nomi. --}}
<div class="card fade-up" id="platformalar" style="margin-bottom:18px;">
    <div class="card-title">Qaysi platformadan nechta odam kirdi <span class="card-sub-text">· {{ $periodLabel }}</span></div>
    <p class="card-sub-text" style="margin:4px 0 14px;">Har bir havolani o'z platformasiga qo'ying. Bir odam bir necha marta kirsa ham bitta sanaladi. "Butun davr" — boshidan beri kirgan odamlar.</p>
    <table class="data-table">
        <thead>
            <tr>
                <th>Platforma</th><th>Havola</th><th>Odamlar</th><th>Kirishlar</th>
                <th>Ro'yxatdan o'tgan</th><th>Butun davr</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($platforms as $row)
                <tr>
                    <td data-label="Platforma"><i class="bi {{ ['instagram' => 'bi-instagram', 'telegram' => 'bi-telegram', 'youtube' => 'bi-youtube'][$row['platform']] ?? 'bi-share' }}"></i> <b>{{ $row['name'] }}</b></td>
                    <td data-label="Havola">
                        <button type="button" class="platform-link" data-copy-link="{{ route('platform-link', $row['platform']) }}" title="Nusxalash">
                            <span>{{ preg_replace('#^https?://#', '', route('platform-link', $row['platform'])) }}</span> <i class="bi bi-clipboard"></i>
                        </button>
                    </td>
                    <td data-label="Odamlar"><b>{{ number_format($row['people'], 0, '.', ' ') }}</b></td>
                    <td data-label="Kirishlar">{{ number_format($row['clicks'], 0, '.', ' ') }}</td>
                    <td data-label="Ro'yxatdan o'tgan">{{ number_format($row['registered'], 0, '.', ' ') }}</td>
                    <td data-label="Butun davr">{{ number_format($row['people_total'], 0, '.', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
    .platform-link { border: 1px solid var(--line); background: transparent; color: var(--primary); border-radius: 8px; padding: 5px 10px; font-size: .82rem; font-weight: 600; max-width: 100%; white-space: nowrap; }
    @media (max-width: 420px) { .platform-link { padding: 4px 7px; font-size: .76rem; } }
    .platform-link:hover { background: var(--primary-soft); }
</style>
<script>
    document.querySelectorAll('[data-copy-link]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!navigator.clipboard) {
                window.prompt('Havolani nusxalang:', button.dataset.copyLink);
                return;
            }
            navigator.clipboard.writeText(button.dataset.copyLink).then(function () {
                const icon = button.querySelector('i');
                icon.className = 'bi bi-check-lg';
                setTimeout(function () { icon.className = 'bi bi-clipboard'; }, 1500);
            });
        });
    });
</script>
