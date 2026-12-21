@extends('layouts.teacher')

@section('title', __('Mening darslarim'))

@section('content')
    <div class="page">

        <div class="page-head fade-up mine-head">
            <div>
                <h1>{{ __('Mening darslarim') }}</h1>
                <p class="page-sub">{{ __("Joylagan video darslaringiz va ularga biriktirilgan kitob/qo'llanmalar shu yerda to'planadi.") }}</p>
            </div>
            <a href="{{ route('lesson') }}" class="btn-primary mine-add-btn">
                <i class="bi bi-cloud-upload"></i> {{ __('Yangi dars joylash') }}
            </a>
        </div>

        @if (session('success'))
            <div class="mine-alert fade-up">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('lessons.mine') }}" class="mine-filter-bar fade-up">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __("Dars nomi bo'yicha qidirish...") }}" class="mine-filter-input">
            <button type="submit" class="btn-primary mine-filter-btn"><i class="bi bi-search"></i> {{ __('Qidirish') }}</button>
            @if (request('q'))
                <a href="{{ route('lessons.mine') }}" class="mine-filter-reset">{{ __('Tozalash') }}</a>
            @endif
        </form>

        @if ($sectionTabs->isNotEmpty())
            @php
                $tabUrl = fn ($section) => route('lessons.mine', array_merge(['section' => $section], request('q') ? ['q' => request('q')] : []));
            @endphp
            <nav class="mine-tabs fade-up" aria-label="{{ __("Bo'limlar") }}">
                @if ($sectionTabs->count() > 1)
                    <a href="{{ $tabUrl('all') }}" class="mine-tab {{ $activeSection === 'all' ? 'is-active' : '' }}">
                        <i class="bi bi-grid"></i> {{ __('Hammasi') }}
                        <span class="mine-tab-count">{{ $sectionTabs->sum('count') }}</span>
                    </a>
                @endif
                @foreach ($sectionTabs as $tab)
                    <a href="{{ $tabUrl($tab['id']) }}" class="mine-tab {{ $activeSection === $tab['id'] ? 'is-active' : '' }}"
                        title="{{ collect([$tab['science'], $tab['grade']])->filter()->implode(' · ') }}">
                        <i class="bi bi-folder2"></i> {{ $tab['title'] }}
                        @if ($tab['grade'])
                            <span class="mine-tab-grade">{{ $tab['grade'] }}</span>
                        @endif
                        <span class="mine-tab-count">{{ $tab['count'] }}</span>
                    </a>
                @endforeach
            </nav>
        @endif

        @if ($lessons->isEmpty())
            <div class="mine-empty fade-up">
                <div class="mine-empty-icon"><i class="bi bi-camera-reels"></i></div>
                @if (request('q'))
                    <div class="mine-empty-title">{{ __('":v1" bo\'yicha dars topilmadi', ['v1' => request('q')]) }}</div>
                @else
                    <div class="mine-empty-title">{{ __('Hali dars joylanmagan') }}</div>
                    <div class="mine-empty-sub">{{ __('Birinchi video darsingizni joylab, shogirdlaringizga yetkazing.') }}</div>
                    <a href="{{ route('lesson') }}" class="btn-primary">
                        <i class="bi bi-cloud-upload"></i> {{ __('Dars joylash') }}
                    </a>
                @endif
            </div>
        @else
            @php
                $sectionGroups = $lessons->groupBy(fn ($lesson) => $lesson->section_id ?? 0);
            @endphp

            <div class="mine-sections">
                @foreach ($sectionGroups as $sectionId => $sectionLessons)
                    @php
                        $section = $sectionLessons->first()->section;
                        $firstLesson = $sectionLessons->first();
                        $topicNumbers = $section
                            ? $section->topics->sortBy('id')->values()->mapWithKeys(fn ($topic, $i) => [$topic->id => $i + 1])
                            : collect();
                        $sectionAccent = $firstLesson->science->color ?? '#6C5CE7';
                    @endphp
                    <section class="mine-section fade-up" style="--section-accent: {{ $sectionAccent }};">
                        <div class="mine-section-head">
                            <span class="mine-section-icon"><i class="bi bi-folder2-open"></i></span>
                            <div class="mine-section-info">
                                <div class="mine-section-title">{{ $section?->title ?? "Bo'limga biriktirilmagan darslar" }}</div>
                                <div class="mine-section-meta">
                                    <span><i class="bi bi-book"></i> {{ $firstLesson->science->title ?? '—' }}</span>
                                    @if ($firstLesson->grade?->badgeTitle())
                                        <span><i class="bi bi-mortarboard"></i> {{ $firstLesson->grade->badgeTitle() }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="mine-section-count">{{ trans_choice(':count ta dars', $sectionLessons->count()) }}</span>
                        </div>

                        <div class="mine-grid">
                            @foreach ($sectionLessons as $index => $lesson)
                            @php
                                $videos = $lesson->lessonfiles->filter(fn($f) => $f->isVideo())->values();
                                $primaryVideo = $videos->first(fn($f) => $f->embedUrl()) ?? $videos->first();
                                $bookFiles = $lesson->lessonfiles->filter(fn($f) => !$f->isVideo());
                                $accent = $lesson->science->color ?? '#6C5CE7';
                            @endphp
                            <div class="lesson-card fade-up" style="animation-delay:{{ min($index * 0.06, 0.3) }}s;" data-lesson-card>
                                <div class="lesson-video" data-lesson-video style="background:linear-gradient(135deg,{{ $accent }},#9C8CFF);">
                                    @include('lessons.partials._video-frame', ['video' => $primaryVideo, 'accent' => $accent])
                                </div>

                                <div class="lesson-card-body">
                                    @if ($lesson->topic)
                                        <div class="lesson-topic-badge">
                                            <span class="lesson-topic-num">{{ __(':count-mavzu', ['count' => $topicNumbers[$lesson->topic_id] ?? '•']) }}</span>
                                            @unless ($lesson->isNamedLike($lesson->topic->title))
                                                <span class="lesson-topic-name">{{ $lesson->topic->title }}</span>
                                            @endunless
                                        </div>
                                    @endif
                                    <div class="lesson-card-title-row">
                                        <div class="lesson-card-title">{{ $lesson->title }}</div>
                                        <button type="button" class="lesson-edit-btn" title="{{ __('Darsni tahrirlash') }}"
                                            data-edit-lesson
                                            data-action="{{ route('lessons.update', $lesson) }}"
                                            data-title="{{ $lesson->title }}"
                                            data-description="{{ $lesson->description }}"
                                            data-topic-id="{{ $lesson->topic_id }}"
                                            data-videos="{{ $videos->map(fn ($v) => ['id' => $v->id, 'title' => $v->title, 'url' => $v->youtube_id ? 'https://youtu.be/'.$v->youtube_id : '', 'status' => $v->status])->values()->toJson() }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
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
                                            <i class="bi bi-clock"></i> {{ $lesson->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    @if ($lesson->description)
                                        <div class="lesson-card-desc">{{ \Illuminate\Support\Str::limit($lesson->description, 110) }}</div>
                                    @endif

                                    @if ($videos->count() > 1)
                                        <div class="lesson-video-list">
                                            @foreach ($videos as $video)
                                                <button type="button"
                                                    class="lesson-video-item {{ $video->is($primaryVideo) ? 'is-active' : '' }}"
                                                    data-video-title="{{ $video->title ?: $lesson->title }}"
                                                    data-video-id="{{ $video->id }}"
                                                    data-video-status="{{ $video->status }}">
                                                    <i class="bi {{ $video->isPending() ? 'bi-arrow-repeat' : ($video->isFailed() ? 'bi-exclamation-triangle-fill' : 'bi-play-circle-fill') }}"></i>
                                                    <span>{{ $video->title ?: $lesson->title }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    @elseif ($primaryVideo && $primaryVideo->title && ! $lesson->isNamedLike($primaryVideo->title))
                                        <div class="lesson-video-single-title">{{ $primaryVideo->title }}</div>
                                    @endif

                                    @if ($bookFiles->isNotEmpty())
                                        <div class="lesson-files">
                                            @foreach ($bookFiles as $file)
                                                <a href="{{ route('lesson-files.stream', $file) }}" target="_blank"
                                                    class="lesson-file-chip">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                    <span>{{ basename($file->lesson_file) }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>

    <dialog class="lesson-edit-dialog" id="lessonEditDialog" aria-labelledby="lessonEditTitle">
        <form method="POST" id="lessonEditForm" action="">
            @csrf
            @method('PUT')
            <input type="hidden" name="q" value="{{ request('q') }}">
            <input type="hidden" name="section" value="{{ request('section') }}">
            <input type="hidden" name="_lesson_action" id="lessonEditAction" value="{{ old('_lesson_action') }}">

            <div class="lesson-edit-head">
                <h2 id="lessonEditTitle"><i class="bi bi-pencil-square"></i> {{ __('Darsni tahrirlash') }}</h2>
                <button type="button" class="lesson-edit-close" data-close-edit aria-label="{{ __('Yopish') }}"><i class="bi bi-x-lg"></i></button>
            </div>

            @if ($errors->any())
                <div class="lesson-edit-errors">
                    @foreach ($errors->all() as $error)
                        <div><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <label class="lesson-edit-label" for="lessonEditTitleInput">{{ __('Dars nomi') }}</label>
            <input type="text" name="title" id="lessonEditTitleInput" class="lesson-edit-input" required minlength="3" maxlength="255"
                value="{{ old('title') }}">

            <label class="lesson-edit-label" for="lesson_edit_topic_id">{{ __('Mavzu') }}</label>
            @include('layouts.partials.topic-picker', [
                'topics' => $topics,
                'selectId' => 'lesson_edit_topic_id',
                'selectClass' => 'lesson-edit-input',
                'selected' => (int) old('topic_id'),
            ])
            <div class="lesson-edit-hint">{{ __("Mavzu almashtirilsa, dars yangi mavzuning bo'limiga o'tadi.") }}</div>

            <div class="lesson-edit-label lesson-edit-videos-head">
                <span>{{ __('Videolar (YouTube havolasi)') }}</span>
                <button type="button" class="lesson-edit-add" id="lessonEditAddVideo"><i class="bi bi-plus-lg"></i> {{ __("Video qo'shish") }}</button>
            </div>
            <div class="lesson-edit-videos" id="lessonEditVideos"></div>
            <div class="lesson-edit-hint">{{ __("youtube.com/watch?v=..., youtu.be/... yoki shorts havolasini qo'ying. Havola almashtirilsa, darsdagi video ham almashadi.") }}</div>
            <div id="lessonEditRemoved"></div>

            <label class="lesson-edit-label" for="lessonEditDescription">{{ __('Tavsif') }}</label>
            <textarea name="description" id="lessonEditDescription" class="lesson-edit-input" rows="4" maxlength="2000">{{ old('description') }}</textarea>

            <div class="lesson-edit-actions">
                <button type="button" class="lesson-edit-cancel" data-close-edit>{{ __('Bekor qilish') }}</button>
                <button type="submit" class="btn-primary"><i class="bi bi-check2"></i> {{ __('Saqlash') }}</button>
            </div>
        </form>
    </dialog>

    <script>
        (function () {
            const dialog = document.getElementById('lessonEditDialog');
            const form = document.getElementById('lessonEditForm');
            if (!dialog || !form) return;

            const videosBox = document.getElementById('lessonEditVideos');
            const removedBox = document.getElementById('lessonEditRemoved');
            let rowIndex = 0;

            const statusText = { pending: 'Yuklanmoqda…', failed: 'Yuklashda xato' };

            function addVideoRow(video = {}) {
                const i = rowIndex++;
                const row = document.createElement('div');
                row.className = 'lesson-edit-video';
                row.innerHTML = `
                    <span class="lesson-edit-video-icon"><i class="bi bi-youtube"></i></span>
                    <div class="lesson-edit-video-fields">
                        <input type="text" class="lesson-edit-input" placeholder="Video nomi (ixtiyoriy)" maxlength="255">
                        <input type="url" class="lesson-edit-input" placeholder="https://youtu.be/..." maxlength="500">
                        <div class="lesson-edit-video-status"></div>
                    </div>
                    <button type="button" class="lesson-edit-video-remove" title="Videoni olib tashlash"><i class="bi bi-trash3"></i></button>`;

                const [titleInput, urlInput] = row.querySelectorAll('input');
                titleInput.name = `videos[${i}][title]`;
                titleInput.value = video.title || '';
                urlInput.name = `videos[${i}][url]`;
                urlInput.value = video.url || '';

                if (video.id) {
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = `videos[${i}][id]`;
                    idInput.value = video.id;
                    row.appendChild(idInput);
                }

                if (statusText[video.status]) {
                    row.querySelector('.lesson-edit-video-status').textContent =
                        statusText[video.status] + ' — havola qo\'ysangiz, shu havola ishlatiladi.';
                }

                row.querySelector('.lesson-edit-video-remove').addEventListener('click', () => {
                    if (video.id) {
                        const removed = document.createElement('input');
                        removed.type = 'hidden';
                        removed.name = 'remove_videos[]';
                        removed.value = video.id;
                        removedBox.appendChild(removed);
                    }
                    row.remove();
                });

                videosBox.appendChild(row);
            }

            function renderVideos(videos, removedIds) {
                videosBox.innerHTML = '';
                removedBox.innerHTML = '';
                rowIndex = 0;
                videos.forEach((video) => addVideoRow(video));
                removedIds.forEach((id) => {
                    const removed = document.createElement('input');
                    removed.type = 'hidden';
                    removed.name = 'remove_videos[]';
                    removed.value = id;
                    removedBox.appendChild(removed);
                });
                if (!videos.length) addVideoRow();
            }

            document.getElementById('lessonEditAddVideo').addEventListener('click', () => addVideoRow());

            document.querySelectorAll('[data-edit-lesson]').forEach((button) => {
                button.addEventListener('click', () => {
                    form.action = button.dataset.action;
                    document.getElementById('lessonEditAction').value = button.dataset.action;
                    form.querySelector('[name="title"]').value = button.dataset.title;
                    form.querySelector('[name="description"]').value = button.dataset.description || '';
                    window.TopicPicker?.reset('lesson_edit_topic_id');
                    document.getElementById('lesson_edit_topic_id').value = button.dataset.topicId;
                    dialog.querySelector('.lesson-edit-errors')?.remove();
                    renderVideos(JSON.parse(button.dataset.videos || '[]'), []);
                    dialog.showModal();
                });
            });

            dialog.querySelectorAll('[data-close-edit]').forEach((el) => el.addEventListener('click', () => dialog.close()));
            dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });

            @if ($errors->any() && old('_lesson_action'))
                form.action = @json(old('_lesson_action'));
                renderVideos(Object.values(@json(old('videos', []))), @json(old('remove_videos', [])));
                dialog.showModal();
            @endif
        })();
    </script>

    <style>
        .mine-tabs { display: flex; gap: 8px; overflow-x: auto; padding: 2px 2px 10px; margin-bottom: 14px; scrollbar-width: thin; }
        .mine-tab { flex-shrink: 0; display: inline-flex; align-items: center; gap: 7px; padding: 9px 14px; border-radius: 12px; border: 1.5px solid var(--line); background: var(--card); color: var(--text); font-weight: 600; font-size: .86rem; text-decoration: none; white-space: nowrap; transition: .15s; }
        .mine-tab:hover { border-color: var(--primary); color: var(--primary); }
        .mine-tab.is-active { background: var(--primary); border-color: var(--primary); color: #fff; }
        .mine-tab-grade { font-size: .72rem; font-weight: 600; opacity: .75; }
        .mine-tab-count { min-width: 22px; padding: 1px 7px; border-radius: 999px; font-size: .74rem; text-align: center; background: var(--primary-soft); color: var(--primary); }
        .mine-tab.is-active .mine-tab-count { background: rgba(255, 255, 255, .25); color: #fff; }
        .lesson-card-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
        .lesson-edit-btn { flex-shrink: 0; width: 34px; height: 34px; border-radius: 10px; border: 1px solid var(--line); background: var(--card); color: var(--muted); cursor: pointer; transition: .15s; }
        .lesson-edit-btn:hover { color: var(--primary); border-color: var(--primary); background: var(--primary-soft); }
        .lesson-edit-dialog { width: min(560px, calc(100vw - 24px)); max-height: calc(100vh - 40px); border: 0; border-radius: 18px; padding: 0; background: var(--card); color: var(--text); box-shadow: 0 24px 60px rgba(0, 0, 0, .25); }
        .lesson-edit-dialog::backdrop { background: rgba(12, 16, 36, .5); }
        .lesson-edit-dialog form { padding: 20px 22px 22px; }
        .lesson-edit-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .lesson-edit-head h2 { font-size: 1.08rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; }
        .lesson-edit-head h2 i { color: var(--primary); }
        .lesson-edit-close { width: 34px; height: 34px; border: 0; border-radius: 10px; background: transparent; color: var(--muted); cursor: pointer; }
        .lesson-edit-close:hover { background: var(--line); color: var(--text); }
        .lesson-edit-label { display: block; font-size: .82rem; font-weight: 600; margin: 12px 0 6px; }
        .lesson-edit-input { width: 100%; padding: 10px 12px; border-radius: 12px; border: 1.5px solid var(--line); background: var(--bg-soft, var(--card)); color: var(--text); font-size: .92rem; }
        .lesson-edit-input:focus { outline: 0; border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-soft); }
        textarea.lesson-edit-input { resize: vertical; }
        .lesson-edit-hint { font-size: .76rem; color: var(--muted); margin-top: 5px; }
        .lesson-edit-errors { padding: 10px 12px; border-radius: 12px; background: var(--coral-soft); color: var(--coral); font-size: .84rem; display: grid; gap: 4px; }
        .lesson-edit-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
        .lesson-edit-videos-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .lesson-edit-add { border: 0; background: var(--primary-soft); color: var(--primary); font-weight: 600; font-size: .78rem; padding: 6px 10px; border-radius: 9px; cursor: pointer; }
        .lesson-edit-videos { display: grid; gap: 10px; }
        .lesson-edit-video { display: flex; align-items: flex-start; gap: 10px; padding: 10px; border-radius: 12px; border: 1px solid var(--line); }
        .lesson-edit-video-icon { color: #FF0033; font-size: 1.3rem; line-height: 1; margin-top: 8px; }
        .lesson-edit-video-fields { flex: 1; min-width: 0; display: grid; gap: 6px; }
        .lesson-edit-video-status { font-size: .74rem; color: var(--amber); }
        .lesson-edit-video-status:empty { display: none; }
        .lesson-edit-video-remove { flex-shrink: 0; width: 34px; height: 34px; border: 0; border-radius: 9px; background: transparent; color: var(--muted); cursor: pointer; margin-top: 2px; }
        .lesson-edit-video-remove:hover { color: var(--coral); background: var(--coral-soft); }
        .lesson-edit-cancel { padding: 10px 16px; border-radius: 12px; border: 1.5px solid var(--line); background: transparent; color: var(--text); font-weight: 600; cursor: pointer; }
        .mine-sections { display: grid; gap: 22px; }
        .mine-section { padding: 18px; border-radius: 18px; background: var(--card); border: 1px solid var(--line); border-top: 3px solid var(--section-accent); }
        .mine-section-head { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .mine-section-icon { width: 42px; height: 42px; flex-shrink: 0; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; color: var(--section-accent); background: color-mix(in srgb, var(--section-accent) 12%, transparent); }
        .mine-section-info { flex: 1; min-width: 0; }
        .mine-section-title { font-weight: 700; font-size: 1.02rem; color: var(--text); overflow-wrap: anywhere; }
        .mine-section-meta { display: flex; flex-wrap: wrap; gap: 12px; font-size: .8rem; color: var(--muted); margin-top: 2px; }
        .mine-section-meta i { margin-right: 3px; }
        .mine-section-count { flex-shrink: 0; font-size: .78rem; font-weight: 600; padding: 4px 10px; border-radius: 999px; color: var(--muted); background: var(--bg-soft, var(--line)); }
        .lesson-topic-badge { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-size: .78rem; min-width: 0; }
        .lesson-topic-num { flex-shrink: 0; font-weight: 700; padding: 2px 8px; border-radius: 8px; color: #fff; background: var(--section-accent, var(--primary)); }
        .lesson-topic-name { color: var(--muted); font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        @media (max-width: 640px) { .mine-section { padding: 14px; } .mine-section-head { flex-wrap: wrap; } }
        .page-head {
            margin-bottom: 22px;
        }

        .page-head h1 {
            font-size: 1.5rem;
            margin: 4px 0 6px;
        }

        .page-sub {
            color: var(--muted);
            font-size: .88rem;
            margin: 0;
            max-width: 620px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #5A4BD6;
        }

        .mine-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .mine-add-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .mine-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--mint-soft);
            color: var(--mint);
            border-radius: 12px;
            padding: 13px 16px;
            font-weight: 600;
            font-size: .88rem;
            margin-bottom: 20px;
        }

        .mine-empty {
            background: var(--card);
            border: 1px dashed var(--line);
            border-radius: 18px;
            padding: 60px 24px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .mine-empty-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .mine-empty-title {
            font-weight: 700;
            font-size: 1.05rem;
        }

        .mine-empty-sub {
            color: var(--muted);
            font-size: .86rem;
            margin-bottom: 18px;
            max-width: 360px;
        }

        .mine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(340px, 100%), 1fr));
            gap: 20px;
        }

        .lesson-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .lesson-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .lesson-video {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #000;
        }

        .lesson-video iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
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
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(0, 0, 0, .65);
            color: #fff;
            font-size: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .15s, background .15s;
        }

        .video-facade:hover .video-facade-play {
            transform: scale(1.08);
            background: #ff0033;
        }

        .lesson-video-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #fff;
            font-size: 2rem;
            text-align: center;
            padding: 10px;
        }

        .lesson-video-placeholder span {
            font-size: .78rem;
            font-weight: 600;
        }

        .lesson-card-body {
            padding: 16px 18px 18px;
        }

        .lesson-card-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .lesson-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }

        .lesson-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .lesson-chip-muted {
            background: var(--bg-soft);
            color: var(--muted);
        }

        .lesson-card-desc {
            font-size: .82rem;
            color: var(--muted);
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .lesson-video-single-title {
            font-size: .78rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .lesson-video-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 8px;
            max-height: 140px;
            overflow-y: auto;
        }

        .lesson-video-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
            padding: 6px 8px;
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

        .lesson-files {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 8px;
            padding-top: 10px;
            border-top: 1px solid var(--line);
        }

        .lesson-file-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text);
            padding: 6px 8px;
            border-radius: 8px;
            transition: .2s;
        }

        .lesson-file-chip:hover {
            background: var(--bg-soft);
            color: var(--primary);
        }

        .lesson-file-chip span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .lesson-file-chip i {
            color: var(--coral);
            flex-shrink: 0;
        }

        @media (max-width:767px) {
            .mine-grid {
                grid-template-columns: 1fr;
            }
        }

        .mine-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .mine-filter-input {
            flex: 1 1 260px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .86rem;
            background: var(--card);
            color: var(--text);
        }

        .mine-filter-btn {
            flex-shrink: 0;
        }

        .mine-filter-reset {
            display: inline-flex;
            align-items: center;
            font-size: .84rem;
            font-weight: 600;
            color: var(--muted);
        }

        .mine-filter-reset:hover {
            color: var(--coral);
        }
    </style>

    <script>
        // Video havolasi sahifa HTML'ida hech qachon tayyor turmaydi — har
        // safar (sahifa yuklanganda ham, video almashtirilganda ham) shu
        // yerdan /lesson-files/{id}/embed'ga so'rov yuboriladi (ruxsat
        // shu yerda tekshiriladi — qarang: LessonFileController::embed()).
        const embedUrlTemplate = "{{ route('lesson-files.embed', ['lessonFile' => '__ID__']) }}";

        function renderVideoError(videoBox, message) {
            videoBox.innerHTML = `<div class="lesson-video-placeholder" style="background:linear-gradient(135deg,var(--coral),#FF9B7B);">
                <i class="bi bi-exclamation-triangle-fill"></i><span>${message}</span></div>`;
        }

        // Sahifa ochilganda YouTube pleeri yuklanmaydi — faqat muqova (server
        // keshidagi thumbnail) va ▶ tugmasi chiqadi. Pleer bosilgandagina
        // yuklanadi: shu bilan sahifa yengil, serverga so'rov ham kam.
        const thumbUrlTemplate = "{{ route('lesson-files.thumbnail', ['lessonFile' => '__ID__']) }}";
        const embedCache = {};

        const playLabelTemplate = @js(__("Videoni ko'rish: :title"));

        function playLabel(videoBox) {
            const title = videoBox.closest('[data-lesson-card]')?.querySelector('.lesson-card-title')?.textContent.trim() || '';

            return playLabelTemplate.replace(':title', title);
        }

        function renderVideoPoster(videoId, videoBox, version) {
            if (!videoBox || !videoId) return;

            videoBox.innerHTML = `<button type="button" class="video-facade" data-play-video="${videoId}"
                style="background-image:url('${thumbUrlTemplate.replace('__ID__', videoId)}?v=${version || ''}')">
                <span class="video-facade-play"><i class="bi bi-play-fill"></i></span></button>`;
            videoBox.querySelector('[data-play-video]').setAttribute('aria-label', playLabel(videoBox));
        }

        async function loadVideo(videoId, videoBox) {
            if (!videoBox || !videoId) return;

            videoBox.innerHTML = `<div class="lesson-video-placeholder"><i class="bi bi-arrow-repeat"></i></div>`;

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
                renderVideoError(videoBox, "Video yuklab bo'lmadi.");
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-video-loading]').forEach(function(el) {
                renderVideoPoster(el.dataset.videoId, el.closest('[data-lesson-video]'), el.dataset.videoVersion);
            });
        });

        document.addEventListener('click', function(e) {
            const poster = e.target.closest('[data-play-video]');
            if (!poster) return;

            loadVideo(poster.dataset.playVideo, poster.closest('[data-lesson-video]'));
        });

        // Bir darsda bir nechta video bo'lsa, ro'yxatdagi nomga bosilganda
        // asosiy pleer o'sha videoga almashadi (sahifa qayta yuklanmaydi).
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.lesson-video-item');
            if (!btn) return;

            const card = btn.closest('[data-lesson-card]');
            const videoBox = card?.querySelector('[data-lesson-video]');
            if (!videoBox) return;

            const status = btn.dataset.videoStatus;

            if (status === 'ready') {
                loadVideo(btn.dataset.videoId, videoBox);
            } else if (status === 'pending') {
                videoBox.innerHTML = `<div class="lesson-video-placeholder">
                    <i class="bi bi-arrow-repeat"></i><span>Video YouTube'ga yuklanmoqda...</span></div>`;
            } else if (status === 'failed') {
                videoBox.innerHTML = `<div class="lesson-video-placeholder" style="background:linear-gradient(135deg,var(--coral),#FF9B7B);">
                    <i class="bi bi-exclamation-triangle-fill"></i><span>Video yuklashda xatolik yuz berdi</span></div>`;
            }

            card.querySelectorAll('.lesson-video-item').forEach(el => el.classList.remove('is-active'));
            btn.classList.add('is-active');
        });
    </script>
@endsection
