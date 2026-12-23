            const sheet = document.getElementById('bottomSheet');
            const sheetOverlay = document.getElementById('sheetOverlay');

            document.getElementById('moreBtn')?.addEventListener('click', () => {
                sheet.classList.add('show');
                sheetOverlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            });
            sheetOverlay?.addEventListener('click', () => {
                sheet.classList.remove('show');
                sheetOverlay.classList.remove('show');
                document.body.style.overflow = '';
            });

            const root = document.documentElement;
            const toggleBtn = document.getElementById('themeToggle');
            const saved = localStorage.getItem('darsqil-theme');
            if (saved) root.setAttribute('data-theme', saved);

            toggleBtn.addEventListener('click', () => {
                const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                localStorage.setItem('darsqil-theme', next);
            });
        
