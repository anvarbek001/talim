            // Theme toggle
            const root = document.documentElement;

            // Mobile "more" bottom sheet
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

            // Animated count-up numbers
            document.querySelectorAll('.stat-num[data-count]').forEach(el => {
                const target = parseInt(el.getAttribute('data-count'), 10);
                const duration = 1100;
                const start = performance.now();

                function frame(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const value = Math.floor(eased * target);
                    el.textContent = value.toLocaleString('fr-FR').replace(/,/g, ' ');
                    if (progress < 1) requestAnimationFrame(frame);
                    else el.textContent = target.toLocaleString('fr-FR').replace(/,/g, ' ');
                }
                requestAnimationFrame(frame);
            });
        
