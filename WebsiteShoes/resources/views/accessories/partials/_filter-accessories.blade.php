@php
    $filters = $filters ?? [];
    $categories = $categories ?? [];
    $currentSort = (string) ($filters['sort'] ?? request('sort', 'default'));
    $currentCategory = (string) ($filters['category'] ?? request('category', ''));
    $catalogAction = \Illuminate\Support\Facades\Route::has('accessories.index')
        ? route('accessories.index')
        : url()->current();
    $hasFilter = $currentCategory !== '' || ($currentSort !== '' && $currentSort !== 'default');
@endphp

<form method="GET" action="{{ $catalogAction }}" class="filter-bar" id="accessoryFilterForm">
    <label for="accessory-sort">Sắp xếp phụ kiện</label>
    <select id="accessory-sort" name="sort" onchange="this.form.submit()">
        <option value="default" @selected($currentSort === '' || $currentSort === 'default')>Mặc định (Bán chạy nhất)</option>
        <option value="price_asc" @selected($currentSort === 'price_asc')>Giá: Thấp đến Cao</option>
        <option value="price_desc" @selected($currentSort === 'price_desc')>Giá: Cao đến Thấp</option>
        <option value="sale" @selected($currentSort === 'sale')>Chỉ sản phẩm giảm giá</option>
    </select>

    <label for="accessory-category">Loại phụ kiện</label>
    <select id="accessory-category" name="category" onchange="this.form.submit()">
        <option value="" @selected($currentCategory === '')>Tất cả loại phụ kiện</option>
        @foreach($categories as $category)
            <option value="{{ data_get($category, 'id') }}" @selected($currentCategory === (string) data_get($category, 'id'))>
                {{ data_get($category, 'name') }}
            </option>
        @endforeach
    </select>

    @if($hasFilter)
        <a href="{{ \Illuminate\Support\Facades\Route::has('accessories.index') ? route('accessories.index') : url()->current() }}" class="btn btn-outline">Đặt lại</a>
    @endif
</form>
