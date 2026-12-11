@php
    use Illuminate\Support\Facades\Route;
    $productsUrl = Route::has('products.index') ? route('products.index') : url('/products');
@endphp
<div class="header">
    <div class="container">
        <div class="row">
            <div class="col-2">
                <h1>Nâng Tầm Phong Cách <br>Tập Luyện Của Bạn!</h1>
                <p>Thành công không phải là sự bùng nổ tức thời. Đó là tính kỷ luật và sự kiên trì. <br>Hãy bắt đầu ngay hôm nay.</p>
                <a href="{{ $productsUrl }}" class="btn">Khám Phá Ngay →</a>
            </div>
            <div class="col-2">
                <img src="{{ asset('images/image1.png') }}" alt="Hero Image">
            </div>
        </div>
    </div>
</div>