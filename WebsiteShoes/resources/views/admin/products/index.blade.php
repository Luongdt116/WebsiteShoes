@extends('layouts.admin')
@section('title','Sản phẩm - Admin')
@section('page-title','Quản Lý Sản Phẩm & Tồn Kho')
@section('content')
@php($items = $products ?? collect())
@php($indexReady = \Illuminate\Support\Facades\Route::has('admin.products.index'))
@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>@endpush
<div class="card">
    <form method="GET" action="{{ $indexReady ? route('admin.products.index') : url()->current() }}" class="bar">
        <label class="sr-only" for="product-search">Tìm sản phẩm</label>
        <input id="product-search" name="q" value="{{ request('q') }}" type="search" placeholder="Tìm theo tên / SKU">
        <label class="sr-only" for="product-category">Danh mục</label>
        <select id="product-category" name="category_id"><option value="">Tất cả danh mục</option>@foreach(($categories ?? []) as $category)<option value="{{ $category->id }}" @selected((string)request('category_id') === (string)$category->id)>{{ $category->name }}</option>@endforeach</select>
        <label class="sr-only" for="product-status">Trạng thái</label>
        <select id="product-status" name="status"><option value="">Tất cả trạng thái</option>@foreach(($statuses ?? []) as $key => $label)<option value="{{ $key }}" @selected((string)request('status') === (string)$key)>{{ $label }}</option>@endforeach</select>
        <button class="btn sm dark" type="submit">Lọc</button><a class="btn sm gray" href="{{  ? route('admin.products.index') : url()->current() }}">Xóa lọc</a><span class="sp"></span>
        @if(Route::has('admin.products.create'))<a class="btn" href="{{ route('admin.products.create') }}">+ Thêm sản phẩm</a>@endif
    </form>
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="wrap"><table><thead><tr><th>Ảnh</th><th>SKU / Tên</th><th>Danh mục</th><th class="r">Giá</th><th class="r">Tồn</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
        @forelse($items as $product)
            <tr><td>@if(data_get($product,'thumbnail_url'))<img src="{{ data_get($product,'thumbnail_url') }}" alt="Ảnh {{ data_get($product,'name') }}" loading="lazy">@else<span class="hint">Chưa có ảnh</span>@endif</td>
            <td><b>{{ data_get($product,'sku','—') }}</b><br>{{ data_get($product,'name','—') }}</td><td>{{ data_get($product,'category.name','—') }}</td>
            <td class="r"><span class="price">{{ money(data_get($product,'sale_price',data_get($product,'base_price'))) }}</span>@if(data_get($product,'sale_price'))<br><span class="old">{{ money(data_get($product,'base_price')) }}</span>@endif</td>
            <td class="r">{{ data_get($product,'stock_quantity','—') }}</td><td><span class="badge {{ data_get($product,'status_class','') }}">{{ data_get($product,'status_label','—') }}</span></td><td>
                @if(Route::has('admin.products.edit'))<a class="btn sm" href="{{ route('admin.products.edit', data_get($product,'id')) }}">Sửa</a>@endif
                @if(Route::has('admin.products.stock'))<a class="btn sm dark" href="{{ route('admin.products.stock', data_get($product,'id')) }}">Tồn kho</a>@endif
            </td></tr>
        @empty<tr><td colspan="7" class="hint" role="status">{{ isset($backendError) && $backendError ? 'Không tải được danh sách sản phẩm.' : 'Chưa có sản phẩm phù hợp.' }}</td></tr>@endforelse
    </tbody></table></div>
    @if(method_exists($items,'links'))<div class="pagination-box">{{ $items->withQueryString()->links() }}</div>@endif
</div>
@endsection

