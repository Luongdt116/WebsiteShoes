@php($reviewRouteReady=\Illuminate\Support\Facades\Route::has('reviews.store'))
<section class="review-form-card" aria-labelledby="review-form-title">
    <h3 id="review-form-title">Viết nhận xét của bạn</h3>
    @if(!empty($reviewFeedback))<p class="review-feedback {{ data_get($reviewFeedback,'type') === 'error' ? 'is-error' : 'is-pending' }}" role="status">{{ data_get($reviewFeedback,'message') }}</p>@endif
    @if($errors->has('rating') || $errors->has('comment'))<div class="review-feedback is-error" role="alert">@foreach($errors->get('rating') as $error)<p>{{ $error }}</p>@endforeach @foreach($errors->get('comment') as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @guest
        <p class="hint">Vui lòng đăng nhập để gửi đánh giá.</p>@if(\Illuminate\Support\Facades\Route::has('account'))<a class="btn btn-outline" href="{{ route('account',['redirect'=>'review']) }}">Đăng nhập / Đăng ký</a>@endif
    @else
        @if(!$reviewRouteReady)<p class="hint" role="status">Gửi đánh giá đang chờ backend đăng ký route.</p>
        @elseif($canSubmitReview)
            <form method="POST" action="{{ route('reviews.store') }}">@csrf<input type="hidden" name="product_id" value="{{ data_get($product,'id') }}">
                <div class="form-group"><label for="review-rating">Số sao</label><select id="review-rating" name="rating" required><option value="">Chọn số sao</option>@foreach([5,4,3,2,1] as $rating)<option value="{{ $rating }}" @selected((string)old('rating') === (string)$rating)>{{ $rating }} sao</option>@endforeach</select>@error('rating')<small class="review-error">{{ $message }}</small>@enderror</div>
                <div class="form-group"><label for="review-comment">Nhận xét</label><textarea id="review-comment" name="comment" rows="4" maxlength="2000" required>{{ old('comment') }}</textarea>@error('comment')<small class="review-error">{{ $message }}</small>@enderror</div>
                <button class="btn" type="submit">Gửi đánh giá</button>
            </form>
        @else<p class="hint" role="status">{{ $reviewMessage ?: 'Hiện chưa thể gửi đánh giá cho sản phẩm này.' }}</p>@endif
    @endguest
</section>
@push('styles')<style>.review-form-card{background:#f9f9f9;padding:20px;border-radius:8px;margin:22px 0}.review-form-card h3{margin-bottom:14px}.review-feedback{padding:10px 12px;border-radius:6px;margin:10px 0}.review-feedback.is-pending{background:#fff8e6;color:#795b00}.review-feedback.is-error,.review-error{color:#c0392b}.review-error{display:block;font-size:12px}</style>@endpush
