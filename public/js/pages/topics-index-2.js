        // MAVZUNI TAHRIRLASH — bitta modal; forma manzili bosilgan tugmadan olinadi.
        (function() {
            const modal = document.getElementById('editTopicModal');
            const form = document.getElementById('editTopicForm');
            if (!modal || !form) return;

            function openModal(btn) {
                form.action = btn.dataset.updateUrl;
                document.getElementById('edit_topic_id').value = btn.dataset.topicId;
                document.getElementById('edit_topic_title').value = btn.dataset.topicTitle;
                document.getElementById('edit_topic_description').value = btn.dataset.topicDescription || '';
                document.getElementById('edit_science_id').value = btn.dataset.scienceId;
                document.getElementById('edit_grade_id').value = btn.dataset.gradeId;
                document.getElementById('edit_section_id').value = btn.dataset.sectionId;
                modal.classList.add('show');
            }

            function closeModal() {
                modal.classList.remove('show');
            }

            document.querySelectorAll('[data-action="edit-topic"]').forEach(btn => {
                btn.addEventListener('click', () => openModal(btn));
            });
            document.getElementById('editTopicClose').addEventListener('click', closeModal);
            document.getElementById('editTopicCancel').addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
            });
        })();

        // MAVZULAR FILTRI — fan, sinf va qidiruv; tanlov brauzerda eslab qolinadi.
        (function() {
            const chips = document.querySelectorAll('[data-filter-science]');
            if (!chips.length) return;
            const gradeSelect = document.querySelector('[data-filter-grade]');
            const searchInput = document.querySelector('[data-filter-search]');
            const emptyHint = document.querySelector('[data-topics-empty]');
            const storageKey = 'lessons.topicsFilter';
            let science = 'all';

            try {
                const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
                if (saved.science && document.querySelector('[data-filter-science="' + saved.science + '"]')) science = saved.science;
                if (saved.grade && gradeSelect.querySelector('option[value="' + saved.grade + '"]')) gradeSelect.value = saved.grade;
            } catch (e) {}

            function apply() {
                const grade = gradeSelect.value;
                const query = searchInput.value.trim().toLowerCase();
                let visibleTopics = 0;

                chips.forEach(chip => chip.classList.toggle('is-active', chip.dataset.filterScience === science));

                document.querySelectorAll('[data-science-group]').forEach(group => {
                    let groupVisible = 0;
                    const scienceMatch = science === 'all' || group.dataset.scienceGroup === science;

                    group.querySelectorAll('[data-section-block]').forEach(block => {
                        let blockVisible = 0;
                        const gradeMatch = grade === 'all' || block.dataset.grade === grade;

                        block.querySelectorAll('.topic-row').forEach(row => {
                            const show = scienceMatch && gradeMatch && (!query || row.dataset.search.includes(query));
                            row.hidden = !show;
                            if (show) blockVisible++;
                        });

                        block.hidden = blockVisible === 0;
                        // Qidiruvda mos mavzusi bor bo'limlar o'zi ochiladi.
                        if (query) setOpen(block, blockVisible > 0);
                        groupVisible += blockVisible;
                    });

                    group.hidden = groupVisible === 0;
                    visibleTopics += groupVisible;
                });

                emptyHint.hidden = visibleTopics > 0;
                if (typeof toggleAllBtn !== 'undefined') syncToggleAll();
                try {
                    localStorage.setItem(storageKey, JSON.stringify({ science: science, grade: gradeSelect.value }));
                } catch (e) {}
            }

            // ── Bo'limlarni ochish/yopish ─────────────────────────────
            const openKey = 'lessons.openSections';
            const toggleAllBtn = document.querySelector('[data-toggle-all-sections]');
            let openIds = [];
            try { openIds = JSON.parse(localStorage.getItem(openKey) || '[]'); } catch (e) {}

            function setOpen(block, open) {
                block.classList.toggle('is-open', open);
                block.querySelector('[data-section-toggle]').setAttribute('aria-expanded', open ? 'true' : 'false');
                const folder = block.querySelector('.section-block-title i');
                if (folder) folder.className = open ? 'bi bi-folder2-open' : 'bi bi-folder2';
            }

            function rememberOpen() {
                const ids = Array.from(document.querySelectorAll('[data-section-block].is-open')).map(b => b.dataset.sectionId);
                try { localStorage.setItem(openKey, JSON.stringify(ids)); } catch (e) {}
                syncToggleAll();
            }

            function syncToggleAll() {
                const visible = Array.from(document.querySelectorAll('[data-section-block]')).filter(b => !b.hidden);
                const allOpen = visible.length > 0 && visible.every(b => b.classList.contains('is-open'));
                toggleAllBtn.dataset.state = allOpen ? 'open' : 'closed';
                toggleAllBtn.querySelector('span').textContent = allOpen ? 'Hammasini yopish' : 'Hammasini ochish';
                toggleAllBtn.querySelector('i').className = allOpen ? 'bi bi-arrows-collapse' : 'bi bi-arrows-expand';
            }

            document.querySelectorAll('[data-section-block]').forEach(block => {
                setOpen(block, openIds.includes(block.dataset.sectionId));
                const head = block.querySelector('[data-section-toggle]');
                const toggle = (e) => {
                    if (e.target.closest('[data-action]')) return; // narx tugmasi bo'limni ochib-yopmasin
                    setOpen(block, !block.classList.contains('is-open'));
                    rememberOpen();
                };
                head.addEventListener('click', toggle);
                head.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggle(e);
                    }
                });
            });

            toggleAllBtn.addEventListener('click', () => {
                const open = toggleAllBtn.dataset.state !== 'open';
                document.querySelectorAll('[data-section-block]').forEach(block => {
                    if (!block.hidden) setOpen(block, open);
                });
                rememberOpen();
            });

            chips.forEach(chip => chip.addEventListener('click', () => {
                science = chip.dataset.filterScience;
                apply();
            }));
            gradeSelect.addEventListener('change', apply);
            searchInput.addEventListener('input', () => {
                apply();
                // Qidiruv tozalansa — avval o'zingiz ochgan bo'limlar holatiga qaytadi.
                if (!searchInput.value.trim()) {
                    let saved = [];
                    try { saved = JSON.parse(localStorage.getItem(openKey) || '[]'); } catch (e) {}
                    document.querySelectorAll('[data-section-block]').forEach(b => setOpen(b, saved.includes(b.dataset.sectionId)));
                }
                syncToggleAll();
            });
            apply();
            syncToggleAll();
        })();
    
