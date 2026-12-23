            (function () {
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const supportsObserver = 'IntersectionObserver' in window;

                // Scroll paytida bloklarning paydo bo'lishi.
                const revealItems = document.querySelectorAll('.reveal');
                if (supportsObserver && !reduceMotion) {
                    const revealObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                revealObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                    revealItems.forEach((el) => revealObserver.observe(el));
                } else {
                    revealItems.forEach((el) => el.classList.add('is-visible'));
                }

                // Statistik raqamlarni 0 dan sanab chiqish.
                const formatNumber = (n) => n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
                const animateCounter = (el) => {
                    const target = parseInt(el.dataset.count, 10) || 0;
                    if (target === 0) { el.textContent = '0'; return; }
                    const duration = 1600;
                    const start = performance.now();
                    const step = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        el.textContent = formatNumber(Math.round(target * (1 - Math.pow(1 - progress, 3))));
                        if (progress < 1) { requestAnimationFrame(step); }
                    };
                    requestAnimationFrame(step);
                };
                if (supportsObserver && !reduceMotion) {
                    const counterObserver = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                animateCounter(entry.target);
                                counterObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.5 });
                    document.querySelectorAll('[data-count]').forEach((el) => {
                        el.textContent = '0';
                        counterObserver.observe(el);
                    });
                }

                // Navbar soyasi va "yuqoriga" tugmasi.
                const nav = document.getElementById('mainNav');
                const toTop = document.getElementById('backToTop');
                let ticking = false;
                const onScroll = () => {
                    if (ticking) { return; }
                    ticking = true;
                    requestAnimationFrame(() => {
                        const y = window.scrollY;
                        nav.classList.toggle('is-scrolled', y > 10);
                        toTop.classList.toggle('show', y > 600);
                        ticking = false;
                    });
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
                toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

                // Fikr matni uzunligi hisoblagichi.
                const message = document.getElementById('fb-message');
                const counter = document.getElementById('fb-count');
                if (message && counter) {
                    const update = () => { counter.textContent = message.value.length; };
                    message.addEventListener('input', update);
                    update();
                }
            })();
        
