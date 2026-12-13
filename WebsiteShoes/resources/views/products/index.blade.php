@extends('layouts.app')

@section('title', 'Sản Phẩm Giày - Hucestore')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
@endpush

@section('content')
@php
    $products = $products ?? collect();
    $validationErrors = $validationErrors ?? [];
    $backendError = $backendError ?? null;
    $hasPages = is_object($products) && method_exists($products, 'hasPages') && $products->hasPages();
@endphp

    <div class="small-container tv2-catalog-section" data-tv2-catalog-root>
        <div class="row row-2">
            <h2>Tất Cả Giày</h2>
        </div>

        @if(!empty($validationErrors))
            <div class="tv2-state-message tv2-state-message--error" role="alert">
                @foreach((array) $validationErrors as $messages)
                    @foreach((array) $messages as $msg)
                        <p>{{ $msg }}</p>
                    @endforeach
                @endforeach
            </div>
        @endif

        <!-- ===== SECTION: bộ lọc giày ===== -->
        @include('products.partials._filter-shoes')

        <div class="tv2-loading-indicator" role="status" aria-live="polite">
            Đang tải danh sách giày...
        </div>

        @if(!empty($backendError))
            <div class="tv2-state-message tv2-state-message--error" role="alert">
                <p>{{ $backendError }}</p>
                <a href="{{ route('products.index') }}" class="btn">Tải lại</a>
            </div>
        @else
            <!-- ===== SECTION: danh sách giày (chỉ category group_type = 'shoe') ===== -->
            <div class="row tv2-grid-list">
                @forelse($products as $product)
                    <x-product-card :product="$product" variant="default" />
                @empty
                    <p class="tv2-state-message">Không tìm thấy mẫu giày phù hợp với bộ lọc hiện tại.</p>
                @endforelse
            </div>

            @if($hasPages)
                <div style="margin: 20px 0 40px;">
                    @if(\Illuminate\Support\Facades\View::exists('components.pagination'))
                        <x-pagination :paginator="$products" />
                    @else
                        {{ $products->withQueryString()->links() }}
                    @endif
                </div>
            @endif
        @endif
    </div>

    @include('chatbot.partials._widget', ['mode' => 'recommend'])
@endsection

@push('scripts')
    <script src="{{ asset('js/catalog.js') }}"></script>
    <script src="{{ asset('js/chatbot.js') }}"></script>
@endpush