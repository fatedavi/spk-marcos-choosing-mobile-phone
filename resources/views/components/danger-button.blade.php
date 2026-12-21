<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#8a352d] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-[.08em] hover:bg-[#6f2922] focus:outline-none focus:ring-2 focus:ring-[#e8a49b] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
