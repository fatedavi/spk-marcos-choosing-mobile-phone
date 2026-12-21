<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Dashboard Admin" description="Ringkasan data pendukung SPK Pemilihan Smartphone Gaming.">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('comparison.index') }}" class="px-4 py-2 rounded-xl border border-[rgba(184,240,106,.4)] text-sm font-semibold text-[#f3f5ef] hover:bg-[rgba(184,240,106,.12)]">Pilih & Hitung</a>
                <a href="{{ route('admin.calculations.index') }}" class="px-4 py-2 rounded-xl bg-[#b8f06a] text-[#121816] text-sm font-semibold hover:bg-[#d0f79a]">Lihat Riwayat</a>
            </div>
        </x-page-header>
    </x-slot>

    @php
        $subCriteriaCount = \App\Models\SubCriterion::count();
        $priceModeLabel = config('spk.modes.'.config('spk.price_mode')) ?? config('spk.price_mode');
    @endphp

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-7">
            @include('partials.alerts')

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @php
                    $stats = [
                        ['Kriteria', $counts['criteria'], 'C1', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['Subkriteria', $subCriteriaCount, 'C2', 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'],
                        ['Alternatif', $counts['alternatives'], 'A1', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ['Perhitungan', $counts['calculations'], 'f', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                    ];
                @endphp
                @foreach ($stats as [$label, $value, $badge, $iconPath])
                    <div class="surface-card rise-soft p-5 flex items-start justify-between gap-3" style="animation-delay: {{ $loop->index * 60 }}ms">
                        <div>
                            <p class="section-kicker">{{ $label }}</p>
                            <p class="mt-2 text-3xl font-display text-[#121816] leading-none">{{ $value }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-3">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#eef3e8] text-[#4f6a3a] text-xs font-bold">{{ $badge }}</span>
                            <svg class="w-5 h-5 text-[#87928d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $iconPath }}"/></svg>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <div class="surface-card p-6 lg:col-span-2">
                    <div class="flex items-end justify-between gap-4 mb-5">
                        <div>
                            <p class="section-kicker">Kontrol</p>
                            <h3 class="font-display text-2xl text-[#121816]">Aksi cepat</h3>
                        </div>
                        <p class="text-xs text-[#66716c] hidden sm:block">Semua data siap untuk perhitungan.</p>
                    </div>
                    @php
                        $actions = [
                            ['Kriteria', route('admin.criteria.index'), 'Atur bobot & jenis kriteria'],
                            ['Subkriteria', route('admin.sub-criteria.index', \App\Models\Criterion::orderBy('sort_order')->first()?->id ?? 1), 'Rentang nilai ke skor 1–5'],
                            ['Alternatif', route('admin.alternatives.index'), 'Kelola smartphone & nilai mentah'],
                            ['Riwayat', route('admin.calculations.index'), 'Arsip hasil perhitungan'],
                            ['Pilih & Hitung', route('comparison.index'), 'Jalankan MARCOS untuk user'],
                        ];
                    @endphp
                    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-3">
                        @foreach ($actions as [$label, $url, $note])
                            <a href="{{ $url }}" class="group p-4 rounded-xl border border-[var(--line)] bg-[#fbfcf9] hover:bg-[#eef3e8] hover:-translate-y-0.5 transition">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-[#121816]">{{ $label }}</span>
                                    <svg class="w-4 h-4 text-[#87928d] group-hover:text-[#4f6a3a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                </div>
                                <p class="mt-2 text-xs text-[#66716c]">{{ $note }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="surface-card p-6">
                    <p class="section-kicker">Status</p>
                    <h3 class="font-display text-2xl text-[#121816] mb-5">Kondisi sistem</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center p-3 rounded-xl bg-[#f6f8f3] border border-[var(--line)]">
                            <span class="text-[#66716c]">Mode Harga</span>
                            <span class="px-3 py-1 rounded-lg bg-[#eef3e8] text-[#4f6a3a] text-xs font-semibold">{{ $priceModeLabel }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 rounded-xl bg-[#f6f8f3] border border-[var(--line)]">
                            <span class="text-[#66716c]">Data Kriteria</span>
                            <span class="font-semibold text-[#121816]">{{ $counts['criteria'] }} · {{ $subCriteriaCount }} sub</span>
                        </div>
                        <div class="flex justify-between items-center p-3 rounded-xl bg-[#f6f8f3] border border-[var(--line)]">
                            <span class="text-[#66716c]">Smartphone</span>
                            <span class="font-semibold text-[#121816]">{{ $counts['alternatives'] }} unit</span>
                        </div>
                        <div class="flex justify-between items-center p-3 rounded-xl bg-[#f6f8f3] border border-[var(--line)]">
                            <span class="text-[#66716c]">Perhitungan</span>
                            <span class="font-semibold text-[#121816]">{{ $counts['calculations'] }} kali</span>
                        </div>
                    </div>

                    @if (config('spk.price_mode') === 'proposal_compat')
                        <div class="mt-5 p-3 rounded-xl bg-[#fff4e2] border border-[#f0d5a8] text-xs text-[#7a5a25]">
                            <strong>Perhatian:</strong> Harga tidak membedakan alternatif pada mode proposal_compat.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
