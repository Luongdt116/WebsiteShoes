@extends('layouts.app')
@section('title',data_get($product,'name','Sản phẩm') . ' - Hucestore')
@section('content')
<div class="small-container single-product">
    <div class="row product-detail-row">
        @include('products.partials._gallery',['product'=>$product])
        @include('products.partials._info',['product'=>$product,'variants'=>$variants ?? collect(),'canAddToCart'=>$canAddToCart ?? false])
    </div>
    @include('products.partials._reviews',['product'=>$product])
    @include('products.partials._related',['relatedProducts'=>$relatedProducts ?? collect()])
</div>
    @if(data_get($product,'category.size_chart_key'))@includeIf('chatbot.partials._widget',['mode'=>'size','product'=>$product])@endif
@endsection
@push('styles')<style>.single-product{margin-top:45px;margin-bottom:60px}.product-detail-row{align-items:flex-start;gap:28px}.product-detail-row>.col-2{flex:1}.product-gallery-main{width:100%;aspect-ratio:1/1;object-fit:cover}.product-gallery-thumbs{display:flex;gap:10px;margin-top:10px;overflow-x:auto}.product-gallery-thumb{flex:0 0 72px;padding:0;border:2px solid transparent;background:#fff;cursor:pointer}.product-gallery-thumb[aria-pressed="true"]{border-color:#ff523b}.product-gallery-thumb img{width:68px;height:68px;object-fit:cover;display:block}.product-gallery-placeholder{display:grid;place-items:center;aspect-ratio:1/1;background:#f5f6fa;color:#777}.product-stock{margin:10px 0;color:#555}.product-buy-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:14px}.product-buy-row input{width:76px;height:42px}.product-size-select{max-width:240px}.product-size-guide{display:inline-block;border:0;background:transparent;color:#ff523b;text-decoration:underline;cursor:pointer;padding:8px 0}.product-description{white-space:pre-line}.related-products{margin-top:48px}.related-products-grid{display:flex;flex-wrap:wrap;gap:16px}@media(max-width:600px){.single-product{margin-top:20px}.product-detail-row{display:block}.product-detail-row>.col-2{margin-bottom:24px}.related-products-grid{display:block}}</style>@endpush
@push('scripts')<script>
(() => {
 const main=document.getElementById('product-main-image');
 document.querySelectorAll('[data-gallery-image]').forEach(button=>button.addEventListener('click',()=>{if(!main)return;main.src=button.dataset.gallerySrc;main.alt=button.dataset.galleryAlt;document.querySelectorAll('[data-gallery-image]').forEach(item=>item.setAttribute('aria-pressed',String(item===button)))}));
 const select=document.getElementById('product-variant'), quantity=document.getElementById('product-quantity'), stock=document.getElementById('product-stock-message'), submit=document.getElementById('add-to-cart-submit');
 const updateVariant=()=>{if(!select||!quantity||!stock||!submit)return;const option=select.selectedOptions[0];if(!option||!option.value){stock.textContent=select.dataset.chooseLabel || 'Chọn biến thể để xem tồn kho.';submit.disabled=true;return}stock.textContent=option.dataset.stockLabel || '';if(option.dataset.stockMax)quantity.max=option.dataset.stockMax;else quantity.removeAttribute('max');submit.disabled=option.dataset.canAdd!=='1'};
 select?.addEventListener('change',updateVariant);updateVariant();
})();
</script>@endpush
