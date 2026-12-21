<div class="review-list">
    @forelse($approvedReviews as $review)
        <article class="review-item"><div class="review-author"><strong>{{ data_get($review,'user.full_name',data_get($review,'user.name','Khách hàng')) }}</strong><time datetime="{{ data_get($review,'created_at')?->toIso8601String() }}">{{ data_get($review,'created_at')?->format('d/m/Y') ?? '—' }}</time></div><x-rating-stars :rating="data_get($review,'rating',0)" /><p>{{ data_get($review,'comment','') }}</p></article>
    @empty<p class="review-empty" role="status">{{ isset($backendError) && $backendError ? 'Không tải được đánh giá.' : 'Chưa có đánh giá nào cho sản phẩm này.' }}</p>@endforelse
</div>
@if(method_exists($approvedReviews,'links'))<div class="review-pagination">{{ $approvedReviews->withQueryString()->links() }}</div>@endif
