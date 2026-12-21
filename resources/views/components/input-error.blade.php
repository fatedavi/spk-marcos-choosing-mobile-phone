@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-[#a23c33] space-y-1 mt-2']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-1"><span class="mt-1 text-xs">●</span><span>{{ $message }}</span></li>
        @endforeach
    </ul>
@endif
