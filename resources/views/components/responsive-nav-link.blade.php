@props(['active'])

@php
$classes = ($active ?? false) ? 'breeze-resp-link is-active' : 'breeze-resp-link';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
