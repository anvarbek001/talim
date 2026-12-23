        // ============================================================
        // BEPUL/PULLIK — narx ko'rsatish/yashirish (yaratish va
        // tahrirlash formalarining barchasi uchun umumiy)
        // ============================================================
        function setPricingMode(prefix, mode) {
            const toggle = document.querySelector('[data-pricing-toggle="' + prefix + '"]');
            const panel = document.querySelector('[data-pricing-panel="' + prefix + '"]');
            const input = document.getElementById(prefix + '_price');
            if (!toggle || !panel || !input) return;

            toggle.querySelectorAll('.mode-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.pricingMode === mode);
            });
            panel.style.display = mode === 'paid' ? '' : 'none';
            if (mode === 'free') input.value = 0;
        }

        document.querySelectorAll('[data-pricing-toggle]').forEach(toggle => {
            const prefix = toggle.dataset.pricingToggle;

            toggle.addEventListener('click', (e) => {
                const btn = e.target.closest('.mode-btn');
                if (btn) setPricingMode(prefix, btn.dataset.pricingMode);
            });

            const input = document.getElementById(prefix + '_price');
            setPricingMode(prefix, Number(input?.value) > 0 ? 'paid' : 'free');
        });
    
        // ============================================================
        // MAVZU SELECT — tanlangan mavzudan fan/sinf/bo'limni avtomatik
        // to'ldiradi (bo'lim/sinf alohida tanlanmaydi).
        // ============================================================
        (function() {
            const select = document.getElementById('topic_test_topic_id');
            if (!select) return;
            const scienceInput = document.getElementById('topic_test_science_id');
            const gradeInput = document.getElementById('topic_test_grade_id');
            const sectionInput = document.getElementById('topic_test_section_id');

            function sync() {
                const opt = select.options[select.selectedIndex];
                scienceInput.value = opt?.dataset.science || '';
                gradeInput.value = opt?.dataset.grade || '';
                sectionInput.value = opt?.dataset.section || '';
            }
            select.addEventListener('change', sync);
            sync();
        })();
    
        // ============================================================
        // TAB ALMASHTIRISH
        // ============================================================
        (function() {
            const tabs = document.querySelectorAll('.test-tab');
            const panels = document.querySelectorAll('[data-tab-panel]');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.toggle('active', t === tab));
                    panels.forEach(p => {
                        p.style.display = p.dataset.tabPanel === tab.dataset.tab ? '' : 'none';
                    });
                });
            });
        })();
    
        // ============================================================
        // SAVOLLAR REJIMI — "Qo'lda kiritish" / "Excel yuklash" toggle.
        // Faol bo'lmagan panel ichidagi maydonlar "disabled" qilinadi —
        // aks holda ular yashirin holda ham forma bilan birga yuboriladi
        // va serverdagi validatsiyani buzadi (masalan bo'sh "savol" matni).
        // ============================================================
        (function() {
            function setPanelState(panel, isActive) {
                panel.style.display = isActive ? '' : 'none';
                panel.querySelectorAll('input, textarea, select').forEach(el => {
                    el.disabled = !isActive;
                });
            }

            document.querySelectorAll('[data-qmode-toggle]').forEach(toggle => {
                const form = toggle.closest('form');
                const panels = form.querySelectorAll('[data-qmode-panel]');

                // Boshlang'ich holat — faqat aktiv (odatda "qo'lda kiritish")
                // panel yoqilgan, qolganlari o'chirilgan bo'lishi kerak.
                panels.forEach(p => setPanelState(p, p.dataset.qmodePanel === 'manual'));

                toggle.querySelectorAll('.mode-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        toggle.querySelectorAll('.mode-btn').forEach(b => b.classList.toggle('active', b === btn));
                        panels.forEach(p => setPanelState(p, p.dataset.qmodePanel === btn.dataset.mode));
                    });
                });
            });
        })();
    
        // ============================================================
        // EXCEL DROPZONE — savollar faylini sudrab tashlash / tanlash
        // orqali yuklash, tanlangan faylni chiroyli ko'rinishda ko'rsatish.
        // ============================================================
        window.initQuestionsDropzone = function(prefix) {
            const dropzone = document.getElementById(prefix + '_dropzone');
            const input = document.getElementById(prefix + '_questions_file');
            const list = document.getElementById(prefix + '_file_list');
            if (!dropzone || !input || !list) return;

            function humanSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            function render() {
                list.innerHTML = '';
                const file = input.files[0];
                if (!file) return;
                list.insertAdjacentHTML('beforeend', `
                    <div class="file-chip">
                        <i class="bi bi-file-earmark-spreadsheet file-icon"></i>
                        <span class="file-name">${file.name}</span>
                        <span class="file-size">${humanSize(file.size)}</span>
                        <i class="bi bi-x-lg remove-file" role="button"></i>
                    </div>
                `);
                list.querySelector('.remove-file').addEventListener('click', () => {
                    input.value = '';
                    render();
                });
            }

            input.addEventListener('change', render);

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
                if (e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    render();
                }
            });
        };
    
        // ============================================================
        // SAVOL/VARIANT QURUVCHISI — har bir "qb-form" ichida mustaqil
        // ishlaydi, name atributlarini questions[N][...] shaklida yozadi.
        // window.TestQuestionBuilder.initForm(form, initialQuestions) — tahrirlash
        // modallarini mavjud savollar bilan oldindan to'ldirish uchun ham ishlatiladi.
        // ============================================================
        (function() {
            const questionTpl = document.getElementById('qbQuestionTemplate');
            const optionTpl = document.getElementById('qbOptionTemplate');

            function buildOption(questionEl, qIndex, initialOption, isCorrect) {
                const oIndex = questionEl.dataset.optCounter ? parseInt(questionEl.dataset.optCounter, 10) : 0;
                questionEl.dataset.optCounter = oIndex + 1;

                const optEl = optionTpl.content.firstElementChild.cloneNode(true);
                const radio = optEl.querySelector('.qb-option-radio');
                const text = optEl.querySelector('.qb-option-text');
                radio.name = `questions[${qIndex}][correct]`;
                radio.value = oIndex;
                if (initialOption) {
                    text.value = initialOption.text;
                    radio.checked = !!isCorrect;
                } else if (oIndex === 0) {
                    radio.checked = true;
                }
                text.name = `questions[${qIndex}][options][${oIndex}][text]`;

                optEl.querySelector('.qb-remove-option').addEventListener('click', () => {
                    const options = questionEl.querySelectorAll('.qb-option');
                    if (options.length <= 2) {
                        showToast("Kamida 2 ta variant bo'lishi kerak", 'error');
                        return;
                    }
                    const wasChecked = radio.checked;
                    optEl.remove();
                    if (wasChecked) {
                        const first = questionEl.querySelector('.qb-option-radio');
                        if (first) first.checked = true;
                    }
                });

                questionEl.querySelector('.qb-options').appendChild(optEl);
            }

            // Savol rasmi: yangi fayl questions[N][image] sifatida yuboriladi,
            // tahrirlashda o'zgarmagan eski rasm esa questions[N][existing_image].
            function initQuestionImage(qEl, qIndex, initial) {
                const fileInput = qEl.querySelector('.qb-image-input');
                const existingInput = qEl.querySelector('.qb-image-existing');
                const preview = qEl.querySelector('.qb-image-preview');
                const img = preview.querySelector('img');
                const pickLabel = qEl.querySelector('.qb-image-pick span');

                fileInput.name = `questions[${qIndex}][image]`;
                existingInput.name = `questions[${qIndex}][existing_image]`;

                function show(url) {
                    img.src = url || '';
                    preview.hidden = !url;
                    pickLabel.textContent = url ? "Rasmni almashtirish" : "Rasm qo'shish";
                }

                if (initial && initial.image && initial.image_url) {
                    existingInput.value = initial.image;
                    show(initial.image_url);
                }

                fileInput.addEventListener('change', () => {
                    const file = fileInput.files[0];
                    if (!file) return;
                    if (file.size > 2 * 1024 * 1024) {
                        showToast("Rasm hajmi 2 MB dan oshmasligi kerak", 'error');
                        fileInput.value = '';
                        return;
                    }
                    existingInput.value = '';
                    show(URL.createObjectURL(file));
                });

                qEl.querySelector('.qb-image-remove').addEventListener('click', () => {
                    fileInput.value = '';
                    existingInput.value = '';
                    show(null);
                });
            }

            function renumber(list) {
                list.querySelectorAll('.qb-question').forEach((q, i) => {
                    q.querySelector('.qb-question-num').textContent = (i + 1) + '-savol';
                });
            }

            function initForm(form, initialQuestions, opts) {
                opts = opts || {};
                const list = form.querySelector('.qb-list');
                const addQuestionBtn = form.querySelector('.qb-add-question');
                const countsEl = form.querySelector('[data-qb-block-counts]');
                list.innerHTML = '';
                let qCounter = 0;

                const blockTotals = { block1: 30, block2: 30, ona_tili: 10, matematika: 10, tarix: 10 };
                const blockLabels = { block1: '1-blok', block2: '2-blok', ona_tili: 'Ona tili', matematika: 'Matematika', tarix: 'Tarix' };

                function updateCounts() {
                    if (!countsEl) return;
                    const counts = { block1: 0, block2: 0, ona_tili: 0, matematika: 0, tarix: 0 };
                    list.querySelectorAll('.qb-question').forEach(q => {
                        const blockSelect = q.querySelector('.qb-question-block');
                        if (!blockSelect) return;
                        if (blockSelect.value === '1') counts.block1++;
                        else if (blockSelect.value === '2') counts.block2++;
                        else if (blockSelect.value === '3') {
                            const subject = q.querySelector('.qb-question-subject')?.value;
                            if (subject && counts[subject] !== undefined) counts[subject]++;
                        }
                    });
                    Object.keys(blockTotals).forEach(key => {
                        const el = countsEl.querySelector(`[data-count="${key}"]`);
                        if (!el) return;
                        el.textContent = `${blockLabels[key]}: ${counts[key]}/${blockTotals[key]}`;
                        el.classList.toggle('qb-count-ok', counts[key] === blockTotals[key]);
                    });
                }

                function buildQuestion(initial) {
                    const qIndex = qCounter++;
                    const qEl = questionTpl.content.firstElementChild.cloneNode(true);
                    const textarea = qEl.querySelector('.qb-question-text');
                    textarea.name = `questions[${qIndex}][text]`;
                    if (initial) textarea.value = initial.text;
                    initQuestionImage(qEl, qIndex, initial);

                    if (opts.withBlocks) {
                        const meta = document.createElement('div');
                        meta.className = 'qb-block-meta';
                        meta.innerHTML = `
                            <div class="field">
                                <label class="field-label">Blok</label>
                                <select class="select-control qb-question-block">
                                    <option value="1">1-blok — asosiy fan (3.1 ball)</option>
                                    <option value="2">2-blok — qo'shimcha fan (2.1 ball)</option>
                                    <option value="3">3-blok — majburiy fan (1.1 ball)</option>
                                </select>
                            </div>
                            <div class="field qb-subject-field" style="display:none;">
                                <label class="field-label">Majburiy fan</label>
                                <select class="select-control qb-question-subject">
                                    <option value="ona_tili">Ona tili</option>
                                    <option value="matematika">Matematika</option>
                                    <option value="tarix">Tarix</option>
                                </select>
                            </div>
                        `;
                        const blockSelect = meta.querySelector('.qb-question-block');
                        const subjectField = meta.querySelector('.qb-subject-field');
                        const subjectSelect = meta.querySelector('.qb-question-subject');
                        blockSelect.name = `questions[${qIndex}][block]`;
                        subjectSelect.name = `questions[${qIndex}][subject]`;

                        function syncSubject() {
                            const isBlock3 = blockSelect.value === '3';
                            subjectField.style.display = isBlock3 ? '' : 'none';
                            subjectSelect.disabled = !isBlock3;
                        }

                        blockSelect.addEventListener('change', () => {
                            syncSubject();
                            updateCounts();
                        });
                        subjectSelect.addEventListener('change', updateCounts);

                        if (initial) {
                            blockSelect.value = initial.block || 1;
                            if (initial.subject) subjectSelect.value = initial.subject;
                        }
                        syncSubject();

                        qEl.querySelector('.qb-question-head').insertAdjacentElement('afterend', meta);
                    }

                    qEl.querySelector('.qb-remove-question').addEventListener('click', () => {
                        if (list.querySelectorAll('.qb-question').length <= 1) {
                            showToast('Kamida 1 ta savol bo\'lishi kerak', 'error');
                            return;
                        }
                        qEl.remove();
                        renumber(list);
                        updateCounts();
                    });

                    qEl.querySelector('.qb-add-option').addEventListener('click', () => buildOption(qEl, qIndex));

                    list.appendChild(qEl);

                    if (initial && Array.isArray(initial.options) && initial.options.length) {
                        initial.options.forEach((opt, i) => buildOption(qEl, qIndex, opt, i === initial.correct));
                    } else {
                        buildOption(qEl, qIndex);
                        buildOption(qEl, qIndex);
                    }
                    renumber(list);
                    updateCounts();
                }

                addQuestionBtn.onclick = () => buildQuestion();

                if (Array.isArray(initialQuestions) && initialQuestions.length) {
                    initialQuestions.forEach(q => buildQuestion(q));
                } else {
                    buildQuestion();
                }
            }

            window.TestQuestionBuilder = {
                initForm
            };

            document.querySelectorAll('.qb-form[data-qb-auto]').forEach(form => {
                initForm(form, [], { withBlocks: form.dataset.qbWithBlocks === '1' });
            });
        })();
    
        // ============================================================
        // YOZMA SAVOLLAR QURUVCHISI (Sertifikat testi) — written_questions[N][...]
        // window.WrittenQuestionBuilder.initForm(form, initialWritten) — tahrirlash
        // modalini mavjud yozma savollar bilan oldindan to'ldirish uchun ham ishlatiladi.
        // ============================================================
        (function() {
            const questionTpl = document.getElementById('wqQuestionTemplate');
            if (!questionTpl) return;

            function renumber(list) {
                list.querySelectorAll('.wq-question').forEach((q, i) => {
                    q.querySelector('.wq-question-num').textContent = (i + 1) + '-yozma savol';
                });
            }

            function initForm(form, initialWritten) {
                const list = form.querySelector('.wq-list');
                const addBtn = form.querySelector('.wq-add-question');
                if (!list || !addBtn) return;
                list.innerHTML = '';
                let wIndex = 0;

                function buildQuestion(initial) {
                    const index = wIndex++;
                    const qEl = questionTpl.content.firstElementChild.cloneNode(true);
                    const textarea = qEl.querySelector('.wq-question-text');
                    const scoreInput = qEl.querySelector('.wq-question-score');
                    textarea.name = `written_questions[${index}][text]`;
                    scoreInput.name = `written_questions[${index}][max_score]`;
                    if (initial) {
                        textarea.value = initial.text;
                        scoreInput.value = initial.max_score || 10;
                    }

                    qEl.querySelector('.wq-remove-question').addEventListener('click', () => {
                        qEl.remove();
                        renumber(list);
                    });

                    list.appendChild(qEl);
                    renumber(list);
                }

                addBtn.onclick = () => buildQuestion();

                if (Array.isArray(initialWritten)) {
                    initialWritten.forEach(w => buildQuestion(w));
                }
            }

            window.WrittenQuestionBuilder = {
                initForm
            };

            document.querySelectorAll('.qb-form[data-wq-auto]').forEach(form => initForm(form, []));
        })();
    
        // ============================================================
        // TESTNI TAHRIRLASH MODALLARI — "Tahrirlash" tugmasi bosilganda
        // mos modalni ochib, mavjud ma'lumotlar bilan to'ldiradi.
        // ============================================================
        (function() {
            const modals = {
                topic: document.getElementById('editTopicTestModal'),
                dtm: document.getElementById('editDtmTestModal'),
                sertifikat: document.getElementById('editSertifikatTestModal'),
                language_exam: document.getElementById('editLanguageExamTestModal'),
            };

            function openModal(el) {
                el.classList.add('show');
            }

            function closeModal(el) {
                el.classList.remove('show');
            }

            document.querySelectorAll('[data-modal-close]').forEach(btn => {
                btn.addEventListener('click', () => closeModal(document.getElementById(btn.dataset.modalClose)));
            });

            Object.values(modals).forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal(modal);
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                Object.values(modals).forEach(modal => {
                    if (modal.classList.contains('show')) closeModal(modal);
                });
            });

            function fillTopicModal(payload) {
                const form = document.getElementById('editTopicTestForm');
                window.TopicPicker?.reset('edit_topic_test_topic_id');
                document.getElementById('edit_topic_test_topic_id').value = payload.topic_id;
                document.getElementById('edit_topic_test_science_id').value = payload.science_id;
                document.getElementById('edit_topic_test_grade_id').value = payload.grade_id;
                document.getElementById('edit_topic_test_section_id').value = payload.section_id;
                document.getElementById('edit_topic_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_topic_test_title').value = payload.title;
                document.getElementById('edit_topic_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions);
            }

            function fillDtmModal(payload) {
                const form = document.getElementById('editDtmTestForm');
                document.getElementById('edit_dtm_test_block1_science_id').value = payload.block1_science_id;
                document.getElementById('edit_dtm_test_block2_science_id').value = payload.block2_science_id;
                document.getElementById('edit_dtm_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_dtm_test_price').value = payload.price;
                setPricingMode('edit_dtm_test', payload.price > 0 ? 'paid' : 'free');
                document.getElementById('edit_dtm_test_title').value = payload.title;
                document.getElementById('edit_dtm_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions, {
                    withBlocks: true
                });
            }

            function fillSertifikatModal(payload) {
                const form = document.getElementById('editSertifikatTestForm');
                document.getElementById('edit_sertifikat_test_science_id').value = payload.science_id;
                document.getElementById('edit_sertifikat_test_level').value = payload.level || '';
                document.getElementById('edit_sertifikat_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_sertifikat_test_price').value = payload.price;
                setPricingMode('edit_sertifikat_test', payload.price > 0 ? 'paid' : 'free');
                document.getElementById('edit_sertifikat_test_title').value = payload.title;
                document.getElementById('edit_sertifikat_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions);
                window.WrittenQuestionBuilder.initForm(form, payload.written_questions || []);
            }

            function fillLanguageExamModal(payload) {
                const form = document.getElementById('editLanguageExamTestForm');
                document.getElementById('edit_language_exam_test_science_id').value = payload.science_id;
                document.getElementById('edit_language_exam_test_exam_type').value = payload.exam_type;
                document.getElementById('edit_language_exam_test_level').value = payload.level || '';
                document.getElementById('edit_language_exam_test_duration').value = payload.duration_minutes;
                document.getElementById('edit_language_exam_test_price').value = payload.price;
                setPricingMode('edit_language_exam_test', payload.price > 0 ? 'paid' : 'free');
                document.getElementById('edit_language_exam_test_title').value = payload.title;
                document.getElementById('edit_language_exam_test_description').value = payload.description || '';
                window.TestQuestionBuilder.initForm(form, payload.questions);
                window.WrittenQuestionBuilder.initForm(form, payload.written_questions || []);
            }

            const editTopicSelect = document.getElementById('edit_topic_test_topic_id');
            editTopicSelect?.addEventListener('change', () => {
                const opt = editTopicSelect.options[editTopicSelect.selectedIndex];
                document.getElementById('edit_topic_test_science_id').value = opt?.dataset.science || '';
                document.getElementById('edit_topic_test_grade_id').value = opt?.dataset.grade || '';
                document.getElementById('edit_topic_test_section_id').value = opt?.dataset.section || '';
            });

            document.querySelectorAll('[data-action="edit-test"]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const kind = btn.dataset.kind;
                    const payload = JSON.parse(btn.dataset.payload);
                    const modal = modals[kind];
                    if (!modal) return;

                    const form = modal.querySelector('form');
                    form.action = btn.dataset.updateUrl;

                    if (kind === 'topic') fillTopicModal(payload);
                    else if (kind === 'dtm') fillDtmModal(payload);
                    else if (kind === 'sertifikat') fillSertifikatModal(payload);
                    else if (kind === 'language_exam') fillLanguageExamModal(payload);

                    openModal(modal);
                });
            });
        })();
    
