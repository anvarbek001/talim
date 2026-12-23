    {{-- ========================================================= --}}
    {{-- MENING TESTLARIM RO'YXATI --}}
    {{-- ========================================================= --}}
    <div class="page" id="mening-testlarim">
        <div class="card fade-up" style="animation-delay:.15s;">
            <div class="card-head">
                <div class="step-badge step-badge-alt"><i class="bi bi-list-check"></i></div>
                <div>
                    <div class="card-title">{{ __('Mening testlarim') }}</div>
                    <div class="card-sub-text">{{ __("Yaratilgan barcha testlaringiz shu yerda to'planadi") }}</div>
                </div>
            </div>

            @php
                $hasTestFilters = request('q') || $testFilters['science_id'] || $testFilters['section_id'] || $testFilters['type'];
            @endphp
            <form method="GET" action="{{ route('tests.index') }}" class="my-tests-filter-bar" data-tests-filter>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __("Test nomi bo'yicha qidirish...") }}" class="my-tests-filter-input">
                <select name="science_id" class="my-tests-filter-select" aria-label="{{ __('Fan') }}">
                    <option value="">{{ __('Barcha fanlar') }}</option>
                    @foreach ($sciences as $science)
                        <option value="{{ $science->id }}" @selected($testFilters['science_id'] === $science->id)>{{ $science->title }}</option>
                    @endforeach
                </select>
                <select name="section_id" class="my-tests-filter-select" aria-label="{{ __("Bo'lim") }}">
                    <option value="">{{ __("Barcha bo'limlar") }}</option>
                    @foreach ($sections as $section)
                        @continue($testFilters['science_id'] && $section->science_id !== $testFilters['science_id'])
                        <option value="{{ $section->id }}" @selected($testFilters['section_id'] === $section->id)>{{ $section->title }}{{ $section->grade ? ' · '.$section->grade->title : '' }}</option>
                    @endforeach
                </select>
                <select name="type" class="my-tests-filter-select" aria-label="{{ __('Test turi') }}">
                    <option value="">{{ __('Barcha turlar') }}</option>
                    @foreach (['topic' => 'Mavzu testi', 'dtm' => 'DTM testi', 'sertifikat' => 'Sertifikat testi', 'language_exam' => 'Til imtihoni'] as $typeValue => $typeLabel)
                        <option value="{{ $typeValue }}" @selected($testFilters['type'] === $typeValue)>{{ $typeLabel }}</option>
                    @endforeach
                </select>
                <button type="submit" class="my-tests-filter-btn"><i class="bi bi-search"></i> {{ __('Qidirish') }}</button>
                @if ($hasTestFilters)
                    <a href="{{ route('tests.index') }}" class="my-tests-filter-reset">{{ __('Tozalash') }}</a>
                @endif
            </form>

            @php
                $mandatorySlugByScienceId = collect(\App\Models\DtmTest::MANDATORY_SUBJECTS)
                    ->mapWithKeys(fn ($title, $slug) => [(string) $sciences->firstWhere('title', $title)?->id => $slug])
                    ->filter(fn ($slug, $id) => $id !== '');

                $questionsPayload = fn ($test) => $test->questions->map(function ($q) use ($mandatorySlugByScienceId) {
                    $item = [
                        'text' => $q->question,
                        'image' => $q->image,
                        'image_url' => $q->imageUrl(),
                        'options' => $q->options->map(fn ($o) => ['text' => $o->option_text])->values()->all(),
                        'correct' => (int) ($q->options->search(fn ($o) => $o->is_correct) ?: 0),
                    ];

                    if ($q instanceof \App\Models\DtmTestQuestion) {
                        $item['block'] = $q->block;
                        $item['subject'] = $q->block === 3 ? ($mandatorySlugByScienceId[(string) $q->science_id] ?? null) : null;
                    }

                    return $item;
                })->values()->all();

                $describeTest = fn ($t) => match (true) {
                    $t instanceof \App\Models\TopicTest => [
                        'type' => __('Mavzu'), 'kind' => 'topic', 'route' => 'topic-tests.destroy', 'updateRoute' => 'topic-tests.update',
                        'model' => $t, 'science' => $t->science, 'section' => $t->section,
                        'extra' => $t->section->title.' | '.$t->topic->title,
                        'edit' => ['topic_id' => $t->topic_id, 'science_id' => $t->science_id, 'grade_id' => $t->grade_id, 'section_id' => $t->section_id],
                    ],
                    $t instanceof \App\Models\DtmTest => [
                        'type' => 'DTM', 'kind' => 'dtm', 'route' => 'dtm-tests.destroy', 'updateRoute' => 'dtm-tests.update',
                        'model' => $t, 'science' => $t->block1Science, 'section' => null,
                        'extra' => '2-blok: '.$t->block2Science->title,
                        'edit' => ['price' => $t->price, 'block1_science_id' => $t->block1_science_id, 'block2_science_id' => $t->block2_science_id],
                    ],
                    $t instanceof \App\Models\SertifikatTest => [
                        'type' => __('Sertifikat'), 'kind' => 'sertifikat', 'route' => 'sertifikat-tests.destroy', 'updateRoute' => 'sertifikat-tests.update',
                        'model' => $t, 'science' => $t->science, 'section' => null,
                        'extra' => $t->level ?? '—',
                        'edit' => ['price' => $t->price, 'science_id' => $t->science_id, 'level' => $t->level],
                    ],
                    default => [
                        'type' => __('Til imtihoni'), 'kind' => 'language_exam', 'route' => 'language-exam-tests.destroy', 'updateRoute' => 'language-exam-tests.update',
                        'model' => $t, 'science' => $t->science, 'section' => null,
                        'extra' => $t->examTypeLabel().($t->level ? ' | '.$t->level : ''),
                        'edit' => ['price' => $t->price, 'science_id' => $t->science_id, 'exam_type' => $t->exam_type, 'level' => $t->level],
                    ],
                };

                $editPayload = fn (array $row) => $row['edit'] + [
                    'title' => $row['model']->title,
                    'description' => $row['model']->description,
                    'duration_minutes' => $row['model']->duration_minutes,
                    'questions' => $questionsPayload($row['model']),
                ] + (in_array($row['kind'], ['sertifikat', 'language_exam'], true) ? [
                    'written_questions' => $row['model']->writtenQuestions->map(fn ($w) => ['text' => $w->question, 'max_score' => $w->max_score])->values()->all(),
                ] : []);
            @endphp

            @if ($testGroups->isEmpty())
                <div class="empty-hint">
                    <i class="bi bi-info-circle"></i>
                    @if ($hasTestFilters)
                        {{ __("Tanlangan filtr bo'yicha test topilmadi") }}
                    @else
                        {{ __("Hali test yaratilmagan — yuqoridagi formalardan birini to'ldiring") }}
                    @endif
                </div>
            @else
                <div class="table-wrap">
                    <table class="topics-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Turi') }}</th>
                                <th>{{ __('Nomi') }}</th>
                                <th>{{ __('Fan') }}</th>
                                <th>{{ __('Tafsilot') }}</th>
                                <th>{{ __('Savollar') }}</th>
                                <th>{{ __('Davomiylik') }}</th>
                                <th class="text-end">{{ __('Amallar') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($testGroups as $testGroup)
                                @php
                                    $tests = $testGroup['tests'];
                                    $groupRows = $tests->getCollection()->map($describeTest);
                                    $rowNumber = $tests->firstItem();
                                @endphp
                                <tr class="tests-group-row" id="{{ $tests->getPageName() }}">
                                    <td colspan="8"><i class="bi bi-journal-bookmark"></i> {{ $groupRows->first()['science']->title ?? __('Fansiz') }} <span>{{ trans_choice(':count ta test', $tests->total()) }}</span></td>
                                </tr>
                                @foreach ($groupRows->groupBy(fn ($row) => $row['section']?->id ?? 0) as $sectionId => $sectionRows)
                                    @if ($sectionId)
                                        <tr class="tests-section-row">
                                            <td colspan="8"><i class="bi bi-folder2"></i> {{ $sectionRows->first()['section']->title }} <span>{{ trans_choice(':count ta test', $testGroup['section_totals'][$sectionId] ?? $sectionRows->count()) }}</span></td>
                                        </tr>
                                    @endif
                                @foreach ($sectionRows as $row)
                                <tr>
                                    <td>{{ $rowNumber++ }}</td>
                                    <td><span class="topic-chip topic-chip-{{ $row['kind'] }}">{{ $row['type'] }}</span></td>
                                    <td class="topic-title-cell">{{ $row['model']->title }}</td>
                                    <td>{{ $row['science']->title ?? '—' }}</td>
                                    <td class="topic-extra-cell">{{ $row['extra'] }}</td>
                                    <td>{{ $row['model']->questions->count() }} ta</td>
                                    <td>{{ \App\Models\TestAttempt::formatDuration((int) $row['model']->duration_minutes) }}</td>
                                    <td class="text-end">
                                        <div class="row-actions">
                                            <button type="button" class="icon-btn-edit" title="{{ __('Tahrirlash') }}"
                                                data-action="edit-test" data-kind="{{ $row['kind'] }}"
                                                data-update-url="{{ route($row['updateRoute'], $row['model']) }}"
                                                data-payload="{{ json_encode($editPayload($row)) }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            @if ($row['kind'] === 'topic')
                                                <form action="{{ route('topic-tests.share', $row['model']) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="icon-btn-edit {{ $row['model']->is_shared ? 'is-shared' : '' }}"
                                                        title="{{ $row['model']->is_shared ? __('Savollar bazasidan olish') : __('Savollar bazasida ulashish') }}">
                                                        <i class="bi {{ $row['model']->is_shared ? 'bi-people-fill' : 'bi-share' }}"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route($row['route'], $row['model']) }}" method="POST"
                                                onsubmit="return confirm(@js(__("Test o'chirilsinmi?")))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn icon-btn-delete" title="{{ __("O'chirish") }}">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @endforeach
                                @if ($tests->hasPages())
                                    <tr class="tests-pager-row">
                                        <td colspan="8">{{ $tests->links() }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
