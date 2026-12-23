@extends('layouts.auth-simple')

@section('title', __('Emailni tasdiqlash'))

@section('content')
    <div class="auth-eyebrow mb-2">{{ __('Deyarli tayyor') }}</div>
    <h3 class="mb-2">{{ __('Emailni tasdiqlash') }}</h3>
    <p class="auth-desc mb-4">
        {{ __("Ro'yxatdan o'tganingiz uchun rahmat! Boshlashdan oldin emailingizga yuborilgan havolani bosib, manzilni tasdiqlang. Xat kelmagan bo'lsa, qayta yuboramiz.") }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="status-box mb-4">
            {{ __('Tasdiqlash havolasi emailingizga qayta yuborildi.') }}
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link link-muted p-0">{{ __('Chiqish') }}</button>
        </form>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-gold">{{ __('Havolani qayta yuborish') }}</button>
        </form>
    </div>
@endsection
