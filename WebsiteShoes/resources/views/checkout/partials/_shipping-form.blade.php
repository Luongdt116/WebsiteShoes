<h3>Địa Chỉ Giao Hàng</h3>
<fieldset @disabled(!($submitReady ?? false)) style="border:0;padding:0;margin-top:15px">
    <div class="form-group"><label for="recipient_name">Họ và tên người nhận *</label><input id="recipient_name" name="recipient_name" value="{{ old('recipient_name',$user->full_name ?? '') }}" autocomplete="name" required>@error('recipient_name')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-group"><label for="recipient_phone">Số điện thoại *</label><input id="recipient_phone" type="tel" name="recipient_phone" value="{{ old('recipient_phone',$user->phone ?? '') }}" autocomplete="tel" required>@error('recipient_phone')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-group"><label for="shipping_address">Địa chỉ nhận hàng *</label><input id="shipping_address" name="shipping_address" value="{{ old('shipping_address',$user->default_address ?? '') }}" autocomplete="street-address" required>@error('shipping_address')<small class="field-error">{{ $message }}</small>@enderror</div>
    <div class="form-group"><label for="note">Ghi chú đơn hàng (tùy chọn)</label><textarea id="note" name="note" rows="3">{{ old('note') }}</textarea>@error('note')<small class="field-error">{{ $message }}</small>@enderror</div>
</fieldset>
