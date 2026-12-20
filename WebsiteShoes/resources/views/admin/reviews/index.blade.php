@extends('layouts.admin')
@section('title','Đánh giá - Admin')
@section('page-title','Quản Lý Đánh Giá')
@section('content')
@php($items=$reviews ?? collect())
<div class="card">
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="GET" action="{{ \Illuminate\Support\Facades\Route::has('admin.reviews.index') ? route('admin.reviews.index') : url()->current() }}" class="bar">
        <label class="sr-only" for="review-search">Tìm đánh giá</label><input id="review-search" type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo sản phẩm / khách hàng">
        <label class="sr-only" for="review-status">Trạng thái đánh giá</label><select id="review-status" name="status"><option value="">Tất cả trạng thái</option>@foreach(($statusOptions ?? ['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','rejected'=>'Từ chối']) as $key=>$label)<option value="{{ $key }}" @selected((string)request('status') === (string)$key)>{{ $label }}</option>@endforeach</select>
        <label class="sr-only" for="review-rating">Số sao</label><select id="review-rating" name="rating"><option value="">Tất cả số sao</option>@foreach(($ratingOptions ?? [5=>'5 sao',4=>'4 sao',3=>'3 sao','1-2'=>'1 - 2 sao']) as $key=>$label)<option value="{{ $key }}" @selected((string)request('rating') === (string)$key)>{{ $label }}</option>@endforeach</select>
        <button class="btn sm dark" type="submit">Lọc</button><a class="btn sm gray" href="{{ \Illuminate\Support\Facades\Route::has('admin.reviews.index') ? route('admin.reviews.index') : url()->current() }}">Xóa lọc</a>
    </form>
    <div class="wrap"><table><thead><tr><th>Sản phẩm</th><th>Khách hàng</th><th>Đánh giá</th><th>Nội dung</th><th>Đơn hàng</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
    @forelse($items as $review)<tr><td>{{ data_get($review,'product.name','—') }}</td><td>{{ data_get($review,'user.name','—') }}</td><td class="stars">{{ data_get($review,'rating','—') }} / 5</td><td>{{ data_get($review,'content','—') }}</td><td>{{ data_get($review,'order.order_code','—') }}</td><td><span class="badge {{ data_get($review,'status_class','') }}">{{ data_get($review,'status_label','—') }}</span></td><td>
        @if(data_get($review,'can_approve') && Route::has('admin.reviews.approve'))<form method="POST" class="inline-form" action="{{ route('admin.reviews.approve',data_get($review,'id')) }}">@csrf @method('PATCH')<button class="btn sm" type="submit">Duyệt</button></form>@endif
        @if(data_get($review,'can_reject') && Route::has('admin.reviews.reject'))<form method="POST" class="inline-form" action="{{ route('admin.reviews.reject',data_get($review,'id')) }}" onsubmit="return confirm('Từ chối đánh giá này?')">@csrf @method('PATCH')<button class="btn sm gray" type="submit">Từ chối</button></form>@endif
        @if(!data_get($review,'can_approve') && !data_get($review,'can_reject'))<span class="hint">—</span>@endif
    </td></tr>
    @empty<tr><td colspan="7" class="hint" role="status">{{ isset($backendError) && $backendError ? 'Không tải được danh sách đánh giá.' : 'Chưa có đánh giá phù hợp.' }}</td></tr>@endforelse
    </tbody></table></div>
    @if(method_exists($items,'links'))<div class="pagination-box">{{ $items->withQueryString()->links() }}</div>@endif
    <p class="hint">Chỉ đánh giá được backend duyệt mới hiển thị công khai.</p>
</div>
@endsection
@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>@endpush
