@php
    $approvedReviews = $approvedReviews ?? collect();
    $ratingAverage = $ratingAverage ?? data_get($product,'rating_avg');
    $reviewCount = $reviewCount ?? data_get($product,'review_count','—');
    $ratingCounts = $ratingCounts ?? [];
@endphp
<section class="product-reviews" id="product-reviews" aria-labelledby="product-reviews-title">
    <div class="product-reviews-heading"><h2 id="product-reviews-title">Đánh Giá Sản Phẩm</h2>
        @if($ratingAverage !== null)<p><x-rating-stars :rating="$ratingAverage" /> <strong>{{ number_format((float)$ratingAverage,1) }}/5</strong> · {{ $reviewCount }} đánh giá đã duyệt</p>@else<p class="hint">Chưa có dữ liệu đánh giá.</p>@endif
    </div>
    <form method="GET" action="{{ url()->current() }}#product-reviews" class="review-filter"><label for="review-rating-filter">Lọc theo số sao</label><select id="review-rating-filter" name="rating"><option value="">Tất cả đánh giá ({{ data_get($ratingCounts,'all',0) }})</option>@foreach(($ratingOptions ?? [5=>'5 sao',4=>'4 sao',3=>'3 sao',2=>'2 sao',1=>'1 sao']) as $value=>$label)<option value="{{ $value }}" @selected((string)request('rating') === (string)$value)>{{ $label }} ({{ data_get($ratingCounts,(string)$value,0) }})</option>@endforeach</select><button class="btn btn-outline" type="submit">Lọc</button></form>
    @include('products.partials._review-form',['product'=>$product,'canSubmitReview'=>$canSubmitReview ?? false,'reviewMessage'=>$reviewMessage ?? null,'reviewFeedback'=>$reviewFeedback ?? null])
    @include('products.partials._review-list',['approvedReviews'=>$approvedReviews])
</section>
@push('styles')<style>.product-reviews{margin-top:42px}.product-reviews-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;border-bottom:1px solid #eee;padding-bottom:14px}.product-reviews-heading p{margin:0}.review-filter{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:16px 0}.review-filter select{width:auto;min-width:180px}.review-item{padding:16px 0;border-bottom:1px solid #eee}.review-author{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.review-author time{color:#777;font-size:12px}.review-item p{margin-top:8px;white-space:pre-line}.review-empty{color:#777;padding:12px 0}.review-pagination{display:flex;justify-content:flex-end;margin-top:16px}@media(max-width:600px){.review-filter{display:block}.review-filter select{width:100%;margin:8px 0}}</style>@endpush
