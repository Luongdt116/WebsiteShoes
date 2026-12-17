@extends('layouts.app')

@section('title', $product->name . ' - Hucestore')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">
@endpush

@section('content')
    <div class="small-container single-product">
        <div class="row">
            @includeIf('products.partials._gallery')
            @includeIf('products.partials._info')
        </div>

        @includeIf('products.partials._reviews')
        @includeIf('products.partials._related')
    </div>

    {{-- Điểm chờ nhúng Chatbot mode size (Phase 06 - Task 14) --}}
@endsection

@push('scripts')
    <script src="{{ asset('js/product-detail.js') }}"></script>
@endpush
