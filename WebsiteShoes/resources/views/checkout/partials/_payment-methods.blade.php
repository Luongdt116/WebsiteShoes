<h3 style="margin-top:22px">Phương Thức Thanh Toán</h3>
<fieldset @disabled(!($submitReady ?? false)) style="border:0;padding:0">
    @forelse($paymentMethods as $key=>$label)<label class="payment-option" for="payment-{{ $key }}"><input id="payment-{{ $key }}" type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method',$paymentMethods->keys()->first()) == $key) required><span>{{ $label }}</span></label>
    @empty<p class="hint" role="status">Chưa có phương thức thanh toán được backend cung cấp.</p>@endforelse
</fieldset>
