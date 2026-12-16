@extends('layouts.student')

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
                            <span class="lesson-chip lesson-chip-muted">
                                <i class="bi bi-mortarboard"></i> {{ $lesson->grade->title ?? '—' }}
                            </span>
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
                                        <a href="#" data-stream-url="{{ route('lesson-files.stream', $file) }}" class="lesson-file-chip js-open-file">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            <span>{{ basename($file->lesson_file) }}</span>
                                        </a>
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
    <!-- In-site viewer modal for lesson attachments -->
    <div id="file-viewer-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:1200;align-items:center;justify-content:center;">
        <div style="width:90%;height:90%;background:var(--card);border-radius:12px;overflow:hidden;position:relative;">
            <button id="file-viewer-close" style="position:absolute;right:12px;top:12px;z-index:5;">{{ __('Yopish ✕') }}</button>
            <iframe id="file-viewer-iframe" src="" style="width:100%;height:100%;border:0;" sandbox="allow-same-origin allow-scripts"></iframe>
        </div>
    </div>

    <script>
        document.querySelectorAll('.js-open-file').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                const url = el.getAttribute('data-stream-url') + '#toolbar=0&navpanes=0';
                const modal = document.getElementById('file-viewer-modal');
                const iframe = document.getElementById('file-viewer-iframe');
                iframe.src = url;
                modal.style.display = 'flex';
            });
        });

        document.getElementById('file-viewer-close').addEventListener('click', function () {
            const modal = document.getElementById('file-viewer-modal');
            const iframe = document.getElementById('file-viewer-iframe');
            iframe.src = '';
            modal.style.display = 'none';
        });

        // Prevent common save/print shortcuts while modal is open
        window.addEventListener('keydown', function (e) {
            const modal = document.getElementById('file-viewer-modal');
            if (modal.style.display === 'flex') {
                if ((e.ctrlKey || e.metaKey) && ['s', 'p'].includes(e.key.toLowerCase())) {
                    e.preventDefault();
                    return false;
                }
            }
        }, { passive: false });

        // Disable right-click inside modal for students
        document.getElementById('file-viewer-modal').addEventListener('contextmenu', function (e) {
            e.preventDefault();
        });
    </script>

    <script>
        // Video havolasi sahifa HTML'ida hech qachon tayyor turmaydi — har
        // safar (sahifa yuklanganda ham, video almashtirilganda ham) shu
        // yerdan /lesson-files/{id}/embed'ga so'rov yuboriladi (ruxsat
        // shu yerda tekshiriladi — qarang: LessonFileController::embed()).
        const embedUrlTemplate = "{{ route('lesson-files.embed', ['lessonFile' => '__ID__']) }}";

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

        function renderVideoPoster(videoId, version) {
            const videoBox = document.querySelector('[data-lesson-video]');
            if (!videoBox || !videoId) return;

            videoBox.innerHTML = `<button type="button" class="video-facade" data-play-video="${videoId}" aria-label="Videoni ko'rish"
                style="background-image:url('${thumbUrlTemplate.replace('__ID__', videoId)}?v=${version || ''}')">
                <span class="video-facade-play"><i class="bi bi-play-fill"></i></span></button>`;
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
                videoBox.innerHTML = `<iframe src="${embedCache[videoId]}&autoplay=1" allowfullscreen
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
@endsection
