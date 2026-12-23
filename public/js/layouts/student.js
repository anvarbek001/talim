        const root = document.documentElement;

        const sheet = document.getElementById('bottomSheet');
        const sheetOverlay = document.getElementById('sheetOverlay');
        const moreBtn = document.getElementById('moreBtn');

        function openSheet() {
            sheet.classList.add('show');
            sheetOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeSheet() {
            sheet.classList.remove('show');
            sheetOverlay.classList.remove('show');
            document.body.style.overflow = '';
        }
        moreBtn?.addEventListener('click', openSheet);
        sheetOverlay?.addEventListener('click', closeSheet);
        const toggleBtn = document.getElementById('themeToggle');
        const saved = localStorage.getItem('darsqil-theme');
        if (saved) root.setAttribute('data-theme', saved);

        toggleBtn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            localStorage.setItem('darsqil-theme', next);
        });
    
        // Test vaqti: 1 soatdan ko'p bo'lsa "1:05:09", aks holda "05:09".
        window.formatTestTime = function(totalSeconds) {
            const h = Math.floor(totalSeconds / 3600);
            const m = Math.floor((totalSeconds % 3600) / 60);
            const s = totalSeconds % 60;
            const mm = String(m).padStart(2, '0');
            const ss = String(s).padStart(2, '0');
            return h > 0 ? h + ':' + mm + ':' + ss : mm + ':' + ss;
        };

        // Yakunlanmagan test banneri — vaqt boshqa sahifalarda ham jonli kamayib boradi.
        (function() {
            const banner = document.getElementById('activeTestBanner');
            if (!banner) return;

            const timer = banner.querySelector('#activeTestTimer span');
            const note = document.getElementById('activeTestNote');
            const btn = document.getElementById('activeTestBtn');
            const deadline = Date.now() + parseInt(banner.dataset.remaining, 10) * 1000;

            function tick() {
                const remaining = Math.max(0, Math.round((deadline - Date.now()) / 1000));
                timer.textContent = window.formatTestTime(remaining);
                banner.classList.toggle('is-danger', remaining > 0 && remaining <= 300);

                if (remaining === 0) {
                    banner.classList.add('is-expired');
                    note.textContent = 'Vaqt tugadi — belgilagan javoblaringiz bilan yakunlang.';
                    btn.innerHTML = '<i class="bi bi-check2-circle"></i> Yakunlash';
                    clearInterval(interval);
                }
            }

            const interval = setInterval(tick, 1000);
            tick();
        })();
    
