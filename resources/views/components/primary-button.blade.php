<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#1c2b24] border border-transparent rounded-xl font-semibold text-xs text-[#f4f6f1] uppercase tracking-[.08em] hover:bg-[#121816] focus:outline-none focus:ring-2 focus:ring-[#b8f06a] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
