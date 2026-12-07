<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPK MARCOS') }} - Sistem Pendukung Keputusan Pemilihan Smartphone Gaming</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-50">
            <!-- Navigation -->
            <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <a href="{{ url('/') }}" class="font-bold text-indigo-700 text-xl">
                                SPK MARCOS
                            </a>
                        </div>
                        <div class="hidden md:flex items-center space-x-8">
                            <a href="#features" class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium">Fitur</a>
                            <a href="#method" class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium">Metode</a>
                            <a href="#criteria" class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium">Kriteria</a>
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 transition text-sm font-medium">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Daftar</a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <section class="relative bg-gradient-to-br from-indigo-600 via-indigo-700 to-indigo-900 text-white py-20 md:py-32 overflow-hidden">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/50 to-transparent"></div>
                
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="max-w-3xl">
                        <span class="inline-block px-4 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-sm font-medium mb-6 border border-white/20">
                            🎮 Sistem Pendukung Keputusan Smartphone Gaming
                        </span>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                            Pilih HP Gaming Terbaik<br>dengan <span class="text-amber-300">Metode MARCOS</span>
                        </h1>
                        <p class="text-lg md:text-xl text-indigo-100 mb-8 max-w-2xl">
                            Masukkan kriteria yang diinginkan — harga, performa AnTuTu, RAM, refresh rate, baterai, 
                            charging, storage, dan kamera — lalu dapatkan rekomendasi smartphone gaming 
                            terbaik berdasarkan perhitungan matematis objektif.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-indigo-700 rounded-xl text-lg font-semibold hover:bg-indigo-50 transition shadow-lg">
                                    Mulai Sekarang
                                </a>
                                <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-700 text-white rounded-xl text-lg font-semibold hover:bg-indigo-600 transition border border-indigo-500">
                                    Buat Akun
                                </a>
                            @else
                                <a href="#" class="px-8 py-4 bg-white text-indigo-700 rounded-xl text-lg font-semibold hover:bg-indigo-50 transition shadow-lg">
                                    Mulai Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Decorative phones -->
                <div class="absolute bottom-0 right-0 hidden lg:block w-1/2 h-full opacity-10">
                    <svg viewBox="0 0 400 600" class="w-full h-full" fill="currentColor">
                        <rect x="50" y="50" width="300" height="500" rx="40" fill="currentColor"/>
                        <rect x="80" y="80" width="240" height="420" rx="10" fill="#1a1a2e"/>
                        <circle cx="200" cy="520" r="12" fill="#333"/>
                    </svg>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="py-20 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Kenapa SPK MARCOS?</h2>
                        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Fitur lengkap untuk membantu Anda memilih smartphone gaming yang tepat</p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition border border-gray-100">
                            <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Metode MARCOS</h3>
                            <p class="text-gray-600">Measurement of Alternatives and Ranking according to Compromise Solution — metode pengambilan keputusan multi-kriteria yang akurat dan objektif.</p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition border border-gray-100">
                            <div class="w-16 h-16 bg-emerald-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">8 Kriteria Lengkap</h3>
                            <p class="text-gray-600">Harga, Skor AnTuTu, RAM, Refresh Rate, Kapasitas Baterai, Fast Charging, ROM, dan Kualitas Kamera — semua yang dibutuhkan gamer.</p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition border border-gray-100">
                            <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Bobot dari Kuesioner Ahli</h3>
                            <p class="text-gray-600">Bobot kriteria dihitung dari data kuesioner nyata (SS, S, C, TS, STS) untuk memastikan prioritas sesuai kebutuhan pengguna.</p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition border border-gray-100">
                            <div class="w-16 h-16 bg-sky-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Filter Fleksibel</h3>
                            <p class="text-gray-600">Atur rentang minimum/maksimum per kriteria. Gunakan dropdown nilai dari database untuk RAM, Refresh Rate, Baterai, Charging, ROM, dan Kamera.</p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition border border-gray-100">
                            <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Perbandingan Langsung</h3>
                            <p class="text-gray-600">Bandingkan 2-4 smartphone berdampingan dengan detail nilai mentah, skor 1-5, dan indikator keunggulan per kriteria. Filter by brand tersedia.</p>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-lg transition border border-gray-100">
                            <div class="w-16 h-16 bg-rose-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Ekspor Hasil</h3>
                            <p class="text-gray-600">Unduh hasil perhitungan MARCOS dalam format Excel lengkap dengan rumus, matriks keputusan, dan ranking akhir.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Method Section -->
            <section id="method" class="py-20 bg-gray-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Cara Kerja Metode MARCOS</h2>
                        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Proses sistematis dari input kriteria hingga ranking akhir</p>
                    </div>

                    <div class="grid md:grid-cols-4 gap-6">
                        @php
                            $steps = [
                                ['01', 'Input Data', 'Masukkan nilai 8 kriteria untuk setiap smartphone', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'indigo'],
                                ['02', 'Normalisasi', 'Matriks keputusan dinormalisasi (cost/benefit)', 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4', 'emerald'],
                                ['03', 'Bobot Kriteria', 'Bobot dari kuesioner ahli (data.xlsx)', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'amber'],
                                ['04', 'Peringkat MARCOS', 'Hitung utility degree & ranking akhir', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'purple'],
                            ];
                        @endphp
                        @foreach ($steps as [$num, $title, $desc, $icon, $color])
                            <div class="bg-white rounded-2xl p-6 border border-gray-100 relative">
                                <div class="absolute -top-3 left-6 w-12 h-12 bg-{{ $color }}-100 rounded-full flex items-center justify-center">
                                    <span class="text-2xl font-bold text-{{ $color }}-600">{{ $num }}</span>
                                </div>
                                <div class="pt-4">
                                    <div class="w-12 h-12 bg-{{ $color }}-100 rounded-xl flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6 text-{{ $color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $title }}</h3>
                                    <p class="text-gray-600 text-sm">{{ $desc }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Criteria Section -->
            <section id="criteria" class="py-20 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">8 Kriteria Penilaian</h2>
                        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Setiap kriteria memiliki bobot dan skala penilaian sendiri</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px]">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Kode</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Kriteria</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Satuan</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Jenis</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Arah</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Filter Input</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $criteriaData = [
                                        ['C1', 'Harga', 'Rp', 'Cost', 'Turun (makin kecil makin baik)', 'Manual (min/max Rupiah)'],
                                        ['C2', 'Skor AnTuTu', 'skor', 'Benefit', 'Naik (makin besar makin baik)', 'Manual (min/max skor)'],
                                        ['C3', 'RAM', 'GB', 'Benefit', 'Naik', 'Dropdown dari DB'],
                                        ['C4', 'Refresh Rate', 'Hz', 'Benefit', 'Naik', 'Dropdown dari DB'],
                                        ['C5', 'Kapasitas Baterai', 'mAh', 'Benefit', 'Naik', 'Dropdown dari DB'],
                                        ['C6', 'Fast Charging', 'W', 'Benefit', 'Naik', 'Dropdown dari DB'],
                                        ['C7', 'ROM', 'GB', 'Benefit', 'Naik', 'Dropdown dari DB'],
                                        ['C8', 'Kualitas Kamera', 'MP', 'Benefit', 'Naik', 'Dropdown dari DB'],
                                    ];
                                @endphp
                                @foreach ($criteriaData as [$code, $name, $unit, $type, $direction, $filter])
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 font-mono font-medium text-indigo-600">{{ $code }}</td>
                                        <td class="px-4 py-3 font-medium text-gray-900">{{ $name }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $unit }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $type === 'cost' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $type }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $direction }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $filter === 'Manual (min/max Rupiah)' || $filter === 'Manual (min/max skor)' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">
                                                {{ $filter }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-20 bg-indigo-600">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Mencari HP Gaming Terbaik?</h2>
                    <p class="text-lg text-indigo-100 mb-8 max-w-2xl mx-auto">
                        Gabung ribuan pengguna yang sudah menemukan smartphone gaming impian mereka dengan SPK MARCOS.
                    </p>
                    @if (Route::has('login'))
                        <div class="flex flex-wrap gap-4 justify-center">
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-indigo-700 rounded-xl text-lg font-semibold hover:bg-indigo-50 transition shadow-lg">
                                Masuk ke Dashboard
                            </a>
                            <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-700 text-white rounded-xl text-lg font-semibold hover:bg-indigo-600 transition border border-indigo-500">
                                Daftar Gratis
                            </a>
                        </div>
                    @else
                        <a href="#" class="px-8 py-4 bg-white text-indigo-700 rounded-xl text-lg font-semibold hover:bg-indigo-50 transition shadow-lg inline-block">
                            Mulai Sekarang
                        </a>
                    @endif
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-gray-900 text-gray-400 py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-4 gap-8 mb-8">
                        <div>
                            <h3 class="font-bold text-white text-lg mb-4">SPK MARCOS</h3>
                            <p class="text-sm text-gray-500">Sistem Pendukung Keputusan Pemilihan Smartphone Gaming dengan metode MARCOS.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-white mb-3">Navigasi</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="#features" class="hover:text-white transition">Fitur</a></li>
                                <li><a href="#method" class="hover:text-white transition">Metode</a></li>
                                <li><a href="#criteria" class="hover:text-white transition">Kriteria</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-white mb-3">Kriteria</h4>
                            <ul class="space-y-2 text-sm">
                                <li>Harga & AnTuTu</li>
                                <li>RAM & Refresh Rate</li>
                                <li>Baterai & Charging</li>
                                <li>ROM & Kamera</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-white mb-3">Teknologi</h4>
                            <ul class="space-y-2 text-sm">
                                <li>Laravel 11</li>
                                <li>Tailwind CSS</li>
                                <li>Maatwebsite Excel</li>
                                <li>Metode MARCOS</li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-gray-800 pt-8 text-center text-sm">
                        <p>SPK MARCOS &copy; {{ date('Y') }}. Dibangun dengan Laravel.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
