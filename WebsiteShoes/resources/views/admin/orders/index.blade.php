@extends('layouts.admin')
@section('title','Đơn hàng - Admin')
@section('page-title','Quản Lý Đơn Hàng')
@section('content')
@php($items=$orders ?? collect())
<div class="card">
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="GET" action="{{ \Illuminate\Support\Facades\Route::has('admin.orders.index') ? route('admin.orders.index') : url()->current() }}" class="bar">
        <label class="sr-only" for="order-search">Tìm mã đơn hoặc khách hàng</label><input id="order-search" name="q" type="search" value="{{ request('q') }}" placeholder="Mã đơn / khách hàng">
        <label class="sr-only" for="order-status">Trạng thái đơn</label><select id="order-status" name="status"><option value="">Tất cả trạng thái</option>@foreach(($statusOptions ?? []) as $key=>$label)<option value="{{ $key }}" @selected((string)request('status') === (string)$key)>{{ $label }}</option>@endforeach</select>
        <button class="btn sm dark" type="submit">Lọc</button><a class="btn sm gray" href="{{ \Illuminate\Support\Facades\Route::has('admin.orders.index') ? route('admin.orders.index') : url()->current() }}">Xóa lọc</a>
    </form>
    <div class="wrap"><table><thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Thanh toán</th><th class="r">Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead><tbody>
    @forelse($items as $order)<tr><td><b>{{ data_get($order,'order_code','—') }}</b></td><td>{{ data_get($order,'customer_name',data_get($order,'user.name','—')) }}</td><td>{{ data_get($order,'created_at')?->format('d/m/Y') ?? '—' }}</td><td>{{ data_get($order,'payment_method_label','—') }}</td><td class="r price">{{ money(data_get($order,'total_amount')) }}</td><td><span class="badge {{ data_get($order,'status_class','') }}">{{ data_get($order,'status_label','—') }}</span></td><td>@if(\Illuminate\Support\Facades\Route::has('admin.orders.show'))<a class="btn sm" href="{{ route('admin.orders.show',data_get($order,'id')) }}">Chi tiết</a>@endif</td></tr>
    @empty<tr><td colspan="7" class="hint" role="status">{{ isset($backendError) && $backendError ? 'Không tải được danh sách đơn hàng.' : 'Chưa có đơn hàng phù hợp.' }}</td></tr>@endforelse
    </tbody></table></div>
    @if(method_exists($items,'links'))<div class="pagination-box">{{ $items->withQueryString()->links() }}</div>@endif
</div>
@endsection
@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>@endpush
