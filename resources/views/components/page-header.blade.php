@props(['title', 'description' => null])

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rise-soft">
    <div>
        <p class="section-kicker text-[#b8f06a] mb-2">SPK MARCOS</p>
        <h2 class="font-display text-3xl sm:text-4xl leading-tight text-[#f3f5ef]">{{ $title }}</h2>
        @if ($description)
            <p class="page-description text-sm mt-2 max-w-2xl">{{ $description }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
