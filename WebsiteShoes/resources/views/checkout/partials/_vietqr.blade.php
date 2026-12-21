<section class="checkout-qr" aria-labelledby="checkout-qr-title"><h3 id="checkout-qr-title">Thông tin chuyển khoản</h3><p>Mã đơn hàng: <strong>{{ data_get($qrPayment,'order_code','—') }}</strong></p><p>Số tiền: <strong class="price">{{ data_get($qrPayment,'amount') !== null ? number_format((float)data_get($qrPayment,'amount'),0,',','.') . '₫' : '—' }}</strong></p>
    @if(data_get($qrPayment,'image_url'))<img src="{{ data_get($qrPayment,'image_url') }}" alt="Mã QR thanh toán do hệ thống cung cấp" width="220" height="220">@endif
    @if(data_get($qrPayment,'transfer_note'))<p>Nội dung chuyển khoản: <strong>{{ data_get($qrPayment,'transfer_note') }}</strong></p>@endif
</section>
