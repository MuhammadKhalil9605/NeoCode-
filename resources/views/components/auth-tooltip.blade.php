@props([
    'id',
    'label',
    'text',
])

<span class="auth-tooltip" data-tooltip data-open="false" data-align="center">
    <button
        type="button"
        class="auth-tooltip-trigger"
        data-tooltip-trigger
        aria-label="{{ $label }}"
        aria-describedby="{{ $id }}"
        aria-controls="{{ $id }}"
        aria-expanded="false"
    >
        Info
    </button>
    <span
        id="{{ $id }}"
        role="tooltip"
        class="auth-tooltip-panel"
        data-tooltip-panel
    >
        {{ $text }}
    </span>
</span>
