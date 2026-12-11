@props([
    'paginator' => null,
])

@if($paginator && method_exists($paginator, 'hasPages') && $paginator->hasPages())
    <div class="pagination-wrapper">
        {{ $paginator->withQueryString()->links() }}
    </div>
@endif