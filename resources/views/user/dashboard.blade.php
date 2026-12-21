<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Beranda" description="Sistem Pendukung Keputusan Pemilihan Smartphone Gaming dengan metode MARCOS." />
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-7">
            @include('partials.alerts')

            <section class="relative overflow-hidden rounded-2xl bg-[#1c2b24] text-[#f3f5ef] p-8 sm:p-10 rise-soft" style="background-image: linear-gradient(rgba(184,240,106,.07) 1px, transparent 1px), linear-gradient(90deg, rgba(184,240,106,.07) 1px, transparent 1px), radial-gradient(ellipse 50% 60% at 85% 20%, rgba(184,240,106,.18), transparent 60%); background-size: 30px 30px, 30px 30px, auto;">
                <div class="relative z-10 max-w-2xl">
                    <p class="text-xs font-semibold tracking-[.2em] uppercase text-[#b8f06a]">Selamat datang</p>
                    <h2 class="font-display text-3xl sm:text-5xl leading-tight mt-3">{{ Auth::user()->name }}</h2>
                    <p class="mt-4 text-[#b8c2b9] text-sm sm:text-base leading-relaxed">
                        Pilih minimal 3 HP, atur prioritas kriteria 0–100% sesuai keinginan, lalu dapatkan peringkat MARCOS lengkap dengan langkah perhitungannya.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('user.weighting.index') }}" class="px-5 py-3 rounded-xl bg-[#b8f06a] text-[#121816] text-sm font-semibold hover:bg-[#d0f79a]">Hitung MARCOS</a>
                        <a href="{{ route('user.alternatives.index') }}" class="px-5 py-3 rounded-xl border border-[rgba(184,240,106,.4)] text-sm font-semibold hover:bg-[rgba(184,240,106,.12)]">Lihat Daftar HP</a>
                    </div>
                </div>
                <div class="absolute -right-8 -bottom-16 text-[11rem] leading-none text-[#b8f06a]/10 select-none">📱</div>
            </section>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @php
                    $cards = [
                        ['Smartphone', $counts['alternatives'], 'A', 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'],
                        ['Kriteria', $counts['criteria'], 'C', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                        ['Perhitungan', $counts['calculations'], 'f', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['Mode Prioritas', '0–100%', '%', 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ];
                @endphp
                @foreach ($cards as [$label, $value, $badge, $iconPath])
                    <div class="surface-card p-5 rise-soft" style="animation-delay: {{ $loop->index * 60 }}ms">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="section-kicker">{{ $label }}</p>
                                <p class="mt-2 text-2xl font-display text-[#121816]">{{ $value }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-3">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#eef3e8] text-[#4f6a3a] text-xs font-bold">{{ $badge }}</span>
                                <svg class="w-5 h-5 text-[#87928d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $iconPath }}"/></svg>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="surface-card p-6">
                    <p class="section-kicker">Metode</p>
                    <h3 class="font-display text-2xl text-[#121816] mt-1">Tentang MARCOS</h3>
                    <p class="text-sm text-[#5f6a66] mt-3 leading-relaxed">
                        MARCOS mengevaluasi alternatif berdasarkan jaraknya terhadap solusi ideal dan anti-ideal, lalu menghasilkan peringkat yang transparan.
                    </p>
                    <ul class="mt-5 space-y-3 text-sm text-[#4c5652]">
                        <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-[#b8f06a] shrink-0"></span>Prioritas user dinormalisasi otomatis.</li>
                        <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-[#b8f06a] shrink-0"></span>Minimal 3 alternatif dapat dibandingkan.</li>
                        <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-[#b8f06a] shrink-0"></span>Setiap langkah perhitungan dapat dilihat.</li>
                    </ul>
                </div>

                <div class="surface-card p-6">
                    <p class="section-kicker">Referensi</p>
                    <h3 class="font-display text-2xl text-[#121816] mt-1">8 kriteria penilaian</h3>
                    <div class="mt-5 grid sm:grid-cols-2 gap-2 text-sm">
                        @foreach (['C1' => 'Harga', 'C2' => 'Skor AnTuTu', 'C3' => 'RAM', 'C4' => 'Refresh Rate', 'C5' => 'Baterai', 'C6' => 'Fast Charging', 'C7' => 'ROM', 'C8' => 'Kamera'] as $code => $name)
                            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-[#f6f8f3] border border-[var(--line)]">
                                <span class="w-8 text-center font-semibold text-[#4f6a3a] bg-[#eef3e8] px-2 py-1 rounded-lg text-xs">{{ $code }}</span>
                                <span class="text-[#2a332f]">{{ $name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if (config('spk.price_mode') === 'proposal_compat')
                <div class="rounded-xl bg-[#fff4e2] border border-[#f0d5a8] px-4 py-3 text-sm text-[#7a5a25]">
                    Kriteria Harga tidak membedakan alternatif pada mode ini.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
