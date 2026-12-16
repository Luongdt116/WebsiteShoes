@extends('layouts.app')

@section('title', ($product->name ?? 'Chi tiết sản phẩm') . ' - Hucestore')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">
@endpush

@section('content')
    <div class="small-container single-product">
        <div class="row single-product-main">
            @includeIf('products.partials._gallery')
            @includeIf('products.partials._info')
        </div>

        @includeIf('products.partials._reviews')
        @includeIf('products.partials._related')
    </div>

    {{-- Điểm chờ nhúng Chatbot mode product-size (Phase 06 - Task 14) --}}
@endsection
