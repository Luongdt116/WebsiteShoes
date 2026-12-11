@extends('layouts.app')

@section('title', 'Hucestore | Cửa Hàng Thể Thao & Thời Trang')

@section('content')
    @include('home.partials._banner')

    @include('home.partials._featured-categories')

    <div class="small-container">
        <h2 class="title">Sản Phẩm Bán Chạy</h2>
        <div class="row">
            @foreach($bestSellerProducts ?? [] as $product)
                <x-product-card :product="$product" variant="default" />
            @endforeach
        </div>

        <h2 class="title">Sản Phẩm Mới Nhất</h2>
        <div class="row">
            @foreach($newestProducts ?? [] as $product)
                <x-product-card :product="$product" variant="default" />
            @endforeach
        </div>
    </div>

    {{-- Điểm chờ tích hợp Chatbot của TV3 (Phase 06) --}}
    @includeIf('chatbot.partials._widget', ['mode' => 'recommend'])
@endsection