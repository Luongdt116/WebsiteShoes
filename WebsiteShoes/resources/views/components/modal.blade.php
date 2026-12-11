@props([
    'id',
    'title' => null,
    'maxWidth' => '500px',
])

<div class="modal" id="{{ $id }}" onclick="if (event.target === this) closeModal('{{ $id }}')">
    <div class="modal-content" @style(["max-width: {$maxWidth}"])>
        <span class="close-modal" onclick="closeModal('{{ $id }}')">×</span>
        @if($title)
            <h3>{{ $title }}</h3>
        @endif
        {{ $slot }}
    </div>
</div>