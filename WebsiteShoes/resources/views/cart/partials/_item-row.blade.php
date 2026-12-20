@php($updateReady=\Illuminate\Support\Facades\Route::has('cart.update'))
@php($removeReady=\Illuminate\Support\Facades\Route::has('cart.remove'))
<tr>
    <td><div class="cart-info">
        @if(data_get($item,'product_id') && \Illuminate\Support\Facades\Route::has('products.show'))<a href="{{ route('products.show',data_get($item,'product_id')) }}">@if(data_get($item,'image_url'))<img src="{{ data_get($item,'image_url') }}" alt="{{ data_get($item,'product_name','Sản phẩm') }}" loading="lazy">@endif</a>@elseif(data_get($item,'image_url'))<img src="{{ data_get($item,'image_url') }}" alt="{{ data_get($item,'product_name','Sản phẩm') }}" loading="lazy">@endif
        <div><p><strong>{{ data_get($item,'product_name','Sản phẩm') }}</strong></p><small>{{ data_get($item,'variant_label') }}</small><br><small>Đơn giá: {{ data_get($item,'unit_price') !== null ? number_format((float)data_get($item,'unit_price'),0,',','.') . '₫' : '—' }}</small></div>
    </div></td>
    <td><form method="POST" action="{{ $updateReady ? route('cart.update',data_get($item,'id')) : '#' }}" class="cart-quantity-form">@csrf @method('PATCH')<label class="sr-only" for="cart-quantity-{{ data_get($item,'id') }}">Số lượng {{ data_get($item,'product_name','sản phẩm') }}</label><input id="cart-quantity-{{ data_get($item,'id') }}" type="number" name="quantity" min="1" @if(data_get($item,'stock_quantity') !== null)max="{{ data_get($item,'stock_quantity') }}"@endif value="{{ old('quantity',data_get($item,'quantity')) }}" @disabled(!$updateReady) required><button type="submit" class="btn btn-outline" @disabled(!$updateReady)>Cập nhật</button>@error('quantity')<small class="field-error">{{ $message }}</small>@enderror</form></td>
    <td>{{ data_get($item,'subtotal') !== null ? number_format((float)data_get($item,'subtotal'),0,',','.') . '₫' : '—' }}</td>
    <td>@if($removeReady)<form method="POST" action="{{ route('cart.remove',data_get($item,'id')) }}" onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">@csrf @method('DELETE')<button type="submit" class="btn btn-outline">Xóa</button></form>@else<span class="hint">—</span>@endif</td>
</tr>
