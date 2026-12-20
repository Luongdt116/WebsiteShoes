@php
    $loginReady = \Illuminate\Support\Facades\Route::has('login');
    $registerReady = \Illuminate\Support\Facades\Route::has('register');
@endphp
<section class="account-auth small-container" data-initial-auth="{{ $errors->has('full_name') ? 'register' : 'login' }}" style="margin-top:40px;margin-bottom:60px">
    <div class="row account-auth-row">
        <div class="col-2 account-auth-intro"><h2>Tài Khoản</h2><p>Đăng nhập hoặc tạo tài khoản để tiếp tục mua sắm.</p></div>
        <div class="col-2"><div class="checkout-form account-auth-card">
            <div class="account-auth-switch" role="group" aria-label="Chọn đăng nhập hoặc đăng ký">
                <button type="button" class="btn btn-outline" data-auth-target="login" aria-pressed="true">Đăng nhập</button>
                <button type="button" class="btn btn-outline" data-auth-target="register" aria-pressed="false">Đăng ký</button>
            </div>
            @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
            @if($errors->any())<div class="account-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
            <form id="LoginForm" method="POST" action="{{ $loginReady ? route('login') : '#' }}">@csrf
                @if(!$loginReady)<p class="hint" role="status">Đăng nhập đang chờ backend đăng ký route.</p>@endif
                <fieldset @disabled(!$loginReady) style="border:0;padding:0">
                    <div class="form-group"><label for="login-email">Email</label><input id="login-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="login-password">Mật khẩu</label><input id="login-password" type="password" name="password" autocomplete="current-password" required>@error('password')<small class="field-error">{{ $message }}</small>@enderror</div>
                </fieldset>
                <button class="btn" type="submit" @disabled(!$loginReady)>Đăng nhập</button>
            </form>
            <form id="RegisterForm" method="POST" action="{{ $registerReady ? route('register') : '#' }}">@csrf
                @if(!$registerReady)<p class="hint" role="status">Đăng ký đang chờ backend đăng ký route.</p>@endif
                <fieldset @disabled(!$registerReady) style="border:0;padding:0">
                    <div class="form-group"><label for="register-name">Họ và tên</label><input id="register-name" name="full_name" value="{{ old('full_name') }}" autocomplete="name" required>@error('full_name')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="register-email">Email</label><input id="register-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<small class="field-error">{{ $message }}</small>@enderror</div>
                    <div class="form-group"><label for="register-password">Mật khẩu</label><input id="register-password" type="password" name="password" minlength="6" autocomplete="new-password" required>@error('password')<small class="field-error">{{ $message }}</small>@enderror</div>
                </fieldset>
                <button class="btn" type="submit" @disabled(!$registerReady)>Đăng ký</button>
            </form>
        </div></div>
    </div>
</section>
@push('styles')<style>.account-auth-switch{display:flex;gap:10px;margin-bottom:18px}.account-auth-switch [aria-pressed="true"]{background:#ff523b;color:#fff}.account-auth-switch [aria-pressed="false"]{background:transparent;color:#ff523b;border:1px solid #ff523b}.account-auth-intro{padding:25px 10px}.account-auth-card form .btn{width:100%}.account-auth-card [hidden]{display:none!important}.account-errors,.field-error{color:#ff523b;font-size:12px}@media(max-width:600px){.account-auth-row{display:block}.account-auth-intro{text-align:left;padding:0 0 20px}.account-auth-card{padding:20px}}</style>@endpush
@push('scripts')<script>
(() => {
 const forms={login:document.getElementById('LoginForm'),register:document.getElementById('RegisterForm')};
 const buttons=[...document.querySelectorAll('[data-auth-target]')];
 const activate=target=>{for(const [name,form] of Object.entries(forms)){if(form)form.hidden=name!==target}buttons.forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.authTarget===target)))};
 buttons.forEach(button=>button.addEventListener('click',()=>activate(button.dataset.authTarget)));
 if(location.hash==='#register' || document.querySelector('.account-auth')?.dataset.initialAuth==='register')activate('register');else activate('login');
})();
</script>@endpush
