{{--
    Pullik material himoyasi (kitob, dars, test). Faqat himoya kerak bo'lganda
    qo'shiladi — qarang: App\Services\ContentProtection.

    @param string $watermark  Suv belgisi matni (foydalanuvchi ismi + ID).

    Brauzer ichida qilish mumkin bo'lgan hamma narsa: nusxa olish, o'ng tugma,
    belgilash, sudrab olish, saqlash/chop etish, dasturchi vositalari
    tugmalari, PrintScreen va oynadan chiqishda (Snipping Tool, boshqa
    dasturga o'tish) material yashiriladi. Telefon skrinshoti va tashqi
    kamera kabi narsalarni veb-sahifa to'liq to'sa olmaydi — shuning uchun
    har bir ekranga o'quvchining ismi va ID'si suv belgisi bo'lib tushadi.
--}}
<div class="cg-watermark" data-cg-watermark aria-hidden="true"></div>
<div class="cg-shield" data-cg-shield aria-hidden="true">
    <div class="cg-shield-box">
        <i class="bi bi-shield-lock-fill"></i>
        <strong>{{ __('Himoyalangan material') }}</strong>
        <span>{{ __("Bu pullik material. Nusxa olish, skrinshot va ekran yozuvi taqiqlangan. Davom etish uchun sahifaga qayting.") }}</span>
    </div>
</div>

<style>
    body.cg-on,
    body.cg-on *:not(input):not(textarea):not([contenteditable="true"]) {
        -webkit-user-select: none !important;
        user-select: none !important;
        -webkit-touch-callout: none !important;
    }

    body.cg-on img,
    body.cg-on canvas,
    body.cg-on video {
        -webkit-user-drag: none;
        user-drag: none;
    }

    .cg-watermark {
        position: fixed;
        inset: -50%;
        z-index: 2147483000;
        pointer-events: none;
        opacity: .2;
        background-repeat: repeat;
        transform: rotate(-24deg);
        transition: background-position 1.2s ease;
    }

    .cg-shield {
        position: fixed;
        inset: 0;
        z-index: 2147483600;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: #000;
    }

    body.cg-shielded .cg-shield {
        display: flex;
    }

    /* To'liq ekranga chiqarilgan blok ichida ham qatlamlar butun ekranni qoplaydi */
    :fullscreen > .cg-watermark,
    :fullscreen > .cg-shield {
        position: fixed;
    }

    .cg-shield-box {
        max-width: 420px;
        text-align: center;
        color: #fff;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: .9rem;
    }

    .cg-shield-box i {
        font-size: 2.4rem;
        color: #F2A93B;
    }

    .cg-shield-box strong {
        font-size: 1.1rem;
    }

    @media print {
        body.cg-on > *:not(.cg-shield) {
            display: none !important;
        }

        body.cg-on .cg-shield {
            display: flex !important;
            position: static;
        }
    }
</style>

<script>
    (function () {
        const watermarkText = @js($watermark);
        const body = document.body;
        const editable = el => el && (el.closest('input, textarea, [contenteditable="true"]') !== null);

        body.classList.add('cg-on');

        // To'liq ekran rejimida brauzer faqat to'liq ekranga chiqarilgan
        // elementni ko'rsatadi — suv belgisi va qora parda ham o'sha element
        // ichida turishi kerak, aks holda to'liq ekranda himoya yo'qoladi.
        const fullscreenElement = () => document.fullscreenElement || document.webkitFullscreenElement || null;
        const host = () => fullscreenElement() || body;
        const shieldBox = document.querySelector('[data-cg-shield]');

        function placeGuardLayers() {
            const target = host();
            const mark = document.querySelector('[data-cg-watermark]');

            if (shieldBox && shieldBox.parentNode !== target) {
                target.appendChild(shieldBox);
            }
            if (mark && mark.parentNode !== target) {
                target.appendChild(mark);
            }
        }

        placeGuardLayers();

        /* ---------- Suv belgisi ---------- */
        function watermarkImage() {
            const stamp = new Date().toLocaleString();
            const escape = s => String(s).replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
            // Ikki qatlam: oq hoshiya + to'q matn — oq sahifada ham, to'q
            // (qora/ko'k) sahifada ham suv belgisi bir xil ko'rinadi.
            const line = (y, size, weight, text) =>
                `<text x="10" y="${y}" font-family="Arial, sans-serif" font-size="${size}" font-weight="${weight}"
                    fill="#1b1f3b" stroke="#ffffff" stroke-width="3" stroke-linejoin="round" paint-order="stroke">${text}</text>`;
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="360" height="170">
                ${line(70, 15, 700, escape(watermarkText))}
                ${line(92, 12, 400, escape(stamp))}
            </svg>`;

            return `url("data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}")`;
        }

        function ensureWatermark() {
            let mark = document.querySelector('[data-cg-watermark]');

            if (!mark) {
                mark = document.createElement('div');
                mark.className = 'cg-watermark';
                mark.setAttribute('data-cg-watermark', '');
                mark.setAttribute('aria-hidden', 'true');
                host().appendChild(mark);
            }

            if (mark.parentNode !== host()) {
                host().appendChild(mark);
            }

            // Faqat yashirish urinishlarini bekor qilamiz — joylashuvi saqlanadi
            // (aks holda har 15 soniyada sakrab, "o'chib-yonib" turadi).
            mark.style.display = '';
            mark.style.opacity = '';
            mark.style.visibility = '';
            mark.style.backgroundImage = watermarkImage();

            return mark;
        }

        ensureWatermark();

        ['fullscreenchange', 'webkitfullscreenchange'].forEach(type => document.addEventListener(type, () => {
            placeGuardLayers();
            ensureWatermark();
        }));

        // Suv belgisi joyini vaqti-vaqti bilan siljitib turamiz (ekran yozuvidan
        // kesib olib tashlash qiyinlashadi) va vaqtni yangilaymiz.
        setInterval(() => {
            const mark = ensureWatermark();
            mark.style.backgroundPosition = `${Math.floor(Math.random() * 300)}px ${Math.floor(Math.random() * 160)}px`;
        }, 15000);

        // Kimdir dasturchi vositalari orqali suv belgisini o'chirsa yoki
        // yashirsa — qayta tiklanadi va material yopiladi.
        new MutationObserver(() => {
            const mark = document.querySelector('[data-cg-watermark]');
            const hidden = !mark || mark.style.display === 'none' || mark.style.opacity === '0' || mark.style.visibility === 'hidden';

            if (hidden) {
                shield(true);
                ensureWatermark();
            }

            if (!body.classList.contains('cg-on')) {
                body.classList.add('cg-on');
            }
        }).observe(body, {childList: true, subtree: true, attributes: true, attributeFilter: ['class', 'style']});

        /* ---------- Ekranni yashirish ---------- */
        const BLACKOUT_MS = 2000;
        const isMac = /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent || '');
        let shieldTimer = null;

        function shield(on, autoHideMs) {
            body.classList.toggle('cg-shielded', on);
            clearTimeout(shieldTimer);

            if (on && autoHideMs) {
                shieldTimer = setTimeout(() => {
                    if (document.hasFocus()) {
                        body.classList.remove('cg-shielded');
                    }
                }, autoHideMs);
            }
        }

        function wipeClipboard() {
            try {
                navigator.clipboard && navigator.clipboard.writeText('');
            } catch (e) {}
        }

        // Oynadan chiqildi (Snipping Tool, boshqa dastur, yangi tab) — material
        // yashiriladi. YouTube pleeri ichiga bosilganda esa (u ham fokusni
        // oladi) yashirmaymiz.
        window.addEventListener('blur', () => {
            setTimeout(() => {
                if (document.activeElement && document.activeElement.tagName === 'IFRAME') {
                    return;
                }
                shield(true);
            }, 0);
        });
        window.addEventListener('focus', () => shield(false));
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                shield(true);
            }
        });
        window.addEventListener('beforeprint', () => shield(true));
        window.addEventListener('afterprint', () => shield(false));

        /* ---------- Nusxa, o'ng tugma, sudrash ---------- */
        document.addEventListener('contextmenu', e => e.preventDefault(), true);
        document.addEventListener('dragstart', e => e.preventDefault(), true);
        document.addEventListener('selectstart', e => {
            if (!editable(e.target)) {
                e.preventDefault();
            }
        }, true);

        ['copy', 'cut'].forEach(type => document.addEventListener(type, e => {
            if (editable(e.target)) {
                return;
            }
            e.preventDefault();
            if (e.clipboardData) {
                e.clipboardData.setData('text/plain', '');
            }
        }, true));

        /* ---------- Klaviatura ---------- */
        window.addEventListener('keydown', e => {
            const key = (e.key || '').toLowerCase();
            const mod = e.ctrlKey || e.metaKey;

            if (key === 'printscreen') {
                e.preventDefault();
                wipeClipboard();
                shield(true, BLACKOUT_MS);
                return;
            }

            // Skrinshot tugmalari birikmasining BIRINCHI tugmasidayoq ekran
            // qoraytiriladi — OS skrinshotni oxirgi tugmada oladi, shu payt
            // ekranda allaqachon qora oyna turadi:
            //  - Windows: Win tugmasi (Win+Shift+S, Win+PrtSc, Win+Alt+PrtSc, Win+G)
            //  - macOS: Cmd+Shift (Cmd+Shift+3/4/5)
            if (!isMac && (key === 'meta' || key === 'os')) {
                shield(true, BLACKOUT_MS);
                return;
            }

            if (isMac && ((key === 'shift' && e.metaKey) || (key === 'meta' && e.shiftKey))) {
                shield(true, BLACKOUT_MS);
                return;
            }

            // F12 va dasturchi vositalari / manba kodi
            if (key === 'f12' || (mod && e.shiftKey && ['i', 'j', 'c', 'k'].includes(key)) || (mod && e.altKey && ['i', 'j', 'c', 'u'].includes(key))) {
                e.preventDefault();
                return;
            }

            // macOS skrinshot (Cmd+Shift+3/4/5) va Windows Snipping (Win+Shift+S)
            if ((e.metaKey && e.shiftKey && ['3', '4', '5', '6', 's'].includes(key)) || (e.shiftKey && key === 's' && e.getModifierState && e.getModifierState('OS'))) {
                shield(true, BLACKOUT_MS);
                return;
            }

            if (mod && ['s', 'p', 'u', 'o'].includes(key)) {
                e.preventDefault();
                return;
            }

            if (mod && ['c', 'x', 'a'].includes(key) && !editable(e.target)) {
                e.preventDefault();
            }
        }, true);

        window.addEventListener('keyup', e => {
            if ((e.key || '').toLowerCase() === 'printscreen') {
                wipeClipboard();
                shield(true, BLACKOUT_MS);
            }
        }, true);
    })();
</script>
