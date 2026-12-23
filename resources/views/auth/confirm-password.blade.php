@extends('layouts.auth-simple')

@section('title', __('Parolni tasdiqlash'))

@section('content')
    <div class="auth-eyebrow mb-2">{{ __('Xavfsiz hudud') }}</div>
    <h3 class="mb-2">{{ __('Parolni tasdiqlash') }}</h3>
    <p class="auth-desc mb-4">{{ __('Davom etishdan oldin parolingizni tasdiqlang.') }}</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label for="password" class="form-label">{{ __('Parol') }}</label>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-gold">{{ __('Tasdiqlash') }}</button>
        </div>
    </form>
@endsection
