@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2.5 rounded-lg text-start text-sm font-semibold bg-[#b8f06a] text-[#121816]'
            : 'block w-full ps-3 pe-4 py-2.5 rounded-lg text-start text-sm font-medium text-[#4c5652] hover:text-[#121816] hover:bg-[#eef3e8]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
