<h3>Đơn Hàng Của Bạn</h3>
@php($cartItems=$cart?->items ?? collect())
<div class="checkout-summary-box">
    @forelse($cartItems as $item)<div class="checkout-summary-item"><span>{{ data_get($item,'product_name','—') }}@if(data_get($item,'variant_label')) ({{ data_get($item,'variant_label') }})@endif <strong>×{{ data_get($item,'quantity','—') }}</strong></span><strong>{{ data_get($item,'subtotal') !== null ? number_format((float)data_get($item,'subtotal'),0,',','.') . '₫' : '—' }}</strong></div>
    @empty<p class="hint" role="status">Giỏ hàng đang trống.</p>@endforelse
    <div class="checkout-summary-total"><span>Tổng thanh toán:</span><strong class="price">{{ data_get($cart,'total_amount',data_get($cart,'total')) !== null ? number_format((float)data_get($cart,'total_amount',data_get($cart,'total')),0,',','.') . '₫' : '—' }}</strong></div>
</div>
