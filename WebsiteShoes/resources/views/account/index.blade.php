@extends('layouts.app')
@section('title','Tài khoản - Hucestore')
@section('content')
@auth
@php($user=auth()->user())
<div class="small-container account-profile" style="margin-top:40px;margin-bottom:60px">
    <div class="account-heading"><h2>Tài Khoản Của Tôi</h2><p>Xin chào, <strong>{{ $user->full_name }}</strong> ({{ $user->email }})</p></div>
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert" class="account-errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="row account-grid">
        <section class="col-2 checkout-form"><h3>Thông Tin Cá Nhân</h3>
            @php($profileReady=\Illuminate\Support\Facades\Route::has('account.update'))
            @if(!$profileReady)<p class="hint" role="status">Cập nhật hồ sơ đang chờ backend đăng ký route.</p>@endif
            <form method="POST" action="{{ $profileReady ? route('account.update') : '#' }}">@csrf @method('PUT')
                <fieldset @disabled(!$profileReady) style="border:0;padding:0">
                    <div class="form-group"><label for="full_name">Họ và tên</label><input id="full_name" name="full_name" value="{{ old('full_name',$user->full_name) }}" autocomplete="name" required>@error('full_name')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="email">Email (không thể thay đổi)</label><input id="email" type="email" value="{{ $user->email }}" readonly aria-readonly="true"></div>
                    <div class="form-group"><label for="phone">Số điện thoại</label><input id="phone" type="tel" name="phone" value="{{ old('phone',$user->phone) }}" autocomplete="tel">@error('phone')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="default_address">Địa chỉ mặc định</label><input id="default_address" name="default_address" value="{{ old('default_address',$user->default_address) }}" autocomplete="street-address">@error('default_address')<small class="field-error">{{ $message }}</small>@enderror</div>
                </fieldset><button class="btn" type="submit" @disabled(!$profileReady)>Lưu thay đổi</button>
            </form>
        </section>
        <section class="col-2 checkout-form"><h3>Đổi Mật Khẩu</h3>
            @php($passwordReady=\Illuminate\Support\Facades\Route::has('account.password'))
            @if(!$passwordReady)<p class="hint" role="status">Đổi mật khẩu đang chờ backend đăng ký route.</p>@endif
            <form method="POST" action="{{ $passwordReady ? route('account.password') : '#' }}">@csrf @method('PUT')
                <fieldset @disabled(!$passwordReady) style="border:0;padding:0">
                    <div class="form-group"><label for="current_password">Mật khẩu hiện tại</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required>@error('current_password')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="password">Mật khẩu mới</label><input id="password" type="password" name="password" minlength="6" autocomplete="new-password" required>@error('password')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="password_confirmation">Nhập lại mật khẩu mới</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="6" autocomplete="new-password" required></div>
                </fieldset><button class="btn" type="submit" @disabled(!$passwordReady)>Đổi mật khẩu</button>
            </form>
        </section>
    </div>
    @include('account.partials._orders', ['orders' => $orders ?? collect()])
</div>
@else
    @include('account.partials._auth-forms')
@endauth
@endsection
@push('styles')<style>.account-heading{margin-bottom:20px}.account-heading p{font-size:13px;color:#777;margin-top:4px}.account-grid{align-items:stretch}.field-error,.account-errors{color:#ff523b;font-size:12px}.account-errors{margin-bottom:16px}@media(max-width:600px){.account-grid{display:block}.account-grid .col-2{margin-bottom:16px}.checkout-form{padding:20px}}</style>@endpush
