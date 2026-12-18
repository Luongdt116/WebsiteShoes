@extends('layouts.admin')
@php
    $editing = isset($category);
    $routeName = $editing ? 'admin.categories.update' : 'admin.categories.store';
    $formReady = \Illuminate\Support\Facades\Route::has($routeName);
    $category = $category ?? null;
@endphp
@section('title',$editing ? 'Sửa danh mục' : 'Thêm danh mục')
@section('page-title',$editing ? 'Sửa Danh Mục' : 'Thêm Danh Mục')
@section('content')
<div class="card" style="max-width:720px;margin:0 auto">
    <div class="bar"><h3>{{ $editing ? 'Cập nhật danh mục' : 'Tạo danh mục mới' }}</h3><span class="sp"></span>@if(Route::has('admin.categories.index'))<a class="btn sm gray" href="{{ route('admin.categories.index') }}">Quay lại</a>@endif</div>
    @if(!$formReady)<p class="hint" role="status">Biểu mẫu đang chờ backend xác nhận route {{ $routeName }}.</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ $formReady ? ($editing ? route($routeName,data_get($category,'id')) : route($routeName)) : '#' }}">
        @csrf @if($editing)@method('PUT')@endif
        <fieldset @disabled(!$formReady) style="border:0;padding:0">
        <div class="row2"><div class="fg"><label for="category-name">Tên danh mục *</label><input id="category-name" name="name" value="{{ old('name',data_get($category,'name')) }}" required></div><div class="fg"><label for="group_type">Nhóm danh mục *</label><select id="group_type" name="group_type" required>@foreach(($groupTypes ?? ['shoe' => 'Giày', 'accessory' => 'Phụ kiện']) as $key=>$label)<option value="{{ $key }}" @selected(old('group_type',data_get($category,'group_type')) == $key)>{{ $label }}</option>@endforeach</select></div></div>
        <div class="row2"><div class="fg"><label for="slug">Slug</label><input id="slug" name="slug" value="{{ old('slug',data_get($category,'slug')) }}" aria-describedby="slug-help"><small id="slug-help" class="hint">Để trống nếu muốn backend tự xử lý theo quy tắc đã xác nhận.</small></div><div class="fg"><label for="size_chart_key">Bảng size áp dụng</label><select id="size_chart_key" name="size_chart_key"><option value="">Không dùng bảng size</option>@foreach(($sizeChartGroups ?? []) as $group)<option value="{{ data_get($group,'chart_key') }}" @selected((string)old('size_chart_key',data_get($category,'size_chart_key')) === (string)data_get($group,'chart_key'))>{{ data_get($group,'name',data_get($group,'chart_key')) }} ({{ data_get($group,'chart_key') }})</option>@endforeach</select></div></div>
        <div class="fg"><label for="description">Mô tả</label><textarea id="description" name="description" rows="3">{{ old('description',data_get($category,'description')) }}</textarea></div>
        <div class="fg"><label for="is_active">Trạng thái</label><select id="is_active" name="is_active"><option value="1" @selected(old('is_active',data_get($category,'is_active',1)) == 1)>Đang hiển thị</option><option value="0" @selected(old('is_active',data_get($category,'is_active',1)) == 0)>Đang ẩn</option></select></div>
        </fieldset>
        <button class="btn" type="submit" @disabled(!$formReady)>{{ $editing ? 'Lưu thay đổi' : 'Tạo danh mục' }}</button>
        @if(Route::has('admin.categories.index'))<a class="btn gray" href="{{ route('admin.categories.index') }}">Quay lại</a>@endif
    </form>
</div>
@endsection
