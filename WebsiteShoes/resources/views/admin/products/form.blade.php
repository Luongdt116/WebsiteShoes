@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>@endpush
@php
    $editing = isset($product);
    $formRoute = $editing ? 'admin.products.update' : 'admin.products.store';
    $formReady = \Illuminate\Support\Facades\Route::has($formRoute);
    $categoryOptions = $categories ?? collect();
    $variantRows = old('variants', $editing ? ($product->variants ?? []) : [[]]);
    $images = $editing ? collect($product->images ?? [])->values() : collect();
@endphp
@extends('layouts.admin')
@section('title', $editing ? 'Sửa sản phẩm' : 'Thêm sản phẩm')
@section('page-title', $editing ? 'Sửa Sản Phẩm' : 'Thêm Sản Phẩm')
@section('content')
<div class="card" style="max-width:900px;margin:auto">
    @if(!$formReady)<p class="hint" role="status">Biểu mẫu đang chờ backend xác nhận route {{ $formRoute }}.</p>@endif
    <form method="POST" action="{{ $formReady ? ($editing ? route($formRoute, $product->id) : route($formRoute)) : '#' }}" enctype="multipart/form-data">
        @csrf @if($editing) @method('PUT') @endif
        <fieldset @disabled(!$formReady) style="border:0;padding:0">
        <div class="row2"><div class="fg"><label for="name">Tên sản phẩm *</label><input id="name" name="name" value="{{ old('name',data_get($product ?? [],'name')) }}" required></div><div class="fg"><label for="sku">SKU *</label><input id="sku" name="sku" value="{{ old('sku',data_get($product ?? [],'sku')) }}" required></div></div>
        <div class="row2"><div class="fg"><label for="category_id">Danh mục *</label><select id="category_id" name="category_id" required><option value="">Chọn danh mục</option>@foreach($categoryOptions as $category)<option value="{{ $category->id }}" @selected((string)old('category_id',data_get($product ?? [],'category_id')) === (string)$category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="fg"><label for="gender">Giới tính</label><select id="gender" name="gender"><option value="">Không áp dụng</option>@foreach(($genders ?? []) as $key=>$label)<option value="{{ $key }}" @selected(old('gender',data_get($product ?? [],'gender')) == $key)>{{ $label }}</option>@endforeach</select></div></div>
        <div class="row2"><div class="fg"><label for="base_price">Giá gốc *</label><input id="base_price" type="number" min="0" step="1" name="base_price" value="{{ old('base_price',data_get($product ?? [],'base_price')) }}" required></div><div class="fg"><label for="sale_price">Giá khuyến mãi</label><input id="sale_price" type="number" min="0" step="1" name="sale_price" value="{{ old('sale_price',data_get($product ?? [],'sale_price')) }}"></div></div>
        <div class="fg"><label for="description">Mô tả</label><textarea id="description" name="description" rows="4">{{ old('description',data_get($product ?? [],'description')) }}</textarea></div>
        <div class="fg"><label for="product-images">Hình ảnh sản phẩm (tối đa 5 ảnh)</label>@foreach($images as $image)<img src="{{ data_get($image,'url') }}" alt="Ảnh sản phẩm hiện tại" width="72" height="72" loading="lazy">@endforeach<input id="product-images" type="file" name="images[]" accept="image/*" multiple aria-describedby="images-help"><p id="images-help" class="hint">Chọn tối đa 5 ảnh. File hiện có sẽ được gửi cùng dữ liệu form theo contract backend.</p><div id="image-preview" class="ups" aria-live="polite"></div></div>
        <div class="fg"><div>Biến thể size / SKU / tồn kho</div><div id="variant-rows">@foreach($variantRows as $i=>$variant)<div class="vr"><label class="sr-only" for="variant-size-{{ $i }}">Size</label><input id="variant-size-{{ $i }}" name="variants[{{ $i }}][size]" value="{{ old("variants.$i.size",data_get($variant,'size')) }}" placeholder="Size"><label class="sr-only" for="variant-sku-{{ $i }}">SKU biến thể</label><input id="variant-sku-{{ $i }}" name="variants[{{ $i }}][sku]" value="{{ old("variants.$i.sku",data_get($variant,'variant_sku',data_get($variant,'sku'))) }}" placeholder="SKU biến thể"><label class="sr-only" for="variant-stock-{{ $i }}">Số lượng tồn</label><input id="variant-stock-{{ $i }}" type="number" min="0" name="variants[{{ $i }}][stock_quantity]" value="{{ old("variants.$i.stock_quantity",data_get($variant,'stock_quantity')) }}" placeholder="Tồn kho"><button class="btn sm gray" type="button" data-remove-row aria-label="Xóa biến thể">×</button></div>@endforeach</div><button class="btn sm dark" type="button" id="add-variant">+ Thêm size</button></div>
        <div class="fg"><label for="is_active">Trạng thái hiển thị</label><select id="is_active" name="is_active"><option value="1" @selected(old('is_active',data_get($product ?? [],'is_active',1)) == 1)>Đang hiển thị</option><option value="0" @selected(old('is_active',data_get($product ?? [],'is_active',1)) == 0)>Đang ẩn</option></select></div>
        </fieldset>
        <button class="btn" type="submit" @disabled(!$formReady)>{{ $editing ? 'Lưu thay đổi' : 'Tạo sản phẩm' }}</button>
        @if(\Illuminate\Support\Facades\Route::has('admin.products.index'))<a class="btn gray" href="{{ route('admin.products.index') }}">Quay lại</a>@endif
    </form>
</div>
@endsection
@push('scripts')
<script>
(() => {
 const rows = document.getElementById('variant-rows'); let next = rows ? rows.children.length : 0;
 document.getElementById('add-variant')?.addEventListener('click', () => {
  const i = next++, row = document.createElement('div'); row.className = 'vr';
  row.innerHTML = `<input aria-label="Size" name="variants[${i}][size]" placeholder="Size"><input aria-label="SKU biến thể" name="variants[${i}][sku]" placeholder="SKU biến thể"><input aria-label="Số lượng tồn" type="number" min="0" name="variants[${i}][stock_quantity]" placeholder="Tồn kho"><button class="btn sm gray" type="button" data-remove-row aria-label="Xóa biến thể">×</button>`; rows.append(row);
 });
 rows?.addEventListener('click', e => { if (e.target.closest('[data-remove-row]')) e.target.closest('.vr')?.remove(); });
 const picker = document.getElementById('product-images'), preview = document.getElementById('image-preview');
 picker?.addEventListener('change', () => { preview.replaceChildren(); [...picker.files].slice(0,5).forEach(file => { if (!file.type.startsWith('image/')) return; const img=document.createElement('img'); img.alt=file.name; img.width=72; img.height=72; img.src=URL.createObjectURL(file); preview.append(img); }); });
})();
</script>
@endpush
