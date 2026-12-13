@extends('layouts.admin')
@section('title','Tồn kho - Admin')
@section('page-title','Cập Nhật Tồn Kho')
@push('styles')<style>.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>@endpush
@section('content')
@php($variants = $product->variants ?? collect())
@php($stockReady = \Illuminate\Support\Facades\Route::has('admin.products.stock.update'))
<div class="card">
    <div class="bar"><div><h3>{{ $product->name }}</h3><span class="hint">SKU: {{ $product->sku }}</span></div><span class="sp"></span>@if(Route::has('admin.products.index'))<a class="btn sm gray" href="{{ route('admin.products.index') }}">Quay lại</a>@endif</div>
    @if(!$stockReady)<p class="hint" role="status">Chưa có route cập nhật tồn kho được xác nhận. Biểu mẫu chỉ hiển thị dữ liệu hiện tại.</p>@endif
    <form method="POST" action="{{ $stockReady ? route('admin.products.stock.update',$product->id) : '#' }}">@csrf @if($stockReady)@method('PATCH')@endif
    <fieldset @disabled(!$stockReady) style="border:0;padding:0"><div class="wrap"><table><thead><tr><th>Size</th><th>SKU biến thể</th><th>Số lượng tồn</th></tr></thead><tbody>
        @forelse($variants as $variant)<tr><td>{{ data_get($variant,'size','—') }}</td><td>{{ data_get($variant,'variant_sku','—') }}</td><td><label class="sr-only" for="stock-{{ data_get($variant,'id') }}">Tồn kho size {{ data_get($variant,'size') }}</label><input id="stock-{{ data_get($variant,'id') }}" type="number" min="0" name="stocks[{{ data_get($variant,'id') }}]" value="{{ old('stocks.'.data_get($variant,'id'),data_get($variant,'stock_quantity')) }}" required></td></tr>
        @empty<tr><td colspan="3" class="hint" role="status">Sản phẩm chưa có biến thể size.</td></tr>@endforelse
    </tbody></table></div></fieldset>@if($variants->isNotEmpty())<button class="btn" type="submit" @disabled(!$stockReady)>Lưu tồn kho</button>@endif
    </form>
</div>
@endsection
