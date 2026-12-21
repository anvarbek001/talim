@extends('layouts.student')

@section('title', $lesson->title)

@php
    $videos = $lesson->lessonfiles->filter(fn ($f) => $f->isVideo())->values();
    $videoFile = $videos->first(fn ($f) => $f->embedUrl()) ?? $videos->first();
    $pendingVideo = $videoFile && $videoFile->isPending();
    $bookFiles = $lesson->lessonfiles->filter(fn ($f) => ! $f->isVideo());
    $accent = $lesson->science->color ?? '#6C5CE7';
@endphp

@section('content')
    <div class="page">
        <a href="{{ route('student-lessons.index') }}" class="back-link fade-up">
            <i class="bi bi-arrow-left"></i> {{ __('Darslarga qaytish') }}
        </a>

        <div class="watch-grid">
            <div>
                <div class="card fade-up watch-card" style="animation-delay:.04s;">
                    <div class="watch-video" data-lesson-video style="background:linear-gradient(135deg,{{ $accent }},#9C8CFF);">
                        @if ($videoFile && $videoFile->embedUrl())
                            {{-- Havola sahifa manbasida yozilmaydi — JS sahifa yuklangach
                            /lesson-files/{id}/embed orqali (ruxsat tekshirilgach) so'raydi. --}}
                            <div class="watch-video-placeholder" data-video-loading data-video-id="{{ $videoFile->id }}" data-video-version="{{ substr(md5((string) $videoFile->youtube_id), 0, 8) }}">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                        @elseif ($pendingVideo)
                            <div class="watch-video-placeholder">
                                <i class="bi bi-arrow-repeat"></i>
                                <span>{{ __("Video YouTube'ga yuklanmoqda, biroz kuting...") }}</span>
                            </div>
                        @else
                            <div class="watch-video-placeholder">
                                <i class="bi bi-camera-reels-fill"></i>
                                <span>{{ __('Bu darsda video mavjud emas') }}</span>
                            </div>
                        @endif
                    </div>

                    @if ($videoFile && $videoFile->title && $videos->count() <= 1)
                        <div class="watch-video-title">{{ $videoFile->title }}</div>
                    @endif

                    <div class="watch-body">
                        <div class="watch-head">
                            <h1>{{ $lesson->title }}</h1>
                            <form action="{{ route('student-lessons.save', $lesson) }}" method="POST">
                                @csrf
                                <button type="submit" class="save-btn-lg {{ $isSaved ? 'is-saved' : '' }}">
                                    <i class="bi {{ $isSaved ? 'bi-bookmark-heart-fill' : 'bi-bookmark' }}"></i>
                                    {{ $isSaved ? 'Saqlangan' : "Saqlab qo'yish" }}
                                </button>
                            </form>
                        </div>

                        <div class="lesson-chip-row">
                            <span class="lesson-chip" style="background:{{ $accent }}1A;color:{{ $accent }};">
                                <i class="bi bi-book"></i> {{ $lesson->science->title ?? '—' }}
                            </span>
                            @if ($lesson->grade?->badgeTitle())
                                <span class="lesson-chip lesson-chip-muted">
                                    <i class="bi bi-mortarboard"></i> {{ $lesson->grade->badgeTitle() }}
                                </span>
                            @endif
                            <span class="lesson-chip lesson-chip-muted">
                                <i class="bi bi-collection"></i> {{ $lesson->section->title ?? '—' }}
                            </span>
                            <span class="lesson-chip lesson-chip-muted teacher-chip">
                                <span class="teacher-chip-avatar">
                                    @if ($lesson->user?->avatarUrl())
                                        <img src="{{ $lesson->user->avatarUrl() }}" alt="{{ $lesson->user->name }}">
                                    @else
                                        {{ $lesson->user?->initials() }}
                                    @endif
                                </span>
                                {{ $lesson->user->name ?? "O'qituvchi" }}
                            </span>
                        </div>

                        @if ($lesson->description)
                            <p class="watch-desc">{{ $lesson->description }}</p>
                        @endif

                        @if ($bookFiles->isNotEmpty())
                            <div class="watch-files">
                                <div class="watch-files-title">{{ __("Qo'shimcha materiallar") }}</div>
                                @foreach ($bookFiles as $file)
                                    @php($isPdfFile = str_ends_with(strtolower((string) $file->lesson_file), '.pdf'))
                                    @if ($isPdfFile || ! ($isProtected ?? false))
                                        <a href="#" data-stream-url="{{ route('lesson-files.stream', $file) }}" data-is-pdf="{{ $isPdfFile ? '1' : '0' }}" class="lesson-file-chip js-open-file">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            <span>{{ basename($file->lesson_file) }}</span>
                                        </a>
                                    @else
                                        <span class="lesson-file-chip is-locked" title="{{ __("Pullik darsda faqat PDF fayllar himoyalangan holda ko'rsatiladi") }}">
                                            <i class="bi bi-shield-lock"></i>
                                            <span>{{ basename($file->lesson_file) }}</span>
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                @if ($videos->count() > 1)
                    <div class="card fade-up" style="animation-delay:.06s;margin-bottom:18px;">
                        <div class="card-head">
                            <div class="card-title">{{ __('Bu darsdagi videolar') }}</div>
                        </div>
                        <div class="lesson-video-list">
                            @foreach ($videos as $video)
                                <button type="button"
                                    class="lesson-video-item {{ $video->is($videoFile) ? 'is-active' : '' }}"
                                    data-video-id="{{ $video->id }}"
                                    data-video-status="{{ $video->status }}">
                                    <i class="bi {{ $video->isPending() ? 'bi-arrow-repeat' : ($video->isFailed() ? 'bi-exclamation-triangle-fill' : 'bi-play-circle-fill') }}"></i>
                                    <span>{{ $video->title ?: $lesson->title }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="card fade-up" style="animation-delay:.1s;">
                    <div class="card-head">
                        <div class="card-title">{{ __('Shu mavzudagi boshqa darslar') }}</div>
                    </div>
                    @forelse ($related as $item)
                        <a href="{{ route('student-lessons.show', $item) }}" class="related-row">
                            <div class="related-thumb" style="background:linear-gradient(135deg,{{ $item->science->color ?? '#6C5CE7' }},#9C8CFF);">
                                <i class="bi bi-play-fill"></i>
                            </div>
                            <div>
                                <div class="related-title">{{ $item->title }}</div>
                                <div class="related-sub">{{ $item->science->title ?? '—' }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="related-empty">{{ __("Shu mavzuda boshqa dars yo'q.") }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-weight: 600;
            font-size: .85rem;
            margin-bottom: 16px;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .watch-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width:1100px) {
            .watch-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        .watch-card {
            padding: 0;
            overflow: hidden;
        }

        .watch-video {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #000;
        }

        .video-cover {
            position: absolute;
            z-index: 3;
            background: transparent;
        }

        .video-cover-top {
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
        }

        .video-cover-logo {
            right: 52px;
            bottom: 0;
            width: 110px;
            height: 48px;
        }

        /* Pullik video: YouTube'ning o'z to'liq ekrani o'chirilgan — o'rniga
           butun blok (video + suv belgisi + qora parda) to'liq ekranga chiqadi. */
        .video-fullscreen-btn {
            position: absolute;
            right: 10px;
            top: 10px;
            z-index: 4;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: rgba(0, 0, 0, .55);
            cursor: pointer;
        }

        .watch-video:fullscreen {
            aspect-ratio: auto;
            width: 100vw;
            height: 100vh;
        }

        .watch-video:fullscreen iframe {
            width: 100%;
            height: 100%;
        }

        .video-facade {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            padding: 0;
            cursor: pointer;
            background: #000 center / cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-facade-play {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(0, 0, 0, .65);
            color: #fff;
            font-size: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .15s, background .15s;
        }

        .video-facade:hover .video-facade-play {
            transform: scale(1.08);
            background: #ff0033;
        }

        .watch-video iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .watch-video-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #fff;
            font-size: 2rem;
        }

        .watch-video-placeholder span {
            font-size: .85rem;
            font-weight: 600;
        }

        .watch-body {
            padding: 20px 22px 22px;
        }

        .watch-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 12px;
        }

        .watch-head h1 {
            font-size: 1.3rem;
            margin: 0;
            line-height: 1.35;
        }

        .save-btn-lg {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: var(--bg-soft);
            color: var(--muted);
            font-weight: 700;
            font-size: .84rem;
            transition: .2s;
            white-space: nowrap;
        }

        .save-btn-lg:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .save-btn-lg.is-saved {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: transparent;
        }

        .lesson-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 14px;
        }

        .lesson-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .74rem;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .lesson-chip-muted {
            background: var(--bg-soft);
            color: var(--muted);
        }

        .teacher-chip {
            padding-left: 4px;
        }

        .teacher-chip-avatar {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #9C8CFF);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .6rem;
            font-weight: 700;
            font-family: 'Sora', sans-serif;
            overflow: hidden;
            flex-shrink: 0;
        }

        .teacher-chip-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .watch-desc {
            font-size: .88rem;
            color: var(--text);
            line-height: 1.6;
            margin: 0 0 14px;
        }

        .watch-files {
            padding-top: 14px;
            border-top: 1px solid var(--line);
        }

        .watch-files-title {
            font-size: .78rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 8px;
        }

        .lesson-file-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .84rem;
            font-weight: 600;
            color: var(--text);
            padding: 8px;
            border-radius: 8px;
            transition: .2s;
        }

        .lesson-file-chip:hover {
            background: var(--bg-soft);
            color: var(--primary);
        }

        .lesson-file-chip i {
            color: var(--coral);
        }

        .related-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--line);
        }

        .related-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .related-thumb {
            width: 52px;
            height: 42px;
            border-radius: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .related-title {
            font-size: .84rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .related-sub {
            font-size: .72rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .related-empty {
            font-size: .84rem;
            color: var(--muted);
        }

        .watch-video-title {
            padding: 10px 22px 0;
            font-size: .84rem;
            font-weight: 700;
            color: var(--text);
        }

        .lesson-video-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            max-height: 260px;
            overflow-y: auto;
        }

        .lesson-video-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .82rem;
            font-weight: 600;
            color: var(--muted);
            padding: 8px;
            border-radius: 8px;
            text-align: left;
            transition: .2s;
        }

        .lesson-video-item span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .lesson-video-item:hover {
            background: var(--bg-soft);
            color: var(--primary);
        }

        .lesson-video-item.is-active {
            background: var(--primary-soft, var(--bg-soft));
            color: var(--primary);
        }
    </style>
    <!-- Dars ilovalari uchun sayt ichidagi himoyalangan ko'ruvchi (PDF → canvas) -->
    <div id="file-viewer-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:1200;align-items:center;justify-content:center;">
        <div style="width:90%;height:90%;background:var(--card);border-radius:12px;overflow:hidden;position:relative;display:flex;flex-direction:column;">
            <div style="display:flex;justify-content:flex-end;padding:8px 12px;border-bottom:1px solid var(--line);">
                <button type="button" id="file-viewer-close" class="btn-ghost">{{ __('Yopish ✕') }}</button>
            </div>
            <div id="file-viewer-pages" class="file-viewer-pages"></div>
            <iframe id="file-viewer-iframe" src="" style="display:none;width:100%;flex:1;border:0;" sandbox="allow-same-origin allow-scripts"></iframe>
        </div>
    </div>

    <style>
        .file-viewer-pages { flex: 1; overflow-y: auto; background: #ececec; padding: 12px; }
        .file-viewer-pages canvas { display: block; margin: 0 auto 12px; max-width: 100%; box-shadow: 0 2px 8px rgba(0, 0, 0, .2); pointer-events: none; }
        .file-viewer-pages .pdf-loading { text-align: center; padding: 40px; color: #666; }
        .lesson-file-chip.is-locked { opacity: .6; cursor: not-allowed; }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const fileModal = document.getElementById('file-viewer-modal');
        const filePages = document.getElementById('file-viewer-pages');
        const fileIframe = document.getElementById('file-viewer-iframe');
        let fileRenderToken = 0;

        // PDF baytlari faqat shu ko'ruvchi orqali olinadi (maxsus sarlavha bilan),
        // sahifalar canvas'ga chiziladi — yuklab olish/saqlash tugmasi yo'q.
        async function renderLessonPdf(url) {
            const token = ++fileRenderToken;
            filePages.innerHTML = '<div class="pdf-loading">' + @js(__('Yuklanmoqda...')) + '</div>';

            try {
                const pdf = await pdfjsLib.getDocument({
                    url,
                    withCredentials: true,
                    httpHeaders: { 'X-DarsQil-Viewer': '1' },
                    isEvalSupported: false
                }).promise;

                if (token !== fileRenderToken) return;
                filePages.innerHTML = '';
                const width = Math.min(filePages.clientWidth - 24, 1000);
                const ratio = window.devicePixelRatio || 1;

                for (let i = 1; i <= pdf.numPages; i++) {
                    const page = await pdf.getPage(i);
                    if (token !== fileRenderToken) return;
                    const scale = width / page.getViewport({ scale: 1 }).width;
                    const viewport = page.getViewport({ scale: scale * ratio });
                    const canvas = document.createElement('canvas');
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    canvas.style.width = (viewport.width / ratio) + 'px';
                    filePages.appendChild(canvas);
                    await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
                }
            } catch (e) {
                filePages.innerHTML = '<div class="pdf-loading">' + @js(__("Faylni ochib bo'lmadi.")) + '</div>';
            }
        }

        document.querySelectorAll('.js-open-file').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                const url = el.getAttribute('data-stream-url');
                fileModal.style.display = 'flex';

                if (el.dataset.isPdf === '1') {
                    fileIframe.style.display = 'none';
                    filePages.style.display = 'block';
                    renderLessonPdf(url);
                } else {
                    filePages.style.display = 'none';
                    fileIframe.style.display = 'block';
                    fileIframe.src = url;
                }
            });
        });

        document.getElementById('file-viewer-close').addEventListener('click', function () {
            fileRenderToken++;
            filePages.innerHTML = '';
            fileIframe.src = '';
            fileModal.style.display = 'none';
        });

        window.addEventListener('keydown', function (e) {
            if (fileModal.style.display === 'flex' && (e.ctrlKey || e.metaKey) && ['s', 'p'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }
        }, { passive: false });

        fileModal.addEventListener('contextmenu', function (e) {
            e.preventDefault();
        });
    </script>

    <script>
        // Video havolasi sahifa HTML'ida hech qachon tayyor turmaydi — har
        // safar (sahifa yuklanganda ham, video almashtirilganda ham) shu
        // yerdan /lesson-files/{id}/embed'ga so'rov yuboriladi (ruxsat
        // shu yerda tekshiriladi — qarang: LessonFileController::embed()).
        const embedUrlTemplate = "{{ route('lesson-files.embed', ['lessonFile' => '__ID__']) }}";
        const protectedVideo = @js((bool) ($isProtected ?? false));

        function renderVideoLoading(videoBox) {
            videoBox.innerHTML = `<div class="watch-video-placeholder"><i class="bi bi-arrow-repeat"></i></div>`;
        }

        function renderVideoError(videoBox, message) {
            videoBox.innerHTML = `<div class="watch-video-placeholder">
                <i class="bi bi-exclamation-triangle-fill"></i><span>${message}</span></div>`;
        }

        // Sahifa ochilganda YouTube pleeri yuklanmaydi — faqat muqova (server
        // keshidagi thumbnail) va ▶ tugmasi chiqadi, pleer bosilgandagina yuklanadi.
        const thumbUrlTemplate = "{{ route('lesson-files.thumbnail', ['lessonFile' => '__ID__']) }}";
        const embedCache = {};

        const playLabel = @js(__("Videoni ko'rish: :title", ['title' => $lesson->title]));

        function renderVideoPoster(videoId, version) {
            const videoBox = document.querySelector('[data-lesson-video]');
            if (!videoBox || !videoId) return;

            videoBox.innerHTML = `<button type="button" class="video-facade" data-play-video="${videoId}"
                style="background-image:url('${thumbUrlTemplate.replace('__ID__', videoId)}?v=${version || ''}')">
                <span class="video-facade-play"><i class="bi bi-play-fill"></i></span></button>`;
            videoBox.querySelector('[data-play-video]').setAttribute('aria-label', playLabel);
        }

        async function loadVideo(videoId) {
            const videoBox = document.querySelector('[data-lesson-video]');
            if (!videoBox || !videoId) return;

            renderVideoLoading(videoBox);

            try {
                if (!embedCache[videoId]) {
                    const res = await fetch(embedUrlTemplate.replace('__ID__', videoId), {
                        headers: {
                            Accept: 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error();
                    embedCache[videoId] = (await res.json()).embedUrl;
                }
                // Pullik darsda: nusxa/PiP ruxsati berilmaydi, YouTube sarlavhasi
                // va "YouTube'da ko'rish" havolalari ustiga to'siq qo'yiladi —
                // video sayt ichida qoladi.
                videoBox.innerHTML = protectedVideo
                    ? `<iframe src="${embedCache[videoId]}&autoplay=1&iv_load_policy=3&fs=0"
                        allow="autoplay; encrypted-media"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        <div class="video-cover video-cover-top" aria-hidden="true"></div>
                        <div class="video-cover video-cover-logo" aria-hidden="true"></div>
                        <button type="button" class="video-fullscreen-btn" data-video-fullscreen aria-label="${@js(__("To'liq ekran"))}">
                            <i class="bi bi-arrows-fullscreen"></i></button>`
                    : `<iframe src="${embedCache[videoId]}&autoplay=1" allowfullscreen
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>`;
            } catch (e) {
                renderVideoError(videoBox, "Video yuklab bo'lmadi. Sahifani yangilab ko'ring.");
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const initial = document.querySelector('[data-video-loading]');
            if (initial) renderVideoPoster(initial.dataset.videoId, initial.dataset.videoVersion);
        });

        document.addEventListener('click', function(e) {
            const fullscreenBtn = e.target.closest('[data-video-fullscreen]');
            if (fullscreenBtn) {
                const box = fullscreenBtn.closest('[data-lesson-video]');
                if (document.fullscreenElement) {
                    document.exitFullscreen();
                } else if (box) {
                    (box.requestFullscreen || box.webkitRequestFullscreen).call(box);
                }
                return;
            }

            const poster = e.target.closest('[data-play-video]');
            if (poster) loadVideo(poster.dataset.playVideo);
        });

        // Bitta darsda bir nechta video bo'lsa, ro'yxatdagi videoga bosilganda
        // asosiy pleer o'sha videoga almashadi (sahifa qayta yuklanmaydi).
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.lesson-video-item');
            if (!btn) return;

            const videoBox = document.querySelector('[data-lesson-video]');
            if (!videoBox) return;

            const status = btn.dataset.videoStatus;

            if (status === 'ready') {
                loadVideo(btn.dataset.videoId);
            } else if (status === 'pending') {
                videoBox.innerHTML = `<div class="watch-video-placeholder">
                    <i class="bi bi-arrow-repeat"></i><span>Video YouTube'ga yuklanmoqda, biroz kuting...</span></div>`;
            } else if (status === 'failed') {
                videoBox.innerHTML = `<div class="watch-video-placeholder">
                    <i class="bi bi-exclamation-triangle-fill"></i><span>Video yuklashda xatolik yuz berdi</span></div>`;
            }

            document.querySelectorAll('.lesson-video-item').forEach(el => el.classList.remove('is-active'));
            btn.classList.add('is-active');
        });
    </script>

    @if ($isProtected ?? false)
        @include('layouts.partials.content-guard', ['watermark' => $watermark])
    @endif
@endsection
