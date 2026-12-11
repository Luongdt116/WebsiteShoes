@php
    use Illuminate\Support\Facades\Route;

    $homeUrl = Route::has('home') ? route('home') : url('/');
    $productsUrl = Route::has('products.index') ? route('products.index') : url('/products');
    $accessoriesUrl = Route::has('accessories.index') ? route('accessories.index') : url('/accessories');
    $aboutUrl = Route::has('about') ? route('about') : url('/about');
    $contactUrl = Route::has('contact') ? route('contact') : url('/contact');
    $accountUrl = Route::has('account') ? route('account') : url('/account');
    $cartUrl = Route::has('cart.index') ? route('cart.index') : url('/cart');
    $isHome = request()->routeIs('home') || request()->is('/');
    $isCart = request()->routeIs('cart.index') || request()->is('cart');
@endphp
<div class="header-nav">
    <div class="container">
        <div class="navbar">
            <div class="logo">
                @if($isHome)
                    <a href="{{ $homeUrl }}" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">
                        <img src="{{ asset('images/logo.png') }}" width="125" alt="Hucestore Logo">
                    </a>
                @else
                    <a href="{{ $homeUrl }}">
                        <img src="{{ asset('images/logo.png') }}" width="125" alt="Hucestore Logo">
                    </a>
                @endif
            </div>

            <nav aria-label="Điều hướng chính">
                <ul id="MenuItems">
                    <li>
                        <a href="{{ $homeUrl }}" class="{{ $isHome ? 'active' : '' }}">Trang chủ</a>
                    </li>
                    <li>
                        <a href="{{ $productsUrl }}" class="{{ request()->routeIs('products.*') || request()->is('products*') ? 'active' : '' }}">Sản phẩm</a>
                    </li>
                    <li>
                        <a href="{{ $accessoriesUrl }}" class="{{ request()->routeIs('accessories.*') || request()->is('accessories*') ? 'active' : '' }}">Phụ kiện</a>
                    </li>
                    <li>
                        <a href="{{ $aboutUrl }}" class="{{ request()->routeIs('about') || request()->is('about') ? 'active' : '' }}">Giới thiệu</a>
                    </li>
                    <li>
                        <a href="{{ $contactUrl }}" class="{{ request()->routeIs('contact') || request()->is('contact') ? 'active' : '' }}">Liên hệ</a>
                    </li>
                    <li>
                        <a href="{{ $accountUrl }}" class="{{ request()->routeIs('account*') || request()->is('account*') ? 'active' : '' }}">Tài khoản</a>
                    </li>
                </ul>
            </nav>

            <div class="cart-icon-container">
                @if($isCart)
                    <a href="{{ $cartUrl }}" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" aria-label="Giỏ hàng">
                        <img src="{{ asset('images/cart.png') }}" width="30" height="30" alt="Giỏ hàng">
                    </a>
                @else
                    <a href="{{ $cartUrl }}" aria-label="Giỏ hàng">
                        <img src="{{ asset('images/cart.png') }}" width="30" height="30" alt="Giỏ hàng">
                    </a>
                @endif
                <span class="cart-badge" id="headerCartBadge">{{ $cartCount ?? 0 }}</span>
            </div>

            <img src="{{ asset('images/menu.png') }}" class="menu-icon" onclick="menutoggle()" alt="Mở menu">
        </div>
    </div>
</div>