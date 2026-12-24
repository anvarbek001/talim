@extends($isTeacher ? 'layouts.teacher' : 'layouts.student')

@section('title', $group->name)

@section('content')
    <div class="page">

        <div class="page-head fade-up mine-head">
            <div>
                <h1>{{ $group->name }}</h1>
                <p class="page-sub">
                    {{ $group->science->title ?? "Fan belgilanmagan" }} ·
                    {{ $group->members->count() }} a'zo ·
                    O'qituvchi: {{ $group->teacher->name }}
                </p>
                @if ($group->description)
                    <p class="page-sub">{{ $group->description }}</p>
                @endif
            </div>
            @if ($isTeacher)
                <form method="POST" action="{{ route('groups.destroy', $group) }}"
                    onsubmit="return confirm(@js(__("Guruhni o'chirmoqchimisiz? Bu amalni ortga qaytarib bo'lmaydi.")));">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger-outline"><i class="bi bi-trash"></i> {{ __("Guruhni o'chirish") }}</button>
                </form>
            @endif
        </div>

        @if (session('success'))
            <div class="mine-alert fade-up"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mine-alert mine-alert-danger fade-up"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif

        @if ($isLocked ?? false)
            <div class="group-locked-banner fade-up">
                <i class="bi bi-lock-fill"></i>
                <div>
                    <strong>{{ __('Guruh vaqtincha yopiq') }}</strong>
                    <span>{{ __("Obunangiz tugagani uchun bu guruh qulflandi. O'quvchilar va darslar tarixi saqlanib turibdi — tarifni yangilasangiz, guruh avtomatik ochiladi.") }}</span>
                </div>
                <a href="{{ route('teacher-plans.index') }}" class="btn-primary btn-sm">{{ __('Obunani yangilash') }}</a>
            </div>
        @endif

        <div class="group-grid-2">
            <div class="group-col">
                @include('groups.partials.assignments')

                {{-- JONLI DARSLAR --}}
                <div class="panel fade-up">
                    <div class="panel-head">
                        <h2><i class="bi bi-camera-video-fill"></i> {{ __('Jonli darslar') }}</h2>
                    </div>

                    @if ($isTeacher && ! ($isLocked ?? false))
                        @if ($liveLimit)
                            @php
                                $people = $group->members->count() + 1;
                            @endphp
                            <div class="live-limit {{ $liveLimit['remaining'] === 0 ? 'is-empty' : '' }}">
                                <div class="live-limit-head">
                                    <strong>{{ __('Bu oy qolgan bepul limit') }}</strong>
                                    <span>{{ number_format($liveLimit['remaining'], 0, '.', ' ') }} / {{ number_format($liveLimit['limit'], 0, '.', ' ') }}</span>
                                </div>
                                <progress max="{{ $liveLimit['limit'] }}" value="{{ $liveLimit['remaining'] }}" aria-label="{{ __('Bu oy qolgan bepul limit') }}"></progress>
                                <p>
                                    @if ($liveLimit['remaining'] === 0)
                                        {{ __("Limit tugadi: yangi dars keyingi oyning 1-sanasidan yoki obuna bilan boshlanadi.") }}
                                    @else
                                        {{ __("Ishtirokchi-daqiqa: darsdagi har bir kishining har daqiqasi sanaladi. Hamma qatnashsa (:people kishi), taxminan :minutes daqiqa darsga yetadi.", ['people' => $people, 'minutes' => intdiv($liveLimit['remaining'], $people)]) }}
                                    @endif
                                    <a href="{{ route('teacher-plans.index') }}">{{ __('Obuna bilan limit yo\'q') }}</a>
                                </p>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('live-sessions.store', $group) }}" class="task-form">
                            @csrf
                            <label class="task-field is-wide">
                                <span>{{ __('Dars mavzusi') }}</span>
                                <input type="text" name="title" placeholder="{{ __('Masalan: Kvadrat tenglamalar') }}" required value="{{ old('title') }}">
                            </label>
                            <label class="task-field">
                                <span>{{ __('Vaqti (ixtiyoriy)') }}</span>
                                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}">
                            </label>
                            <button type="submit" class="btn-primary"><i class="bi bi-lightning-fill"></i> {{ __('Boshlash / rejalashtirish') }}</button>
                        </form>
                        <p class="hint-text">{{ __("Vaqtni bo'sh qoldirsangiz, darsni darhol boshlaysiz. Vaqt tanlasangiz, dars shu vaqtga rejalashtiriladi va uni istalgan payt «Boshlash» tugmasi bilan ochasiz.") }}</p>
                        @error('title')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                        @error('scheduled_at')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    @endif

                    @if ($sessions->isEmpty())
                        <div class="task-empty"><i class="bi bi-camera-video"></i> {{ __('Hali dars rejalashtirilmagan.') }}</div>
                    @else
                        <div class="task-list">
                            @foreach ($sessions as $session)
                                @php
                                    [$tone, $icon, $status] = match ($session->status) {
                                        'live' => ['live', 'bi-broadcast', __('Hozir jonli efirda')],
                                        'scheduled' => ['open', 'bi-camera-video', __('Kutilmoqda')],
                                        'ended' => ['done', 'bi-check2-circle', __('Yakunlangan')],
                                        default => ['off', 'bi-slash-circle', __('Bekor qilingan')],
                                    };
                                @endphp
                                <article class="task-card is-{{ $tone }}">
                                    <span class="task-icon"><i class="bi {{ $icon }}"></i></span>
                                    <div class="task-body">
                                        <div class="task-top">
                                            <h3>{{ $session->title }}</h3>
                                            <span class="task-chip">{{ $status }}</span>
                                        </div>
                                        <div class="task-meta">
                                            @if ($session->status === 'ended')
                                                <span><i class="bi bi-clock-history"></i> {{ $session->ended_at?->diffForHumans() }}</span>
                                            @elseif ($session->scheduled_at)
                                                <span><i class="bi bi-calendar-event"></i> {{ $session->scheduled_at->format('d.m.Y H:i') }}</span>
                                            @elseif ($session->status === 'scheduled')
                                                <span><i class="bi bi-clock"></i> {{ __('Istalgan vaqtda boshlanishi mumkin') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="task-actions">
                                        @if ($session->canJoin() && ! ($isLocked ?? false))
                                            <a href="{{ route('live-sessions.room', $session) }}" class="btn-primary btn-sm">
                                                <i class="bi bi-box-arrow-in-right"></i> {{ __("Qo'shilish") }}
                                            </a>
                                        @endif
                                        @if ($isTeacher && $session->status === 'scheduled')
                                            <form method="POST" action="{{ route('live-sessions.cancel', $session) }}">
                                                @csrf
                                                <button type="submit" class="btn-secondary btn-sm">{{ __('Bekor qilish') }}</button>
                                            </form>
                                        @endif
                                        @if ($isTeacher && $session->status === 'live')
                                            <form method="POST" action="{{ route('live-sessions.end', $session) }}"
                                                onsubmit="return confirm(@js(__('Darsni hammaga yakunlaysizmi?')));">
                                                @csrf
                                                <button type="submit" class="btn-danger-outline btn-sm">{{ __('Yakunlash') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="group-col">
                @if ($isTeacher && ! ($isLocked ?? false))
                    {{-- TAKLIF QILISH --}}
                    <div class="panel fade-up">
                        <div class="panel-head"><h2><i class="bi bi-person-plus-fill"></i> {{ __("O'quvchi qo'shish") }}</h2></div>

                        <label class="hint-label">{{ __('Taklif havolasi') }}</label>
                        <div class="copy-row">
                            <input type="text" readonly value="{{ $inviteLink }}" id="invite-link-input">
                            <button type="button" class="btn-secondary btn-sm" onclick="darsqilCopyInviteLink()">
                                <i class="bi bi-clipboard"></i> {{ __('Nusxalash') }}
                            </button>
                        </div>
                        <p class="hint-text">{{ __("Bu havolani yuborgan har bir kishi (hisobi bo'lsa) guruhga qo'shiladi.") }}</p>

                        <label class="hint-label" style="margin-top:16px;">{{ __('Email orqali taklif') }}</label>
                        <form method="POST" action="{{ route('groups.members.add', $group) }}" class="copy-row">
                            @csrf
                            <input type="email" name="email" placeholder="o'quvchi@email.com" required>
                            <button type="submit" class="btn-primary btn-sm"><i class="bi bi-send-fill"></i> {{ __('Yuborish') }}</button>
                        </form>
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- A'ZOLAR --}}
                <div class="panel fade-up">
                    <div class="panel-head"><h2><i class="bi bi-people-fill"></i> A'zolar ({{ $group->members->count() }})</h2></div>
                    @if ($group->members->isEmpty())
                        <div class="empty-inline">{{ __("Hali o'quvchi qo'shilmagan.") }}</div>
                    @else
                        <div class="member-list">
                            @foreach ($group->members as $member)
                                <div class="member-item">
                                    <div class="member-avatar">{{ mb_substr($member->name, 0, 1) }}</div>
                                    <div class="member-info">
                                        <div class="member-name">{{ $member->name }}</div>
                                        <div class="member-email">{{ $member->email }}</div>
                                    </div>
                                    @if ($isTeacher)
                                        <form method="POST" action="{{ route('groups.members.remove', [$group, $member]) }}"
                                            onsubmit="return confirm(@js(__(':name guruhdan chiqarilsinmi?', ['name' => $member->name])));">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn-sm" title="{{ __('Chiqarish') }}"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('groups.partials.styles')

    <script>
        function darsqilCopyInviteLink() {
            const input = document.getElementById('invite-link-input');
            input.select();
            input.setSelectionRange(0, 99999);
            navigator.clipboard?.writeText(input.value);
        }
    </script>
@endsection
