<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Beranda" description="Sistem Pendukung Keputusan Pemilihan Smartphone Gaming dengan metode MARCOS." />
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @include('partials.alerts')

            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl p-8 text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
                <div class="relative z-10">
                    <h2 class="text-2xl sm:text-3xl font-bold mb-3">Selamat datang, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-indigo-100 text-lg mb-6 max-w-2xl">
                        Temukan smartphone gaming terbaik untuk kebutuhanmu. Masukkan kriteria yang diinginkan, 
                        lalu lihat rekomendasi HP beserta peringkatnya menggunakan metode MARCOS.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('user.weighting.index') }}" class="px-6 py-3 bg-white text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-50 transition shadow-lg">
                            🔍 Cari HP Sesuai Kriteria
                        </a>
                        <a href="{{ route('user.alternatives.index') }}" class="px-6 py-3 bg-indigo-700 text-white rounded-lg text-sm font-semibold hover:bg-indigo-600 transition border border-indigo-500">
                            📱 Lihat Daftar HP
                        </a>
                    </div>
                </div>
                <!-- Decorative phone icon -->
                <div class="absolute bottom-4 right-4 text-white/10 text-8xl">
                    📱
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Smartphone Tersedia</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $counts['alternatives'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kriteria Penilaian</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $counts['criteria'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Perhitungan Selesai</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $counts['calculations'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Data Kuesioner</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $counts['questionnaire'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info & Method Section -->
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Tentang Metode MARCOS
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        MARCOS (Measurement of Alternatives and Ranking according to Compromise Solution) 
                        adalah metode pengambilan keputusan yang mengevaluasi alternatif berdasarkan jaraknya 
                        terhadap solusi ideal dan anti-ideal.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> Menghitung skor preferensi setiap alternatif</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> Mempertimbangkan bobot kriteria dari kuesioner ahli</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span> Menghasilkan peringkat objektif dan terukur</li>
                    </ul>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Kriteria yang Digunakan
                    </h3>
                    <div class="space-y-2 text-sm">
                        @foreach (['C1' => 'Harga (Rp)', 'C2' => 'Skor AnTuTu', 'C3' => 'RAM (GB)', 'C4' => 'Refresh Rate (Hz)', 'C5' => 'Baterai (mAh)', 'C6' => 'Fast Charging (W)', 'C7' => 'ROM (GB)', 'C8' => 'Kamera (MP)'] as $code => $name)
                            <div class="flex items-center gap-3 p-2 bg-gray-50 rounded-lg">
                                <span class="w-8 text-center font-medium text-indigo-600 bg-indigo-50 px-2 py-1 rounded">{{ $code }}</span>
                                <span class="text-gray-700">{{ $name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if (config('spk.price_mode') === 'proposal_compat')
                <div class="rounded-md bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-800">
                    Kriteria Harga tidak membedakan alternatif pada mode ini.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
