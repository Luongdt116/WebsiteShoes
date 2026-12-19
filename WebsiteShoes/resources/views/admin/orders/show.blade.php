@extends('layouts.admin')
@section('title','Chi tiết đơn hàng - Admin')
@section('page-title','Chi Tiết Đơn Hàng')
@section('content')
@php($items=$order->items ?? collect())
<div class="card">
    <div class="bar"><div><h3>Đơn {{ data_get($order,'order_code','—') }}</h3><span class="hint">Ngày đặt: {{ data_get($order,'created_at')?->format('d/m/Y H:i') ?? '—' }}</span></div><span class="sp"></span>@if(Route::has('admin.orders.index'))<a class="btn sm gray" href="{{ route('admin.orders.index') }}">Quay lại danh sách</a>@endif</div>
    <div class="grid2"><section><h3>Khách hàng</h3><p>{{ data_get($order,'customer_name',data_get($order,'user.name','—')) }}</p><p>{{ data_get($order,'customer_email',data_get($order,'user.email','—')) }}</p><p>{{ data_get($order,'phone','—') }}</p><p>{{ data_get($order,'shipping_address','—') }}</p></section><section><h3>Thanh toán và trạng thái</h3><p>Phương thức: {{ data_get($order,'payment_method_label','—') }}</p><p>Thanh toán: <span class="badge {{ data_get($order,'payment_status_class','') }}">{{ data_get($order,'payment_status_label','—') }}</span></p><p>Đơn hàng: <span class="badge {{ data_get($order,'status_class','') }}">{{ data_get($order,'status_label','—') }}</span></p></section></div>
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
</div>
<section class="card"><h3>Sản phẩm trong đơn</h3><div class="wrap"><table><thead><tr><th>Sản phẩm</th><th>Size</th><th class="r">Đơn giá</th><th class="r">Số lượng</th><th class="r">Thành tiền</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ data_get($item,'product_name','—') }}</td><td>{{ data_get($item,'size','—') }}</td><td class="r">{{ money(data_get($item,'unit_price')) }}</td><td class="r">{{ data_get($item,'quantity','—') }}</td><td class="r">{{ money(data_get($item,'line_total')) }}</td></tr>@empty<tr><td colspan="5" class="hint">Không có chi tiết sản phẩm.</td></tr>@endforelse
</tbody><tfoot><tr><th colspan="4" class="r">Tổng tiền server trả</th><th class="r price">{{ money(data_get($order,'total_amount')) }}</th></tr></tfoot></table></div>
</section>
<section class="card"><h3>Thao tác đơn hàng</h3>
    @if(Route::has('admin.orders.status') && data_get($order,'can_update_status') && count($allowedStatuses ?? []))<form method="POST" action="{{ route('admin.orders.status',data_get($order,'id')) }}" class="bar">@csrf @method('PATCH')<label for="next-status">Cập nhật trạng thái</label><select id="next-status" name="status" required>@foreach($allowedStatuses as $key=>$label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select><button class="btn" type="submit">Lưu trạng thái</button></form>@endif
    @if(Route::has('admin.orders.payment') && data_get($order,'can_update_payment') && !empty($paymentStatusOptions))<form method="POST" action="{{ route('admin.orders.payment',data_get($order,'id')) }}" class="bar">@csrf @method('PATCH')<label for="payment-status">Cập nhật thanh toán</label><select id="payment-status" name="payment_status" required>@foreach(($paymentStatusOptions ?? []) as $key=>$label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select><button class="btn" type="submit">Lưu thanh toán</button></form>@endif
    @if(Route::has('admin.orders.cancel') && data_get($order,'can_cancel'))<form method="POST" action="{{ route('admin.orders.cancel',data_get($order,'id')) }}" onsubmit="return confirm('Xác nhận hủy đơn hàng?')">@csrf @method('PATCH')<button class="btn gray" type="submit">Hủy đơn hàng</button></form>@endif
    @if(!(Route::has('admin.orders.status') && data_get($order,'can_update_status')) && !(Route::has('admin.orders.payment') && data_get($order,'can_update_payment') && !empty($paymentStatusOptions)) && !(Route::has('admin.orders.cancel') && data_get($order,'can_cancel')))<p class="hint">Không có thao tác nào được backend cho phép với đơn hàng này.</p>@endif
</section>
@endsection
