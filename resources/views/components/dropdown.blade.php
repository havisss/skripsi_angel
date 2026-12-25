@props(['align' => 'right', 'width' => '48', 'contentClasses' => ''])

@php
$alignmentClasses = match ($align) {
    'left' => 'dropdown-panel--left',
    'top' => 'dropdown-panel--top',
    default => 'dropdown-panel--right',
};

$width = match ($width) {
    '48' => 'dropdown-panel--w48',
    default => $width,
};
@endphp

<div class="dropdown" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="tr-enter-ease"
            x-transition:enter-start="tr-opacity-0 tr-scale-95"
            x-transition:enter-end="tr-opacity-100 tr-scale-100"
            x-transition:leave="tr-leave-fast"
            x-transition:leave-start="tr-opacity-100 tr-scale-100"
            x-transition:leave-end="tr-opacity-0 tr-scale-95"
            class="dropdown-panel {{ $width }} {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="dropdown-inner {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
