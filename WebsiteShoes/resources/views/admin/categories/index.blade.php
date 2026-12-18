@extends('layouts.admin')
@section('title','Danh mục - Admin')
@section('page-title','Danh Mục')
@section('content')
@php($items=$categories ?? collect())
<div class="card">
    <div class="bar"><h3>Danh mục sản phẩm</h3><span class="sp"></span>@if(Route::has('admin.categories.create'))<a class="btn" href="{{ route('admin.categories.create') }}">+ Thêm danh mục</a>@endif</div>
    @if(!Route::has('admin.categories.create'))<p class="hint" role="status">Thao tác tạo đang chờ backend đăng ký route.</p>@endif
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="wrap"><table><thead><tr><th>Tên</th><th>Nhóm</th><th>Slug</th><th>Nhóm bảng size</th><th>Thao tác</th></tr></thead><tbody>
    @forelse($items as $category)
        <tr><td>{{ data_get($category,'name','—') }}</td><td>{{ data_get($category,'group_type','—') }}</td><td>{{ data_get($category,'slug','—') }}</td><td>{{ data_get($category,'size_chart_key') ?: '—' }}</td><td>
            @if(Route::has('admin.categories.edit'))<a class="btn sm" href="{{ route('admin.categories.edit',data_get($category,'id')) }}">Sửa</a>@endif
            @if(Route::has('admin.categories.destroy'))<form class="inline-form" method="POST" action="{{ route('admin.categories.destroy',data_get($category,'id')) }}" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">@csrf @method('DELETE')<button type="submit" class="btn sm gray">Xóa</button></form>@endif
        </td></tr>
    @empty<tr><td colspan="5" class="hint" role="status">{{ isset($backendError) && $backendError ? 'Không tải được danh sách danh mục.' : 'Chưa có danh mục nào.' }}</td></tr>@endforelse
    </tbody></table></div>
    @if(method_exists($items,'links'))<div class="pagination-box">{{ $items->withQueryString()->links() }}</div>@endif
</div>
@endsection
