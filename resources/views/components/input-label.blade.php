@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-xs uppercase tracking-[.08em] text-[#4c5652]']) }}>
    {{ $value ?? $slot }}
</label>
