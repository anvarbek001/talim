@extends('layouts.teacher')

@section('title', __('Video dars joylash'))

@section('content')
    <div class="page lessons-page">
        <div class="page-head fade-up">
            <div>
                <div class="page-eyebrow"><i class="bi bi-camera-video"></i> {{ __('Video darslar') }}</div>
                <h1>{{ __('Video dars joylash') }}</h1>
                <p class="page-sub">{{ __("Mavzuni tanlang va YouTube'dagi videongizni biriktiring. O'quvchilar uni mavzu bo'yicha ko'radi.") }}</p>
            </div>
            <div class="head-actions">
                <a href="{{ route('topics.index') }}" class="head-link"><i class="bi bi-diagram-3"></i> {{ __("Bo'lim va mavzular") }}</a>
                <a href="{{ route('lessons.mine') }}" class="head-link"><i class="bi bi-collection-play"></i> {{ __('Mening darslarim') }}</a>
            </div>
        </div>

        <div class="lessons-layout">
            <div class="lessons-layout-main">
        {{-- ========================================================= --}}
        {{-- FORM 2 — VIDEO DARS VA KITOB YUKLASH --}}
        {{-- ========================================================= --}}
        <form action="{{ route('lessons.store') }}" method="POST" enctype="multipart/form-data" class="card fade-up lesson-form"
            style="animation-delay:.05s;" id="lessonForm">
            @csrf

            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-camera-video"></i></div>
                <div>
                    <div class="card-title">{{ __('Video dars joylash') }}</div>
                    <div class="card-sub-text">{{ __("Mavzuni tanlang, YouTube havolasini qo'shing va kerak bo'lsa kitob/qo'llanma biriktiring") }}</div>
                </div>
            </div>

            <div class="field mb-20">
                <label class="field-label" for="lessonTopic">{{ __('Mavzu') }}</label>
                @if ($topics->count())
                    @include('layouts.partials.topic-picker', ['selectId' => 'lessonTopic'])
                    <div class="field-hint">
                        <i class="bi bi-info-circle"></i>
                        {{ __("Mavzular fan · sinf · bo'lim bo'yicha guruhlangan. Narx bo'limga bog'liq —") }}
                        <a href="{{ route('topics.index') }}">{{ __('"Bo\'lim va mavzular"') }}</a> {{ __("sahifasidan o'zgartiriladi.") }}
                    </div>
                    @error('topic_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                @else
                    <div class="empty-hint">
                        <i class="bi bi-info-circle"></i>
                        {{ __("Hali mavzu yo'q —") }} <a href="{{ route('topics.index') }}">{{ __("avval bo'lim va mavzu yarating") }}</a>
                    </div>
                @endif
            </div>

            <div class="upload-grid">
                <div class="upload-col">
                    <div class="field-label mb-8">{{ __('Video darslar') }} <span class="optional-tag">{{ __("bir nechtasini qo'shish mumkin") }}</span></div>

                    <div id="videoRows"></div>

                    <button type="button" class="btn-ghost" id="addVideoRowBtn">
                        <i class="bi bi-plus-lg"></i> {{ __("Video qo'shish") }}
                    </button>

                    @error('videos')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="upload-col">
                    <div class="field-label mb-8">{{ __("Kitob / qo'llanma") }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                    <label class="dropzone dropzone-alt" id="bookDropzone" for="bookInput">
                        <div class="dropzone-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                        <div class="dropzone-text">{{ __('Fayllarni tashlang yoki') }} <span>{{ __('tanlash uchun bosing') }}</span></div>
                        <div class="dropzone-hint">{{ __('PDF, DOC, DOCX, PPTX — bir nechta fayl') }}</div>
                        <input type="file" name="lesson_files[]" id="bookInput" accept=".pdf,.doc,.docx,.ppt,.pptx"
                            multiple hidden>
                    </label>
                    <div class="file-list" id="bookFileList"></div>
                </div>
            </div>

            {{-- Har bir video qatori shu shablondan klonlanadi --}}
            <template id="videoRowTemplate">
                <div class="video-row" data-video-row>
                    <div class="video-row-head">
                        <input type="text" name="video_titles[]" class="text-control video-title-input"
                            placeholder="{{ __('Video nomi (masalan: 1-qism kirish)') }}">
                        <button type="button" class="btn-icon-remove" data-remove-video-row title="{{ __("O'chirish") }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                    {{--
                        VAQTINCHA O'CHIRILGAN — fayl yuklab, YouTube'ga
                        avtomatik joylash (queue orqali) hozircha ishlatilmaydi,
                        faqat tayyor YouTube havolasi qabul qilinadi. Qayta
                        yoqish uchun: shu izohni va pastdagi mos JS blokini
                        (data-video-source-toggle bilan bog'liq qism) oching,
                        video-url-panel'ga qo'yilgan "display:none o'rniga
                        hech narsa" holatini avvalgi (style="display:none;")
                        holatiga qaytaring.

                    <div class="mode-toggle video-source-toggle" data-video-source-toggle>
                        <button type="button" class="mode-btn active" data-source-mode="file">
                            <i class="bi bi-upload"></i> Fayl yuklash
                        </button>
                        <button type="button" class="mode-btn" data-source-mode="url">
                            <i class="bi bi-youtube"></i> YouTube havola
                        </button>
                    </div>

                    <div data-video-file-panel>
                        <label class="dropzone" data-video-dropzone>
                            <div class="dropzone-icon"><i class="bi bi-camera-reels"></i></div>
                            <div class="dropzone-text">Videoni shu yerga tashlang yoki <span>tanlash uchun bosing</span></div>
                            <div class="dropzone-hint">MP4, MOV — maksimal 1 GB</div>
                            <input type="file" name="videos[]" accept="video/*" hidden data-video-input>
                        </label>
                        <div class="file-list" data-video-file-list></div>
                    </div>
                    --}}

                    <div class="field video-url-panel" data-video-url-panel>
                        <input type="url" name="video_urls[]" class="text-control" data-video-url-input
                            placeholder="{{ __('https://www.youtube.com/watch?v=...') }}">
                        <div class="field-hint">
                            <i class="bi bi-youtube"></i> {{ __('YouTube havolasi — video qayta yuklanmaydi, faqat biriktiriladi.') }}
                        </div>
                    </div>
                </div>
            </template>

            <div class="form-actions">
                <button type="button" class="btn-ghost" onclick="history.back()">{{ __('Bekor qilish') }}</button>
                <button type="submit" class="btn-primary" id="submitBtn">
                    <i class="bi bi-cloud-upload"></i> {{ __('Darsni joylash') }}
                </button>
            </div>
        </form>
            </div>

            <aside class="lessons-layout-side fade-up">
                <div class="side-card">
                    <div class="side-card-title"><i class="bi bi-list-ol"></i> {{ __('3 qadamda') }}</div>
                    <ol class="side-steps">
                        <li><b>{{ __('Mavzuni tanlang.') }}</b> {{ __("Ro'yxatda yo'q bo'lsa —") }} <a href="{{ route('topics.index') }}">{{ __("bo'lim va mavzu yarating") }}</a>.</li>
                        <li><b>{{ __("YouTube havolasini qo'shing.") }}</b> {{ __('Bir mavzuga bir nechta video biriktirish mumkin.') }}</li>
                        <li><b>{{ __("Kitob yoki qo'llanma") }}</b> {{ __('(PDF, DOCX, PPTX) — ixtiyoriy.') }}</li>
                    </ol>
                </div>

                <div class="side-card side-card-warning">
                    <div class="side-card-title"><i class="bi bi-exclamation-triangle"></i> {{ __('YouTube sozlamasi') }}</div>
                    <p>{{ __('Video') }} <b>{{ __('Public') }}</b> {{ __('yoki') }} <b>{{ __('Unlisted') }}</b> {{ __("bo'lishi shart.") }} <b>{{ __('Private') }}</b> {{ __("videoni o'quvchilar ko'ra olmaydi.") }}</p>
                    <p><strong>{{ __('Tavsiya:') }}</strong> <b>{{ __('Unlisted') }}</b> {{ __("— video YouTube qidiruvida chiqmaydi, faqat DarsQil orqali ko'rinadi.") }}</p>
                    <a href="https://claude.ai/code/artifact/e55c5b5e-8e23-475f-b2f7-a427c7603d8c" target="_blank" rel="noopener">{{ __("Qadamma-qadam yo'riqnoma") }} <i class="bi bi-box-arrow-up-right"></i></a>
                </div>
            </aside>
        </div>
    </div>

    @include('lessons.partials.styles')

    <style>
        .page-eyebrow { display: inline-flex; align-items: center; gap: 6px; font-size: .72rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: var(--primary); margin-bottom: 4px; }
        .lessons-page .page-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 14px; flex-wrap: wrap; }
        .head-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .head-link { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 12px; border: 1px solid var(--line); background: var(--card); color: var(--text); font-weight: 700; font-size: .84rem; text-decoration: none; transition: .2s; white-space: nowrap; }
        .head-link:hover { border-color: var(--primary); color: var(--primary); }

        .lessons-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 20px; align-items: start; }
        .lessons-layout .card { margin-bottom: 0; }
        .lessons-layout-side { position: sticky; top: 88px; display: grid; gap: 14px; }
        .side-card { padding: 18px; border-radius: 16px; background: var(--card); border: 1px solid var(--line); font-size: .84rem; line-height: 1.55; }
        .side-card-title { display: flex; align-items: center; gap: 8px; font-weight: 800; margin-bottom: 10px; }
        .side-card-title i { color: var(--primary); }
        .side-card p { margin: 0 0 8px; color: var(--muted); }
        .side-card a { font-weight: 700; color: var(--primary); text-decoration: none; }
        .side-steps { margin: 0; padding-left: 18px; display: grid; gap: 8px; color: var(--muted); }
        .side-steps b { color: var(--text); }
        .side-card-warning { border-color: rgba(242, 169, 59, .45); background: linear-gradient(var(--card), var(--card)), var(--card); }
        .side-card-warning .side-card-title i { color: #E08A00; }

        .lesson-form .video-row { transition: border-color .2s; }
        .lesson-form .video-row:focus-within { border-color: var(--primary); }
        .lesson-form select optgroup { font-weight: 800; color: var(--muted); }
        .lesson-form select option { color: var(--text); }

        @media (max-width: 1100px) {
            .lessons-layout { grid-template-columns: 1fr; }
            .lessons-layout-side { position: static; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .lessons-layout-side { grid-template-columns: 1fr; }
            .head-actions, .head-link { width: 100%; }
            .head-link { justify-content: center; }
        }
    </style>

    @include('lessons.partials.toast')

    <script>
        (function() {
            function humanSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            function setupDropzone(dropzone, input, list, multiple, iconClass) {
                let dt = new DataTransfer();

                function render() {
                    list.innerHTML = '';
                    Array.from(input.files).forEach((file, idx) => {
                        list.insertAdjacentHTML('beforeend', `
          <div class="file-chip">
            <i class="bi ${iconClass} file-icon"></i>
            <span class="file-name">${file.name}</span>
            <span class="file-size">${humanSize(file.size)}</span>
            <i class="bi bi-x-lg remove-file" data-idx="${idx}"></i>
          </div>
        `);
                    });
                    list.querySelectorAll('.remove-file').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const idx = parseInt(btn.dataset.idx, 10);
                            dt = new DataTransfer();
                            Array.from(input.files).forEach((f, i) => {
                                if (i !== idx) dt.items.add(f);
                            });
                            input.files = dt.files;
                            render();
                        });
                    });
                }

                function addFiles(fileList) {
                    if (!multiple) dt = new DataTransfer();
                    Array.from(fileList).forEach(f => dt.items.add(f));
                    input.files = dt.files;
                    render();
                }

                input.addEventListener('change', () => addFiles(input.files));

                ['dragover', 'dragenter'].forEach(evt => {
                    dropzone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        dropzone.classList.add('drag-over');
                    });
                });
                ['dragleave', 'drop'].forEach(evt => {
                    dropzone.addEventListener(evt, (e) => {
                        e.preventDefault();
                        dropzone.classList.remove('drag-over');
                    });
                });
                dropzone.addEventListener('drop', (e) => {
                    if (e.dataTransfer.files.length) addFiles(e.dataTransfer.files);
                });

                return {
                    reset() {
                        dt = new DataTransfer();
                        input.files = dt.files;
                        render();
                    }
                };
            }

            setupDropzone(
                document.getElementById('bookDropzone'),
                document.getElementById('bookInput'),
                document.getElementById('bookFileList'),
                true, 'bi-file-earmark-pdf'
            );

            // Video darslar — "+ Video qo'shish" har safar shablondan yangi
            // qator klonlaydi (o'z nomi + fayl tanlagichi bilan).
            const videoRowsContainer = document.getElementById('videoRows');
            const videoRowTemplate = document.getElementById('videoRowTemplate');

            function addVideoRow() {
                const fragment = videoRowTemplate.content.cloneNode(true);
                const row = fragment.querySelector('[data-video-row]');
                const dropzone = fragment.querySelector('[data-video-dropzone]');
                const input = fragment.querySelector('[data-video-input]');
                const list = fragment.querySelector('[data-video-file-list]');
                const sourceToggle = fragment.querySelector('[data-video-source-toggle]');
                const filePanel = fragment.querySelector('[data-video-file-panel]');
                const urlPanel = fragment.querySelector('[data-video-url-panel]');
                const urlInput = fragment.querySelector('[data-video-url-input]');

                videoRowsContainer.appendChild(fragment);

                // "Fayl yuklash" rejimi (dropzone/toggle) blade'da vaqtincha
                // izohga olingan — shu elementlar hozircha yo'q, shuning
                // uchun mavjud bo'lgandagina sozlaymiz (qayta yoqilganda
                // ushbu tekshiruvlarsiz ham ishlayveradi).
                let dzApi = null;
                if (dropzone && input && list) {
                    dzApi = setupDropzone(dropzone, input, list, false, 'bi-camera-reels');
                }

                row.querySelector('[data-remove-video-row]').addEventListener('click', () => row.remove());

                // Har bir video qatori "Fayl yuklash" yoki "YouTube havola"
                // rejimlaridan birida bo'ladi — o'tishda ikkinchi rejimning
                // qiymati tozalanadi, shu bilan ikkalasi bir vaqtda yuborilmaydi.
                if (sourceToggle) {
                    sourceToggle.addEventListener('click', (e) => {
                        const btn = e.target.closest('.mode-btn');
                        if (!btn) return;
                        const mode = btn.dataset.sourceMode;

                        sourceToggle.querySelectorAll('.mode-btn').forEach(b => b.classList.toggle('active', b === btn));

                        if (mode === 'url') {
                            filePanel.style.display = 'none';
                            urlPanel.style.display = '';
                            dzApi?.reset();
                        } else {
                            filePanel.style.display = '';
                            urlPanel.style.display = 'none';
                            urlInput.value = '';
                        }
                    });
                }
            }

            document.getElementById('addVideoRowBtn').addEventListener('click', addVideoRow);

            addVideoRow(); // boshida bitta bo'sh qator ko'rsatiladi

            document.getElementById('lessonForm').addEventListener('submit', function() {
                const btn = document.getElementById('submitBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Yuklanmoqda...';
            });
        })();
    </script>
@endsection
