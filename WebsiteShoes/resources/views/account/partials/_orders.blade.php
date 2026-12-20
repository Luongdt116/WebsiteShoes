<section class="account-orders" aria-labelledby="account-orders-title">
    <h2 id="account-orders-title" style="margin-top:40px">Đơn Hàng Của Tôi</h2>
    @if(isset($backendError) && $backendError)<p role="alert">{{ $backendError }}</p>@endif
    <div class="account-orders-wrap"><table><thead><tr><th>Mã đơn</th><th>Sản phẩm</th><th>Thanh toán</th><th>Trạng thái</th><th>Tổng tiền</th><th>Thao tác</th></tr></thead><tbody>
    @forelse($orders as $order)
        <tr><td><strong>{{ data_get($order,'order_code','—') }}</strong><br><small>{{ data_get($order,'created_at')?->format('d/m/Y') ?? '—' }}</small></td>
            <td>@forelse(data_get($order,'items',[]) as $item)<span>{{ data_get($item,'product_name_snapshot','—') }} ({{ data_get($item,'size_snapshot','—') }}) × {{ data_get($item,'quantity','—') }}</span>@if(!$loop->last)<br>@endif @empty<span>—</span>@endforelse</td>
            <td>{{ data_get($order,'payment_method_label','—') }}</td><td><span class="order-status">{{ data_get($order,'status_label','—') }}</span></td>
            <td class="price">{{ money(data_get($order,'total_amount')) }}</td><td>
                @if(data_get($order,'can_cancel') && \Illuminate\Support\Facades\Route::has('orders.cancel'))<form method="POST" action="{{ route('orders.cancel',data_get($order,'id')) }}" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">@csrf<button class="btn btn-outline" type="submit">Hủy đơn</button></form>@else<span class="hint">—</span>@endif
            </td>
        </tr>
    @empty<tr><td colspan="6" class="account-orders-empty" role="status">{{ isset($backendError) && $backendError ? 'Không tải được danh sách đơn hàng.' : 'Bạn chưa có đơn hàng nào.' }}</td></tr>@endforelse
    </tbody></table></div>
    @if(method_exists($orders,'links'))<div class="account-orders-pagination">{{ $orders->withQueryString()->links() }}</div>@endif
</section>
@push('styles')<style>.account-orders-wrap{overflow-x:auto;margin:18px 0 40px}.account-orders th{background:#ff523b;color:#fff;text-align:left;padding:10px;white-space:nowrap}.account-orders td{padding:10px;border-bottom:1px solid #eee;vertical-align:top}.account-orders-empty{text-align:center;padding:28px 12px!important;color:#777}.account-orders-pagination{display:flex;justify-content:flex-end}.account-orders form{margin:0}.order-status{display:inline-block;padding:3px 10px;border-radius:20px;background:#fff3f1;color:#563434;font-size:12px;white-space:nowrap}</style>@endpush
