@php
    $filters = $filters ?? [];
    $sizes = $sizes ?? [];
    $currentSort = (string) ($filters['sort'] ?? request('sort', 'default'));
    $currentGender = (string) ($filters['gender'] ?? request('gender', ''));
    $currentSize = (string) ($filters['size'] ?? request('size', ''));
    $isSaleOnly = !empty($filters['sale_only']) || in_array(request('sale_only'), ['1', 'true', 'on'], true);
    $hasFilter = !empty($filters['category'])
        || ($currentSort !== '' && $currentSort !== 'default')
        || $currentGender !== ''
        || $currentSize !== ''
        || $isSaleOnly;
@endphp

<form method="GET" action="{{ route('products.index') }}" class="filter-bar tv2-filter-bar" id="shoeFilterForm" data-tv2-filter-form>
    @if(!empty($filters['category']))
        <input type="hidden" name="category" value="{{ $filters['category'] }}">
    @endif

    @if($isSaleOnly)
        <input type="hidden" name="sale_only" value="1">
    @endif

    <!-- Lọc sắp xếp giá / giảm giá -->
    <select name="sort" aria-label="Sắp xếp giày" data-tv2-auto-submit>
        <option value="default" @selected($currentSort === 'default' || $currentSort === '')>Sắp xếp mặc định (Bán chạy nhất)</option>
        <option value="price_asc" @selected($currentSort === 'price_asc')>Giá: Thấp đến Cao</option>
        <option value="price_desc" @selected($currentSort === 'price_desc')>Giá: Cao đến Thấp</option>
        <option value="sale" @selected($currentSort === 'sale' || $isSaleOnly)>Chỉ sản phẩm đang giảm giá</option>
    </select>

    <!-- Lọc giới tính -->
    <select name="gender" aria-label="Lọc theo giới tính" data-tv2-auto-submit>
        <option value="" @selected($currentGender === '')>Tất cả giới tính</option>
        <option value="male" @selected($currentGender === 'male')>Nam</option>
        <option value="female" @selected($currentGender === 'female')>Nữ</option>
        <option value="unisex" @selected($currentGender === 'unisex')>Unisex</option>
    </select>

    <!-- Lọc size còn hàng -->
    <select name="size" aria-label="Lọc theo size" data-tv2-auto-submit>
        <option value="" @selected($currentSize === '')>Lọc theo Size (Còn hàng)</option>
        @foreach($sizes as $size)
            <option value="{{ $size }}" @selected($currentSize === (string) $size)>
                Size {{ $size }}
            </option>
        @endforeach
    </select>

    @if($hasFilter)
        <a href="{{ route('products.index') }}" class="btn btn-outline tv2-reset-link">Đặt lại</a>
    @endif
</form>