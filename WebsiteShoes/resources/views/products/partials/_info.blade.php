<div class="col-2 product-information">
    <p>{{ data_get($product,'category.name','Sản phẩm') }}</p>
    <h1>{{ data_get($product,'name','—') }}</h1>
    <p class="hint">Mã sản phẩm: <strong>{{ data_get($product,'sku','—') }}</strong></p>
    @if(data_get($product,'rating_avg') !== null)<div class="product-rating"><x-rating-stars :rating="data_get($product,'rating_avg')" /> <span>{{ number_format((float)data_get($product,'rating_avg'),1) }}/5 · {{ data_get($product,'review_count','—') }} đánh giá</span></div>@else<p class="hint">Chưa có dữ liệu đánh giá.</p>@endif
    <div style="margin:12px 0">@if(data_get($product,'base_price') !== null)<x-price-box :price="data_get($product,'base_price')" :sale-price="data_get($product,'sale_price')" />@else<p class="hint">Giá chưa được cung cấp.</p>@endif</div>
    @php($chartKey=data_get($product,'category.size_chart_key'))
    @if($chartKey && \Illuminate\Support\Facades\Route::has('categories.size-chart'))<button type="button" class="product-size-guide" onclick="openSizeGuide({{ \Illuminate\Support\Js::from(route('categories.size-chart',$chartKey)) }})">Hướng dẫn chọn kích cỡ</button>@elseif($chartKey)<p class="hint" role="status">Bảng hướng dẫn size đang chờ backend đăng ký route.</p>@endif
    <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('cart.add') ? route('cart.add') : '#' }}">@csrf
        <input type="hidden" name="product_id" value="{{ data_get($product,'id') }}">
        @php($cartRouteReady=\Illuminate\Support\Facades\Route::has('cart.add'))
        <div class="form-group"><label for="product-variant">Kích cỡ / biến thể</label><select class="product-size-select" id="product-variant" name="variant_id" data-choose-label="Chọn biến thể để xem tồn kho." required><option value="">Chọn biến thể</option>@foreach($variants as $variant)<option value="{{ data_get($variant,'id') }}" data-stock-label="{{ data_get($variant,'stock_label','') }}" data-stock-max="{{ data_get($variant,'stock_quantity') }}" data-can-add="{{ data_get($variant,'can_add_to_cart') ? '1':'0' }}" @selected((string)old('variant_id',data_get($selectedVariant ?? [],'id')) === (string)data_get($variant,'id')) @disabled(!data_get($variant,'is_available'))>{{ data_get($variant,'size_label',data_get($variant,'size','—')) }}{{ !data_get($variant,'is_available') ? ' · Hết hàng' : '' }}</option>@endforeach</select>@error('variant_id')<small class="field-error">{{ $message }}</small>@enderror</div>
        <p id="product-stock-message" class="product-stock" role="status">{{ data_get($selectedVariant ?? [],'stock_label','Chọn biến thể để xem tồn kho.') }}</p>
        <div class="product-buy-row"><label class="sr-only" for="product-quantity">Số lượng</label><input id="product-quantity" type="number" name="quantity" min="1" value="{{ old('quantity',1) }}" @if(data_get($selectedVariant ?? [],'stock_quantity')!==null)max="{{ data_get($selectedVariant,'stock_quantity') }}"@endif required><button id="add-to-cart-submit" class="btn" type="submit" @disabled(!$cartRouteReady || !$canAddToCart)>Thêm vào giỏ hàng</button></div>
        @if(!$cartRouteReady)<p class="hint" role="status">Thêm vào giỏ hàng đang chờ backend đăng ký route.</p>@endif
    </form>
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p class="field-error">{{ $error }}</p>@endforeach</div>@endif
    <h3 style="margin-top:22px">Mô Tả Sản Phẩm</h3><p class="product-description">{{ data_get($product,'description','') }}</p>
</div>
@push('styles')<style>.product-rating{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.field-error{color:#ff523b;font-size:12px}.product-information .btn:disabled{opacity:.55;cursor:not-allowed}</style>@endpush
