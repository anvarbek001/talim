{{--
    Mavzu tanlash: bo'lim bo'yicha guruhlangan (optgroup: "Bo'lim — fan · sinf") select + jonli qidiruv.
    Bo'limlar yaratilish tartibida, mavzular bo'lim ichidagi tartib raqami bilan ("1. Kirish").
    Qidiruv yozilishi bilan (tugmasiz) ro'yxat filtrlanadi; bitta natija qolsa — o'zi tanlanadi.

    Parametrlar:
      $topics       — Topic kolleksiyasi (science, grade, section bilan)
      $selectId     — select id
      $name         — maydon nomi (default: topic_id)
      $selected     — tanlangan mavzu id (default: old('topic_id'))
      $selectClass  — select klassi (default: select-control)
      $withMeta     — option'larga data-science/grade/section qo'shish
      $placeholder  — bo'sh variant matni
--}}
@php
    $name ??= 'topic_id';
    $selected = (int) ($selected ?? old($name));
    $selectClass ??= 'select-control';
    $withMeta ??= false;
    $placeholder ??= __('Mavzu tanlang');
    $topicGroups = $topics
        ->sortBy([
            fn ($a, $b) => strcmp((string) $a->science?->title, (string) $b->science?->title),
            fn ($a, $b) => $a->grade_id <=> $b->grade_id,
            fn ($a, $b) => (int) $a->section_id <=> (int) $b->section_id,
            fn ($a, $b) => $a->id <=> $b->id,
        ])
        ->groupBy(fn ($topic) => (int) $topic->section_id)
        ->mapWithKeys(function ($sectionTopics) {
            $first = $sectionTopics->first();
            $meta = collect([$first->science?->title, $first->grade?->badgeTitle()])->filter()->implode(' · ');
            $label = ($first->section?->title ?? __("Bo'limsiz")).($meta !== '' ? ' — '.$meta : '');

            return [$label => $sectionTopics->values()];
        });
@endphp

<div class="topic-picker" data-topic-picker>
    <div class="topic-picker-search">
        <i class="bi bi-search"></i>
        <input type="search" placeholder="{{ __("Mavzuni izlash: nomi, fan, sinf yoki bo'lim...") }}" autocomplete="off"
            aria-label="{{ __('Mavzuni izlash') }}" aria-controls="{{ $selectId }}" data-topic-picker-search>
    </div>
    <select name="{{ $name }}" id="{{ $selectId }}" class="{{ $selectClass }}" required data-topic-picker-select>
        <option value="" disabled @selected(! $selected)>{{ $placeholder }}</option>
        @foreach ($topicGroups as $groupLabel => $groupTopics)
            <optgroup label="{{ $groupLabel }}">
                @foreach ($groupTopics as $topic)
                    <option value="{{ $topic->id }}" @selected($selected === $topic->id)
                        @if ($withMeta) data-science="{{ $topic->science_id }}" data-grade="{{ $topic->grade_id }}" data-section="{{ $topic->section_id }}" @endif>{{ $loop->iteration }}. {{ $topic->title }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <div class="topic-picker-status" data-topic-picker-status aria-live="polite"></div>
</div>

@once
    <style>
        .topic-picker { display: flex; flex-direction: column; gap: 8px; }
        .topic-picker-search { position: relative; }
        .topic-picker-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: .85rem; pointer-events: none; }
        .topic-picker-search input {
            width: 100%; padding: 9px 12px 9px 34px; border-radius: 10px; border: 1px solid var(--line);
            background: var(--bg-soft, var(--bg)); color: var(--text); font: inherit; font-size: .85rem;
        }
        .topic-picker-search input:focus { outline: none; border-color: var(--accent, #7C5CFF); }
        .topic-picker-status { font-size: .74rem; color: var(--muted); min-height: 0; }
        .topic-picker-status:empty { display: none; }
        .topic-picker-status.is-empty { color: var(--coral, #e5484d); }
    </style>

    @push('scripts')
        <script>
            // ============================================================
            // MAVZU QIDIRUVI — select'dagi mavzularni yozish bilan filtrlaydi.
            // Option'lar yashirilmaydi, balki qayta yig'iladi (iOS Safari
            // <option hidden>ni e'tiborsiz qoldiradi).
            // ============================================================
            window.TopicPicker = (function() {
                const normalize = (text) => (text || '').toLowerCase()
                    .replace(/[ʻʼ’‘`´]/g, "'")
                    .replace(/\s+/g, ' ')
                    .trim();

                const pickers = new Map();

                function setup(root) {
                    const select = root.querySelector('[data-topic-picker-select]');
                    const input = root.querySelector('[data-topic-picker-search]');
                    const status = root.querySelector('[data-topic-picker-status]');
                    if (!select || !input || pickers.has(select)) return;

                    const placeholder = select.querySelector('option[value=""]');
                    const groups = [...select.querySelectorAll('optgroup')].map(group => ({
                        element: group,
                        options: [...group.querySelectorAll('option')].map(option => ({
                            element: option,
                            haystack: normalize(group.label + ' ' + option.textContent),
                        })),
                    }));
                    const total = groups.reduce((sum, group) => sum + group.options.length, 0);

                    function render(query) {
                        const words = normalize(query).split(' ').filter(Boolean);
                        const previous = select.value;
                        const matches = [];

                        select.replaceChildren(...(placeholder ? [placeholder] : []));

                        groups.forEach(group => {
                            const found = group.options.filter(option => words.every(word => option.haystack.includes(word)));
                            group.element.replaceChildren(...found.map(option => option.element));
                            if (found.length) {
                                select.appendChild(group.element);
                                matches.push(...found);
                            }
                        });

                        let next = matches.some(option => option.element.value === previous) ? previous : '';
                        if (words.length && matches.length === 1) next = matches[0].element.value;
                        select.value = next;

                        if (!words.length) {
                            status.textContent = '';
                        } else if (!matches.length) {
                            status.textContent = "Hech narsa topilmadi — boshqacha yozib ko'ring.";
                        } else if (matches.length === 1) {
                            status.textContent = 'Topildi va tanlandi: ' + matches[0].element.textContent.trim();
                        } else {
                            status.textContent = matches.length + ' / ' + total + ' ta mavzu topildi — ro\'yxatdan tanlang.';
                        }
                        status.classList.toggle('is-empty', words.length > 0 && !matches.length);

                        if (select.value !== previous) {
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }

                    input.addEventListener('input', () => render(input.value));
                    input.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter') event.preventDefault();
                    });

                    pickers.set(select, {
                        reset() {
                            input.value = '';
                            render('');
                        },
                    });
                }

                document.querySelectorAll('[data-topic-picker]').forEach(setup);

                return {
                    /** Qidiruvni tozalaydi — select'ga dasturiy qiymat berishdan oldin chaqiring. */
                    reset(selectOrId) {
                        const select = typeof selectOrId === 'string' ? document.getElementById(selectOrId) : selectOrId;
                        pickers.get(select)?.reset();
                    },
                };
            })();
        </script>
    @endpush
@endonce
