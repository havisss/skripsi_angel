@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidth = [
    'sm' => 'modal-dialog--sm',
    'md' => 'modal-dialog--md',
    'lg' => 'modal-dialog--lg',
    'xl' => 'modal-dialog--xl',
    '2xl' => 'modal-dialog--2xl',
][$maxWidth];
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            // All focusable element types...
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)]
                // All non-disabled elements...
                .filter(el => ! el.hasAttribute('disabled'))
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable() { return this.focusables().slice(-1)[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) -1 },
    }"
    x-init="$watch('show', value => {
        if (value) {
            document.body.classList.add('is-modal-open');
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable().focus(), 100)' : '' }}
        } else {
            document.body.classList.remove('is-modal-open');
        }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    class="modal-root"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    <div
        x-show="show"
        class="modal-backdrop"
        x-on:click="show = false"
        x-transition:enter="tr-modal-enter"
        x-transition:enter-start="tr-opacity-0"
        x-transition:enter-end="tr-opacity-100"
        x-transition:leave="tr-modal-leave"
        x-transition:leave-start="tr-opacity-100"
        x-transition:leave-end="tr-opacity-0"
    >
        <div class="modal-backdrop-fill"></div>
    </div>

    <div
        x-show="show"
        class="modal-dialog {{ $maxWidth }}"
        x-transition:enter="tr-modal-enter"
        x-transition:enter-start="tr-modal-start"
        x-transition:enter-end="tr-modal-end"
        x-transition:leave="tr-modal-leave"
        x-transition:leave-start="tr-modal-end"
        x-transition:leave-end="tr-modal-start"
    >
        {{ $slot }}
    </div>
</div>
