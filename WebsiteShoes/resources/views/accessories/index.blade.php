@extends('layouts.app')

@section('title', 'Phụ Kiện Giày - Hucestore')

@section('content')
@php
    $products = $products ?? collect();
    $validationErrors = $validationErrors ?? [];
    $backendError = $backendError ?? null;
    $hasPages = is_object($products) && method_exists($products, 'hasPages') && $products->hasPages();
@endphp

    <div class="small-container">
        <div class="row row-2">
            <h2>Phụ Kiện Giày Chăm Sóc & Bảo Vệ</h2>
        </div>

        @if(!empty($validationErrors))
            <div class="catalog-state catalog-state--error" role="alert">
                @foreach((array) $validationErrors as $messages)
                    @foreach((array) $messages as $msg)
                        <p>{{ $msg }}</p>
                    @endforeach
                @endforeach
            </div>
        @endif

        <!-- ===== SECTION: bộ lọc phụ kiện ===== -->
        @include('accessories.partials._filter-accessories')

        @if(!empty($backendError))
            <div class="catalog-state catalog-state--error" role="alert">
                <p>{{ $backendError }}</p>
                <a href="{{ \Illuminate\Support\Facades\Route::has('accessories.index') ? route('accessories.index') : url()->current() }}" class="btn">Tải lại</a>
            </div>
        @else
            <!-- ===== SECTION: danh sách phụ kiện ===== -->
            <div class="row">
                @forelse($products as $product)
                    <x-product-card :product="$product" variant="default" />
                @empty
                    <p class="catalog-state">Không tìm thấy phụ kiện phù hợp với bộ lọc hiện tại.</p>
                @endforelse
            </div>

            @if($hasPages)
                <div class="catalog-pagination">
                    @if(\Illuminate\Support\Facades\View::exists('components.pagination'))
                        <x-pagination :paginator="$products" />
                    @else
                        {{ $products->withQueryString()->links() }}
                    @endif
                </div>
            @endif
        @endif
    </div>
    @includeIf('chatbot.partials._widget',['mode'=>'recommend'])
@endsection

@push('styles')
    <style>
        .catalog-state{margin:20px 0;color:#777}.catalog-state--error{padding:14px 18px;border:1px solid #d9534f;border-radius:6px;color:#a94442}.catalog-pagination{margin:20px 0 40px}
        @media(max-width:600px){.filter-bar label{width:100%;text-align:left}.filter-bar select{flex:1;min-width:150px}}
    </style>
@endpush
