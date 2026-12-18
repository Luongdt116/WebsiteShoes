@php
    use Illuminate\Support\Facades\Route;

    $groupType = $product->category?->group_type;
    $groupTypeValue = $groupType instanceof \BackedEnum ? $groupType->value : $groupType;
    $isAccessory = $groupTypeValue === 'accessory';

    $moreRoute = $isAccessory
        ? (Route::has('accessories.index') ? route('accessories.index') : url('/accessories'))
        : (Route::has('products.index') ? route('products.index') : url('/products'));

    $relatedItems = collect($product->relatedProducts ?? ($relatedProducts ?? []));
@endphp

@if($relatedItems->isNotEmpty())
    <div class="row row-2">
        <h2>Sản Phẩm Liên Quan</h2>
        <a href="{{ $moreRoute }}"><p>Xem thêm</p></a>
    </div>
    <div class="row">
        @foreach($relatedItems as $related)
            <x-product-card :product="$related" variant="default" />
        @endforeach
    </div>
@endif
