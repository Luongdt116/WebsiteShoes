@extends('layouts.admin-guest')

@section('title', 'Đăng nhập quản trị - Hucestore')

@section('content')
@php
    $postRouteAvailable = \Illuminate\Support\Facades\Route::has('admin.login.store');
    $loginAction = $postRouteAvailable ? route('admin.login.store') : url()->current();
@endphp

<form method="POST" action="{{ $loginAction }}" aria-labelledby="admin-login-title">
    @csrf
    <h2 id="admin-login-title"><span style="color:#ff523b">Huce</span>store Admin</h2>
    <p class="hint" style="margin:-10px 0 18px">Đăng nhập vào khu vực quản trị</p>

    @if(session('status'))
        <p role="status" style="margin-bottom:12px">{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <div class="alert-err" role="alert" aria-live="polite">{{ $errors->first() }}</div>
    @endif

    @unless($postRouteAvailable)
        <p class="alert-err" role="status">Đăng nhập quản trị đang chờ backend đăng ký route.</p>
    @endunless

    <div style="text-align:left">
        <label for="admin-email">Email quản trị</label>
        <input id="admin-email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus
            @if($errors->has('email')) aria-invalid="true" aria-describedby="admin-email-error" @endif
            @disabled(!$postRouteAvailable)>
        @error('email')<p id="admin-email-error" class="alert-err" role="alert">{{ $message }}</p>@enderror
    </div>

    <div style="text-align:left">
        <label for="admin-password">Mật khẩu</label>
        <input id="admin-password" type="password" name="password" autocomplete="current-password" required
            @if($errors->has('password')) aria-invalid="true" aria-describedby="admin-password-error" @endif
            @disabled(!$postRouteAvailable)>
        @error('password')<p id="admin-password-error" class="alert-err" role="alert">{{ $message }}</p>@enderror
    </div>

    <button type="submit" class="btn" style="width:100%;margin-top:6px" @disabled(!$postRouteAvailable)>Đăng nhập</button>
</form>
@endsection
