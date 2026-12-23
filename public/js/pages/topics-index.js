        (function() {
            const toggle = document.getElementById('sectionModeToggle');
            const newPanel = document.getElementById('sectionNewPanel');
            const existingPanel = document.getElementById('sectionExistingPanel');
            let science = document.getElementById('science');
            let grade = document.getElementById('grade');

            const sectionTitleInput = document.getElementById('section_title');
            const sectionIdSelect = document.getElementById('section_id_select');

            function setMode(mode) {
                toggle.querySelectorAll('.mode-btn').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.mode === mode);
                });

                if (mode === 'new') {
                    newPanel.style.display = '';
                    existingPanel.style.display = 'none';
                    sectionTitleInput.required = true;
                    sectionIdSelect.required = false;
                    science.value = '';
                    grade.value = '';
                    sectionIdSelect.value = '';
                } else {
                    newPanel.style.display = 'none';
                    existingPanel.style.display = '';
                    sectionTitleInput.required = false;
                    sectionIdSelect.required = true;
                    science.value = '';
                    grade.value = '';
                    sectionIdSelect.value = '';
                }
            }

            toggle.addEventListener('click', (e) => {
                const btn = e.target.closest('.mode-btn');
                if (btn) setMode(btn.dataset.mode);
            });

            // Boshlang'ich holat: agar oldingi validatsiyadan qaytgan
            // "section_id" tanlangan bo'lsa, "mavjud" rejimida ochiladi.
            setMode(sectionIdSelect.value ? 'existing' : 'new');
        })();
    
