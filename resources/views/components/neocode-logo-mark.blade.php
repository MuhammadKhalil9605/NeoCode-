@props([
    'class' => 'size-9 shrink-0',
])

<svg
    {{ $attributes->merge(['class' => $class]) }}
    viewBox="0 0 40 40"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
>
    <defs>
        <linearGradient id="neocode-mark-bg" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#584EE8" />
            <stop offset="100%" stop-color="#3E35B2" />
        </linearGradient>
    </defs>
    <rect width="40" height="40" rx="10" fill="url(#neocode-mark-bg)" />
    <path
        d="M12 29.5V10.5H16L24 23.25V10.5H28V29.5H24L16 16.75V29.5H12Z"
        fill="#FFFFFF"
    />
</svg>
