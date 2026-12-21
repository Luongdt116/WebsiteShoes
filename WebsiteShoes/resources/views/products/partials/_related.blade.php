@php($related=collect($relatedProducts ?? []))
@if($related->isNotEmpty())<section class="related-products"><div class="row row-2"><h2>Sản Phẩm Liên Quan</h2></div><div class="related-products-grid">@foreach($related as $relatedProduct)<x-product-card :product="$relatedProduct" variant="default" />@endforeach</div></section>@endif
