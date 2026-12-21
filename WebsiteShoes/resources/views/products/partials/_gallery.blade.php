@php($galleryImages=collect(data_get($product,'images',[])))
@php($mainImage=$galleryImages->first())
<div class="col-2 product-gallery">
    @if($mainImage && data_get($mainImage,'url'))
        <img id="product-main-image" class="product-gallery-main" src="{{ data_get($mainImage,'url') }}" alt="{{ data_get($mainImage,'alt',data_get($product,'name','Sản phẩm')) }}">
        @if($galleryImages->count()>1)<div class="product-gallery-thumbs" aria-label="Ảnh sản phẩm">@foreach($galleryImages as $index=>$image)@if(data_get($image,'url'))<button type="button" class="product-gallery-thumb" data-gallery-image data-gallery-src="{{ data_get($image,'url') }}" data-gallery-alt="{{ data_get($image,'alt',data_get($product,'name','Sản phẩm')) }}" aria-label="Xem ảnh {{ $index+1 }}" aria-pressed="{{ $index===0 ? 'true':'false' }}"><img src="{{ data_get($image,'url') }}" alt="" loading="lazy"></button>@endif @endforeach</div>@endif
    @else<div class="product-gallery-placeholder" role="img" aria-label="Sản phẩm chưa có ảnh">Chưa có ảnh sản phẩm</div>@endif
</div>
