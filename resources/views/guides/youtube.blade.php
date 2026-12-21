@extends($isTeacher ? 'layouts.teacher' : 'layouts.student')

@section('title', __("YouTube video yo'riqnomasi"))

@section('content')
    @php
        $steps = [
            [
                'icon' => 'bi-upload',
                'title' => __("Videoni YouTube'ga yuklang"),
                'text' => __("studio.youtube.com saytiga kiring → \"Yaratish\" (Create) → \"Video yuklash\" (Upload videos) → videoni tanlang. Nom va tavsifni yozing."),
            ],
            [
                'icon' => 'bi-people',
                'title' => __('Auditoriyani belgilang'),
                'text' => __("\"Bu video bolalar uchunmi?\" savoliga \"Yo'q, bolalar uchun emas\" deb belgilang. \"Bolalar uchun\" deb belgilangan videolar boshqa saytlarda cheklangan holda ochiladi."),
            ],
            [
                'icon' => 'bi-code-slash',
                'title' => __("Boshqa saytlarda ko'rsatishga ruxsat bering"),
                'text' => __("\"Batafsil\" (Show more) bo'limida \"Videoni joylashtirishga ruxsat berish\" (Allow embedding) belgisi yoqilgan bo'lsin. Usiz video DarsQil sahifasida ochilmaydi."),
            ],
            [
                'icon' => 'bi-eye-slash',
                'title' => __("Ko'rinishni \"Unlisted\" qiling"),
                'text' => __("\"Ko'rinish\" (Visibility) qadamida \"Havola orqali\" (Unlisted) ni tanlang. Video YouTube qidiruvida chiqmaydi, faqat havolasi bor kishi ko'radi. \"Private\" tanlamang — o'quvchilar ko'ra olmaydi."),
            ],
            [
                'icon' => 'bi-link-45deg',
                'title' => __('Havolani nusxalang'),
                'text' => __("Saqlagandan keyin video havolasini nusxalang. youtube.com/watch?v=..., youtu.be/... yoki shorts havolalari ishlaydi."),
            ],
            [
                'icon' => 'bi-camera-reels',
                'title' => __("DarsQil'ga qo'shing"),
                'text' => __("\"Video dars joylash\" sahifasida mavzuni tanlang va havolani YouTube havolasi maydoniga qo'ying. Bir mavzuga bir nechta video qo'shish mumkin."),
            ],
        ];
    @endphp
    <div class="page">
        <div class="page-head fade-up">
            <div>
                <h1><i class="bi bi-youtube" style="color:#FF0033;"></i> {{ __("YouTube video yo'riqnomasi") }}</h1>
                <p class="page-sub">{{ __("Video darsingiz o'quvchilarga to'g'ri ko'rinishi uchun YouTube'da nimalarni sozlash kerak — 6 qadam.") }}</p>
            </div>
        </div>

        <div class="card yg-card fade-up">
            <ol class="yg-steps">
                @foreach ($steps as $step)
                    <li>
                        <span class="yg-step-icon"><i class="bi {{ $step['icon'] }}"></i></span>
                        <div>
                            <strong>{{ $step['title'] }}</strong>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="yg-grid">
            <div class="card yg-card fade-up">
                <h2><i class="bi bi-pencil-square"></i> {{ __('Video allaqachon yuklangan bo\'lsa') }}</h2>
                <p class="yg-muted">{{ __("YouTube Studio → \"Kontent\" (Content) → videoni toping → \"Ko'rinish\" ustunidan \"Unlisted\" ni tanlang. Joylashtirish ruxsatini videoni tahrirlash sahifasidagi \"Batafsil\" bo'limida tekshiring.") }}</p>
            </div>
            <div class="card yg-card fade-up">
                <h2><i class="bi bi-question-circle"></i> {{ __("Video ochilmayaptimi?") }}</h2>
                <ul class="yg-list">
                    <li>{{ __("Video \"Private\" emasligini tekshiring.") }}</li>
                    <li>{{ __('Joylashtirishga ruxsat yoqilganini tekshiring.') }}</li>
                    <li>{{ __("Video yangi yuklangan bo'lsa, YouTube uni qayta ishlab bo'lishini kuting.") }}</li>
                    <li>{{ __("Havolani \"Mening darslarim\" sahifasida almashtirish mumkin — darsdagi video ham almashadi.") }}</li>
                </ul>
            </div>
        </div>

        @if ($isTeacher)
            <a href="{{ route('lesson') }}" class="yg-btn fade-up"><i class="bi bi-camera-reels"></i> {{ __('Video dars joylashga qaytish') }}</a>
        @endif
    </div>

    <style>
        .yg-card { padding: 20px; margin-bottom: 18px; }
        .yg-card h2 { font-size: 1rem; font-weight: 800; margin: 0 0 10px; display: flex; align-items: center; gap: 8px; }
        .yg-card h2 i { color: var(--primary); }
        .yg-steps { list-style: none; margin: 0; padding: 0; display: grid; gap: 16px; counter-reset: yg; }
        .yg-steps li { display: flex; gap: 14px; align-items: flex-start; counter-increment: yg; }
        .yg-step-icon { position: relative; width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: var(--primary-soft); color: var(--primary); font-size: 1.05rem; }
        .yg-step-icon::after { content: counter(yg); position: absolute; top: -6px; right: -6px; width: 18px; height: 18px; border-radius: 50%; background: var(--primary); color: #fff; font-size: .66rem; font-weight: 800; display: flex; align-items: center; justify-content: center; }
        .yg-steps strong { display: block; font-size: .94rem; margin-bottom: 2px; }
        .yg-steps p, .yg-muted { margin: 0; color: var(--muted); font-size: .86rem; line-height: 1.55; }
        .yg-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 0 18px; }
        .yg-list { margin: 0; padding-left: 18px; display: grid; gap: 6px; color: var(--muted); font-size: .86rem; }
        .yg-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 12px; background: var(--primary); color: #fff; font-weight: 700; text-decoration: none; }
        .yg-btn:hover { color: #fff; filter: brightness(1.08); }
    </style>
@endsection
