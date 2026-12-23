@extends('layouts.teacher')

@section('title', __('Testlarim'))

@section('content')
    <div class="page">

        <div class="page-head fade-up">
            <div>
                <h1>{{ __('Testlarim') }}</h1>
                <p class="page-sub">{{ __('Mavzu, DTM, sertifikat va til imtihoni testlarini shu yerdan yarating hamda boshqaring.') }}</p>
            </div>
        </div>

        @include('layouts.partials.ai-coming-soon', [
            'aiTitle' => __("SI bilan test tuzish"),
            'aiText' => __("Mavzu matni, PDF yoki kitobni yuklang — sun'iy intellekt bir necha soniyada test savollari va javob variantlarini tayyorlaydi. Siz faqat tekshirib, tasdiqlaysiz."),
            'aiFeatures' => [__("Mavzudan avtomatik savollar"), __("DTM va sertifikat formatida"), __("Har bir javobga izoh")],
            'aiFeature' => 'tests',
            'aiActionUrl' => (auth()->user()?->canUseAi() ?? false) ? route('teacher-ai.tests.create') : null,
            'aiLiveText' => __("Mavzu matni yoki mavzu nomini yozing — SI savollar, javob variantlari va izohlarni tuzadi. Tekshirib, \"Testlarim\"ga saqlaysiz."),
        ])

        {{-- ========================================================= --}}
        {{-- TAB TUGMALARI --}}
        {{-- ========================================================= --}}
        <div class="test-tabs fade-up" style="animation-delay:.04s;">
            <button type="button" class="test-tab active" data-tab="topic"><i class="bi bi-bookmark"></i> {{ __('Mavzu testi') }}</button>
            <button type="button" class="test-tab" data-tab="dtm"><i class="bi bi-mortarboard"></i> {{ __('DTM testi') }}</button>
            <button type="button" class="test-tab" data-tab="sertifikat"><i class="bi bi-patch-check"></i> {{ __('Sertifikat testi') }}</button>
            <button type="button" class="test-tab" data-tab="language_exam"><i class="bi bi-translate"></i> {{ __('Til imtihoni') }}</button>
        </div>

        @include('tests.partials.create-forms')
    </div>

    @include('tests.partials.my-tests-list')

    @include('tests.partials.edit-modals')

    @include('tests.partials.builder-templates')

    <link rel="stylesheet" href="{{ asset('css/pages/tests-index.css') }}?v={{ @filemtime(public_path('css/pages/tests-index.css')) }}">

    <script src="{{ asset('js/pages/tests-index.js') }}?v={{ @filemtime(public_path('js/pages/tests-index.js')) }}"></script>

    <script>
        // ============================================================
        // FLASH XABARLAR
        // ============================================================
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast-msg toast-${type}`;
            toast.innerHTML =
                `<i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'}"></i> <span>${message}</span>`;
            document.body.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Server bir so'rovda cheklangan sondagi faylni qabul qiladi (php.ini: max_file_uploads)
        // va umumiy hajmni ham cheklaydi (post_max_size). Oshib ketsa, ortiqcha rasmlar jimgina
        // yo'qolardi — shuning uchun saqlashdan oldin tekshiramiz.
        (() => {
            const maxFiles = {{ (int) ini_get('max_file_uploads') ?: 20 }};
            const maxPostBytes = {{ (function () {
                $value = trim((string) ini_get('post_max_size'));
                $number = (int) $value;

                return match (strtoupper(substr($value, -1))) {
                    'G' => $number * 1024 ** 3,
                    'M' => $number * 1024 ** 2,
                    'K' => $number * 1024,
                    default => $number ?: 8 * 1024 ** 2,
                };
            })() }};

            document.querySelectorAll('form.qb-form').forEach(form => {
                form.addEventListener('submit', (event) => {
                    const files = [...form.querySelectorAll('.qb-image-input')]
                        .map(input => input.files[0])
                        .filter(Boolean);
                    const totalBytes = files.reduce((sum, file) => sum + file.size, 0);

                    if (files.length > maxFiles) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        showToast(`Bir saqlashda ko'pi bilan ${maxFiles} ta yangi rasm yuklash mumkin (hozir ${files.length} ta). Avval saqlab, qolganlarini tahrirlashda qo'shing.`, 'error');
                    } else if (totalBytes > maxPostBytes - 1024 * 1024) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        showToast("Rasmlarning umumiy hajmi juda katta. Bir qismini saqlab, qolganlarini tahrirlashda qo'shing.", 'error');
                    }
                }, true);
            });
        })();

        document.addEventListener('DOMContentLoaded', () => {
            let delay = 0;

            @if (session('success'))
                setTimeout(() => showToast(@json(session('success')), 'success'), delay);
                delay += 400;
            @endif

            @if (session('error'))
                setTimeout(() => showToast(@json(session('error')), 'error'), delay);
                delay += 400;
            @endif

            @if ($errors->any())
                setTimeout(() => showToast(@json($errors->first()), 'error'), delay);
            @endif
        });
    </script>
    <script>
        // Fan / bo'lim / tur tanlanishi bilan ro'yxat darhol filtrlanadi; fan
        // almashsa boshqa fanning bo'limi tanlangan bo'lib qolmasin.
        document.querySelectorAll('[data-tests-filter] select').forEach(function(select) {
            select.addEventListener('change', function() {
                if (select.name === 'science_id') {
                    select.form.querySelector('[name="section_id"]').value = '';
                }
                select.form.submit();
            });
        });
    </script>
@endsection
