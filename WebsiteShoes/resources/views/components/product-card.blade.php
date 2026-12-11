@php
    use Illuminate\Support\Facades\Route;

    $firstImage = $product->images?->sortBy('sort_order')->first()?->image_url;
    $mainImage = $firstImage ?: 'images/product-11.jpg';
    $detailUrl = Route::has('products.show')
        ? route('products.show', $product->id)
        : url('/products/' . $product->id);

    $basePrice = (float) ($product->base_price ?? 0);
    $salePrice = ($product->sale_price !== null && (float) $product->sale_price > 0)
        ? (float) $product->sale_price
        : null;
@endphp

@if(($variant ?? 'default') === 'chatbot')
    <a href="{{ $detailUrl }}" target="_blank" rel="noopener" class="chat-card">
        <img src="{{ asset(ltrim($mainImage, '/')) }}" alt="{{ $product->name }}" loading="lazy">
        <div class="chat-card-info">
            <h5>{{ $product->name }}</h5>
            @php
                $displayPrice = ($salePrice !== null && $salePrice < $basePrice) ? $salePrice : $basePrice;
            @endphp
            <p>{{ number_format($displayPrice, 0, ',', '.') }}₫</p>
        </div>
    </a>
@else
    <div class="col-4">
        <a href="{{ $detailUrl }}">
            <img src="{{ asset(ltrim($mainImage, '/')) }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        <a href="{{ $detailUrl }}">
            <h4>{{ $product->name }}</h4>
        </a>
        <x-rating-stars :rating="$product->rating_avg ?? 0" />
        <x-price-box :price="$basePrice" :sale-price="$salePrice" />
    </div>
@endif