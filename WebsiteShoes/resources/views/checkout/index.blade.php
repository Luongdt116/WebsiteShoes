@extends('layouts.app')
@section('title','Thanh toán - Hucestore')
@section('content')
<div class="small-container checkout-page" style="margin-top:30px;margin-bottom:60px">
    <h2>Thông Tin Thanh Toán &amp; Đặt Hàng</h2>
    @if(isset($backendError) && $backendError)<p role="alert" class="checkout-error">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert" class="checkout-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @auth
        @php($paymentMethods=collect($paymentMethods ?? []))
        @php($submitReady=\Illuminate\Support\Facades\Route::has('checkout.store'))
        @if(!$submitReady)<p class="hint" role="status">Đặt hàng đang chờ backend đăng ký route.</p>@endif
        @if(!empty($qrPayment))
            @include('checkout.partials._vietqr',['qrPayment'=>$qrPayment])
        @else
        <form method="POST" action="{{ $submitReady ? route('checkout.store') : '#' }}">
            @csrf
            <div class="row checkout-layout">
                <section class="col-2 checkout-form">@include('checkout.partials._shipping-form',['user'=>auth()->user(),'submitReady'=>$submitReady])</section>
                <section class="col-2 checkout-form">
                    @include('checkout.partials._order-summary',['cart'=>$cart ?? null])
                    @include('checkout.partials._payment-methods',['paymentMethods'=>$paymentMethods ?? [],'submitReady'=>$submitReady])
                    <button type="submit" class="btn checkout-submit" @disabled(!$submitReady || $paymentMethods->isEmpty())>Xác nhận đặt hàng</button>
                </section>
            </div>
        </form>
        @endif
    @else
        <section class="checkout-form"><p>Vui lòng đăng nhập để tiếp tục thanh toán. Giỏ hàng của bạn sẽ được giữ theo chính sách backend.</p>@if(\Illuminate\Support\Facades\Route::has('account'))<a class="btn" href="{{ route('account',['redirect'=>'checkout']) }}">Đăng nhập / Đăng ký</a>@endif</section>
    @endauth
</div>
@endsection
@push('styles')<style>.checkout-layout{align-items:flex-start;margin-top:20px;gap:20px}.checkout-layout>.col-2{flex:1}.checkout-submit{width:100%;margin-top:22px}.checkout-qr{border:1px solid #eee;border-radius:8px;padding:20px;margin:16px 0}.checkout-qr img{display:block;max-width:220px;width:100%;height:auto;margin:12px auto}.checkout-error{color:#c0392b;background:#fff3f1;padding:12px 16px;border-radius:6px}.checkout-summary-item{display:flex;justify-content:space-between;gap:14px;padding:10px 0;border-bottom:1px solid #eee}.checkout-summary-total{display:flex;justify-content:space-between;padding-top:14px}.checkout-page .payment-option{display:flex;align-items:center;gap:10px;padding:12px;border:1px solid #ddd;border-radius:6px;margin:8px 0}.checkout-page .payment-option input{width:auto}@media(max-width:600px){.checkout-layout{display:block}.checkout-layout>.col-2{margin-bottom:16px}.checkout-submit{margin-top:14px}}</style>@endpush
