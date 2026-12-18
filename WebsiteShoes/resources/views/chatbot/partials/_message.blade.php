@php
    use Illuminate\Support\Facades\Route;

    $type = $type ?? 'ai';
    $showSizeGuide = $showSizeGuide ?? false;
    $defaultSizeChartUrl = Route::has('categories.size-chart')
        ? route('categories.size-chart', 'shoe_vn')
        : url('/categories/shoe_vn/size-chart');
    $sizeChartUrl = $sizeChartUrl ?? $defaultSizeChartUrl;

    $formattedMessage = preg_replace(
        '/\*\*(.+?)\*\*/u',
        '<strong>$1</strong>',
        e($message ?? '')
    );
@endphp

<div class="chat-msg {{ $type }}">
    @if(! empty($rawHtml))
        {!! $rawHtml !!}
    @else
        {!! nl2br($formattedMessage) !!}
    @endif

    @if($showSizeGuide)
        <div style="margin-top: 6px;">
            <a href="javascript:void(0)"
               onclick="openSizeGuide('{{ $sizeChartUrl }}')"
               style="color: #ff523b; font-weight: 600; text-decoration: underline; font-size: 12px;">
                Xem bảng hướng dẫn chọn size
            </a>
        </div>
    @endif
</div>
