@php
    use Illuminate\Support\Facades\Route;

    $totalStock = collect($product->variants ?? [])->sum('stock_quantity');
    $groupType = $product->category?->group_type;
    $groupTypeValue = $groupType instanceof \BackedEnum ? $groupType->value : $groupType;
    $unitLabel = $groupTypeValue === 'shoe' ? 'đôi' : 'sản phẩm';

    $sizeChartKey = $product->category?->size_chart_key;
    $sizeChartUrl = $sizeChartKey
        ? (Route::has('categories.size-chart')
            ? route('categories.size-chart', $sizeChartKey)
            : url('/categories/' . $sizeChartKey . '/size-chart'))
        : null;
@endphp

<div class="col-2">
    <p>{{ $product->category?->name ?? 'Sản phẩm' }}</p>
    <h1>{{ $product->name }}</h1>
    <p style="font-size: 12px; color: #777;">
        Mã sản phẩm: <strong>{{ $product->sku }}</strong> |
        Tổng tồn kho: <strong>{{ $totalStock }} {{ $unitLabel }}</strong>
    </p>

    <div class="rating" style="margin: 5px 0;">
        <x-rating-stars :rating="$product->rating_avg ?? 0" />
        ({{ number_format((float) ($product->rating_avg ?? 0), 1) }}/5 - {{ $product->review_count ?? 0 }} đánh giá)
    </div>

    <x-price-box :price="$product->base_price" :sale-price="$product->sale_price" />

    @if($sizeChartUrl)
        <span class="size-guide-btn"
              data-url="{{ $sizeChartUrl }}"
              onclick="openSizeGuide(this.dataset.url)">
            <i class="fa fa-table"></i> Hướng dẫn chọn kích cỡ
        </span>
    @endif

    @includeIf('products.partials._size-selector')

    <h3>Mô Tả Sản Phẩm <i class="fa fa-indent"></i></h3>
    <br>
    <p>{!! nl2br(e($product->description)) !!}</p>
</div>
