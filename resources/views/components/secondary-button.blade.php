<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-white border border-[var(--line)] rounded-xl font-semibold text-xs text-[#2a332f] uppercase tracking-[.08em] hover:bg-[#eef3e8] focus:outline-none focus:ring-2 focus:ring-[#b8f06a] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
