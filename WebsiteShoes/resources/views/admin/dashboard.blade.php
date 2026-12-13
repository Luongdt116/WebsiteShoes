@extends('layouts.admin')

@section('title', 'Tổng quan - Admin')
@section('page-title', 'Tổng quan')

@section('content')
    @php
        $stats = $stats ?? [];
        $ordersByStatus = $ordersByStatus ?? collect();
        $bestSellers = $bestSellers ?? collect();
        $recentOrders = $recentOrders ?? collect();
    @endphp
    <section class="stats" aria-label="Thống kê tổng quan">
        @foreach (($stats ?: [[], [], [], []]) as $stat)
            <article class="stat">
                <span>{{ data_get($stat, 'label', 'Chưa có dữ liệu') }}</span>
                <b>{{ data_get($stat, 'value', '—') }}</b>
                @if (data_get($stat, 'caption'))<small class="hint">{{ data_get($stat, 'caption') }}</small>@endif
            </article>
        @endforeach
    </section>

    <div class="grid2" style="margin-top:24px">
        <section class="card">
            <h3>Đơn hàng theo trạng thái</h3>
            @if (count($ordersByStatus))
                <div class="chart" role="list" aria-label="Số đơn theo trạng thái">
                    @foreach ($ordersByStatus as $item)
                        <div role="listitem">
                            <i aria-hidden="true" style="height:{{ max(8, (int) data_get($item, 'chart_height', 8)) }}px"></i>
                            <strong>{{ data_get($item, 'count', '—') }}</strong><br>
                            <span>{{ data_get($item, 'label', '—') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="hint" role="status">Chưa có dữ liệu đơn hàng.</p>
            @endif
        </section>
        <section class="card">
            <h3>Sản phẩm bán chạy</h3>
            @if (count($bestSellers))
                <div class="wrap"><table><thead><tr><th>Sản phẩm</th><th>SKU</th><th class="r">Đã bán</th><th class="r">Giá</th></tr></thead><tbody>
                    @foreach ($bestSellers as $product)
                        <tr><td>{{ data_get($product, 'name', '—') }}</td><td>{{ data_get($product, 'sku', '—') }}</td><td class="r">{{ data_get($product, 'sold_quantity', '—') }}</td><td class="r">{{ money(data_get($product, 'price')) }}</td></tr>
                    @endforeach
                </tbody></table></div>
            @else
                <p class="hint" role="status">Chưa có sản phẩm bán chạy.</p>
            @endif
        </section>
    </div>

    <section class="card">
        <h3>Đơn hàng gần đây</h3>
        @if (count($recentOrders))
            <div class="wrap"><table><thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Trạng thái</th><th class="r">Tổng tiền</th></tr></thead><tbody>
                @foreach ($recentOrders as $order)
                    <tr>
                        <td>{{ data_get($order, 'code', '—') }}</td><td>{{ data_get($order, 'customer_name', '—') }}</td><td>{{ data_get($order, 'created_at', '—') }}</td>
                        <td><span class="badge {{ data_get($order, 'status_class', 'pending') }}">{{ data_get($order, 'status_label', '—') }}</span></td>
                        <td class="r price">{{ money(data_get($order, 'total')) }}</td>
                    </tr>
                @endforeach
            </tbody></table></div>
        @else
            <p class="hint" role="status">Chưa có đơn hàng gần đây.</p>
        @endif
    </section>
@endsection
