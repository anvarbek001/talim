    {{-- ========================================================= --}}
    {{-- TESTNI TAHRIRLASH MODALLARI --}}
    {{-- ========================================================= --}}
    <div class="modal-overlay" id="editTopicTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editTopicTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-bookmark"></i> {{ __('Mavzu testini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editTopicTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label">{{ __('Mavzu') }}</label>
                            @include('layouts.partials.topic-picker', ['selectId' => 'edit_topic_test_topic_id', 'withMeta' => true, 'selected' => 0])
                            <input type="hidden" name="science_id" id="edit_topic_test_science_id">
                            <input type="hidden" name="grade_id" id="edit_topic_test_grade_id">
                            <input type="hidden" name="section_id" id="edit_topic_test_section_id">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="180" required
                                id="edit_topic_test_duration">
                        </div>
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_topic_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_topic_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editTopicTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="editDtmTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editDtmTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-mortarboard"></i> {{ __('DTM testini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editDtmTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-3">
                        <div class="field">
                            <label class="field-label">{{ __('1-blok fani') }} <span class="optional-tag">{{ __('3.1 ball') }}</span></label>
                            <select name="block1_science_id" class="select-control" required id="edit_dtm_test_block1_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('2-blok fani') }} <span class="optional-tag">{{ __('2.1 ball') }}</span></label>
                            <select name="block2_science_id" class="select-control" required id="edit_dtm_test_block2_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="180" required
                                id="edit_dtm_test_duration">
                        </div>
                    </div>

                    <div class="mb-16 form-grid form-grid-2">
                        @include('tests.partials.pricing-toggle', ['prefix' => 'edit_dtm_test'])
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_dtm_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_dtm_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-block-counts" data-qb-block-counts>
                        <span data-count="block1">{{ __('1-blok: 0/30') }}</span>
                        <span data-count="block2">{{ __('2-blok: 0/30') }}</span>
                        <span data-count="ona_tili">{{ __('Ona tili: 0/10') }}</span>
                        <span data-count="matematika">{{ __('Matematika: 0/10') }}</span>
                        <span data-count="tarix">{{ __('Tarix: 0/10') }}</span>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editDtmTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="editSertifikatTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editSertifikatTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-patch-check"></i> {{ __('Sertifikat testini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editSertifikatTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-3">
                        <div class="field">
                            <label class="field-label">{{ __('Fan') }}</label>
                            <select name="science_id" class="select-control" required id="edit_sertifikat_test_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Daraja') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <input type="text" name="level" class="text-control" id="edit_sertifikat_test_level">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="180" required
                                id="edit_sertifikat_test_duration">
                        </div>
                    </div>

                    <div class="mb-16 form-grid form-grid-2">
                        @include('tests.partials.pricing-toggle', ['prefix' => 'edit_sertifikat_test'])
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_sertifikat_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_sertifikat_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="mb-16 btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                    <div class="wq-section">
                        <div class="wq-section-head">
                            <div class="wq-section-title"><i class="bi bi-pencil-square"></i> {{ __('Yozma qism') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                        </div>
                        <div class="wq-list"></div>
                        <button type="button" class="btn-ghost wq-add-question">
                            <i class="bi bi-plus-lg"></i> {{ __("Yozma savol qo'shish") }}
                        </button>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editSertifikatTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="editLanguageExamTestModal">
        <div class="modal-box">
            <form action="" method="POST" enctype="multipart/form-data" class="qb-form" id="editLanguageExamTestForm">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <div class="modal-title"><i class="bi bi-translate"></i> {{ __('Til imtihonini tahrirlash') }}</div>
                    <button type="button" class="modal-close" data-modal-close="editLanguageExamTestModal"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-16 form-grid form-grid-3">
                        <div class="field">
                            <label class="field-label">{{ __('Til') }}</label>
                            <select name="science_id" class="select-control" required id="edit_language_exam_test_science_id">
                                @foreach ($sciences as $science)
                                    <option value="{{ $science->id }}">{{ $science->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Imtihon turi') }}</label>
                            <select name="exam_type" class="select-control" required id="edit_language_exam_test_exam_type">
                                @foreach (\App\Models\LanguageExamTest::EXAM_TYPES as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Daraja') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <input type="text" name="level" class="text-control" id="edit_language_exam_test_level">
                        </div>
                    </div>
                    <div class="mb-16 form-grid form-grid-2">
                        <div class="field">
                            <label class="field-label">{{ __('Davomiylik (daqiqa)') }}</label>
                            <input type="number" name="duration_minutes" class="text-control" min="1" max="240" required
                                id="edit_language_exam_test_duration">
                        </div>
                    </div>

                    <div class="mb-16 form-grid form-grid-2">
                        @include('tests.partials.pricing-toggle', ['prefix' => 'edit_language_exam_test'])
                    </div>
                    <div class="mb-16 form-grid">
                        <div class="mb-12 field">
                            <label class="field-label">{{ __('Test nomi') }}</label>
                            <input type="text" name="title" class="text-control" required id="edit_language_exam_test_title">
                        </div>
                        <div class="field">
                            <label class="field-label">{{ __('Tavsif') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></label>
                            <textarea name="description" class="text-control" rows="2" id="edit_language_exam_test_description"></textarea>
                        </div>
                    </div>
                    <div class="qb-list"></div>
                    <button type="button" class="mb-16 btn-ghost qb-add-question">
                        <i class="bi bi-plus-lg"></i> {{ __("Savol qo'shish") }}
                    </button>
                    <div class="wq-section">
                        <div class="wq-section-head">
                            <div class="wq-section-title"><i class="bi bi-pencil-square"></i> {{ __('Yozma qism') }} <span class="optional-tag">{{ __('ixtiyoriy') }}</span></div>
                        </div>
                        <div class="wq-list"></div>
                        <button type="button" class="btn-ghost wq-add-question">
                            <i class="bi bi-plus-lg"></i> {{ __("Yozma savol qo'shish") }}
                        </button>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-ghost" data-modal-close="editLanguageExamTestModal">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn-primary"><i class="bi bi-check-circle"></i> {{ __('Saqlash') }}</button>
                </div>
            </form>
        </div>
    </div>
