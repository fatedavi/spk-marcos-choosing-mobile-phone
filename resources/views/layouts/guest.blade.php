<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPK MARCOS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&family=instrument-serif:400,400i&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root { --ink:#121816; --moss:#1c2b24; --lime:#b8f06a; --paper:#f7f7f2; --line:rgba(18,24,22,.12); }
            body { font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif; background: var(--paper); }
            .font-display { font-family: 'Instrument Serif', Georgia, serif; }
            .auth-grid {
                background-color: var(--ink);
                background-image:
                    linear-gradient(rgba(184,240,106,.08) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(184,240,106,.08) 1px, transparent 1px),
                    radial-gradient(ellipse 60% 50% at 20% 20%, rgba(184,240,106,.18), transparent 60%),
                    radial-gradient(ellipse 40% 40% at 80% 80%, rgba(184,240,106,.10), transparent 60%);
                background-size: 32px 32px, 32px 32px, auto, auto;
            }
            @keyframes rise { from { opacity:0; transform: translateY(14px); } to { opacity:1; transform: translateY(0); } }
            @keyframes fade { from { opacity:0; } to { opacity:1; } }
            .anim-rise { animation: rise .7s cubic-bezier(.22,1,.36,1) both; }
            .anim-fade { animation: fade .8s ease both; }
            .d1{animation-delay:.05s}.d2{animation-delay:.15s}.d3{animation-delay:.25s}.d4{animation-delay:.35s}.d5{animation-delay:.45s}
            .input-auth {
                width:100%; margin-top:.375rem; padding:.8rem 1rem; border-radius:.75rem;
                border:1px solid #d6d9d4; background:#fff; color:var(--ink); font-size:.95rem;
                transition: border-color .18s, box-shadow .18s;
            }
            .input-auth:focus { outline:none; border-color:#7a9a4a; box-shadow:0 0 0 4px rgba(184,240,106,.25); }
            .btn-auth {
                display:inline-flex; width:100%; justify-content:center; align-items:center; gap:.5rem;
                padding:.9rem 1.25rem; border-radius:.75rem; background:var(--ink); color:#f4f6f1;
                font-weight:600; font-size:.95rem; letter-spacing:.01em; transition:transform .15s, background .18s, box-shadow .18s;
            }
            .btn-auth:hover { background:#24382e; transform:translateY(-1px); box-shadow:0 10px 24px rgba(18,24,22,.18); }
            .btn-auth:focus-visible { outline:2px solid var(--lime); outline-offset:3px; }
            .link-auth { color:#4f6a3a; text-decoration:underline; text-underline-offset:3px; }
            .link-auth:hover { color:var(--ink); }
        </style>
    </head>
    <body class="antialiased text-[#121816]">
        <div class="min-h-screen grid lg:grid-cols-2">
            <div class="auth-grid relative hidden lg:flex flex-col justify-between p-10 xl:p-14 overflow-hidden">
                <div class="anim-fade">
                    <a href="/" class="inline-flex items-center gap-3 text-white">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#b8f06a] text-[#121816] font-bold text-sm">M</span>
                        <span class="text-sm font-semibold tracking-[.18em] uppercase text-[#d7ddd5]">SPK MARCOS</span>
                    </a>
                </div>
                <div class="relative z-10 max-w-xl">
                    <p class="anim-rise d1 inline-flex items-center gap-2 text-[#b8f06a] text-xs font-semibold tracking-[.22em] uppercase mb-6">
                        <span class="h-px w-8 bg-[#b8f06a]"></span>Decision Support System
                    </p>
                    <h1 class="anim-rise d2 font-display text-5xl xl:text-6xl leading-[1.05] text-[#f3f5ef]">
                        Pilih HP gaming <span class="italic text-[#b8f06a]">paling tepat.</span>
                    </h1>
                    <p class="anim-rise d3 mt-6 text-base leading-relaxed text-[#b7c2b8] max-w-md">
                        Tentukan prioritas kriteria, bandingkan alternatif, dan dapatkan peringkat objektif dengan metode MARCOS.
                    </p>
                    <div class="anim-rise d4 mt-10 grid grid-cols-1 gap-4 max-w-sm">
                        <div class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-[#b8f06a] shrink-0"></span>
                            <p class="text-sm text-[#d5ddd6]"><span class="text-white font-medium">Prioritas 0–100%</span> — bobot sesuai keinginan Anda, dinormalisasi otomatis.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-[#b8f06a] shrink-0"></span>
                            <p class="text-sm text-[#d5ddd6]"><span class="text-white font-medium">Min. 3 alternatif</span> — pilih HP sebanyak yang Anda mau, tanpa batas.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-[#b8f06a] shrink-0"></span>
                            <p class="text-sm text-[#d5ddd6]"><span class="text-white font-medium">Peringkat MARCOS</span> — hasil transparan, lengkap dengan langkah hitung.</p>
                        </div>
                    </div>
                </div>
                <p class="anim-fade d5 text-xs text-[#8f9a91]">Sistem Pendukung Keputusan Pemilihan Smartphone Gaming</p>
            </div>

            <div class="flex flex-col min-h-screen bg-[#f7f7f2]">
                <div class="lg:hidden auth-grid px-6 py-6">
                    <a href="/" class="inline-flex items-center gap-3 text-white">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#b8f06a] text-[#121816] font-bold text-sm">M</span>
                        <span class="text-sm font-semibold tracking-[.18em] uppercase text-[#d7ddd5]">SPK MARCOS</span>
                    </a>
                    <p class="mt-4 font-display text-3xl text-[#f3f5ef] leading-tight">Pilih HP gaming <span class="italic text-[#b8f06a]">paling tepat.</span></p>
                </div>
                <div class="flex-1 flex items-center justify-center px-6 py-10 sm:px-10">
                    <div class="w-full max-w-md anim-rise d2">
                        {{ $slot }}
                    </div>
                </div>
                <p class="px-6 pb-6 text-center text-xs text-[#7a8480] lg:text-left lg:px-10">&copy; {{ date('Y') }} SPK MARCOS</p>
            </div>
        </div>
    </body>
</html>
