@extends('layouts.app')
@section('title','Giỏ hàng - Hucestore')
@section('content')
@php
    $cartItems = collect(data_get($cart ?? [],'items',[]));
    $cartTotal = data_get($cart ?? [],'total_amount',data_get($cart ?? [],'total'));
    $checkoutTarget = auth()->check()
        ? (\Illuminate\Support\Facades\Route::has('checkout') ? route('checkout') : null)
        : (\Illuminate\Support\Facades\Route::has('account') ? route('account',['redirect'=>'checkout']) : null);
@endphp
<div class="small-container cart-page" style="margin:30px auto 60px">
    <h2>Giỏ hàng của bạn</h2>
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert" class="cart-errors">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @if($cartItems->isEmpty())
        <div class="cart-empty" role="status"><h3>Giỏ hàng của bạn đang trống</h3><p>Hãy chọn sản phẩm yêu thích để thêm vào giỏ hàng.</p>@if(\Illuminate\Support\Facades\Route::has('products.index'))<a href="{{ route('products.index') }}" class="btn">Tiếp tục mua sắm</a>@endif</div>
    @else
        <div class="cart-table-wrap"><table class="cart-table"><thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Tạm tính</th><th></th></tr></thead><tbody>@foreach($cartItems as $item)@include('cart.partials._item-row',['item'=>$item])@endforeach</tbody></table></div>
        <div class="cart-total"><table><tbody><tr><td><strong>Tổng thanh toán</strong></td><td><strong>{{ $cartTotal !== null ? number_format((float)$cartTotal,0,',','.') . '₫' : '—' }}</strong></td></tr></tbody></table></div>
        <div class="cart-checkout">@if($checkoutTarget)<a class="btn" href="{{ $checkoutTarget }}">Tiến hành thanh toán →</a>@else<span class="hint" role="status">Thanh toán đang chờ backend đăng ký route.</span>@endif</div>
    @endif
</div>
@endsection
@push('styles')<style>.cart-table-wrap{overflow-x:auto;margin-top:18px}.cart-table{width:100%;border-collapse:collapse}.cart-table th{background:#ff523b;color:#fff;text-align:left;padding:10px;white-space:nowrap}.cart-table td{padding:12px;border-bottom:1px solid #eee;vertical-align:middle}.cart-info{display:flex;align-items:center;gap:12px;min-width:220px}.cart-info img{width:80px;height:80px;object-fit:cover;border-radius:6px}.cart-quantity-form{display:flex;align-items:center;gap:6px;flex-wrap:wrap}.cart-quantity-form input{width:86px}.cart-total{display:flex;justify-content:flex-end;margin-top:20px}.cart-total table{max-width:360px}.cart-checkout{text-align:right;margin-top:20px}.cart-empty{text-align:center;padding:60px 0}.cart-empty p{margin:12px 0 20px;color:#777}.cart-errors,.field-error{color:#ff523b;font-size:13px}.cart-errors{margin-bottom:16px}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}@media(max-width:600px){.cart-total{justify-content:stretch}.cart-total table{max-width:100%;width:100%}.cart-checkout{text-align:left}}</style>@endpush
