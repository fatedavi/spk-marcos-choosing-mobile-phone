@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-[#b8f06a] text-[#121816] shadow-sm'
            : 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium text-[#4c5652] hover:text-[#121816] hover:bg-[#eef3e8]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
