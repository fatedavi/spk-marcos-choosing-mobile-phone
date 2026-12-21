<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Pilih HP untuk Perhitungan MARCOS" description="Pilih minimal 3 HP (tanpa batas). Sistem akan langsung menghitung peringkat MARCOS." />
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.alerts')

            <form method="POST" action="{{ route('user.weighting.calculate') }}" class="bg-white shadow rounded-lg">
                @csrf
                <div class="px-4 py-3 bg-gray-50 border-b">
                    <h3 class="font-semibold text-gray-800">Pilih HP (minimal 3)</h3>
                    <p class="text-xs text-gray-500 mt-1">Centang HP yang ingin dihitung. Tidak ada batas maksimal.</p>
                </div>
                
                <div class="px-4 py-3 border-b flex flex-col sm:flex-row sm:items-center gap-3">
                    <label for="brand-filter" class="text-sm font-medium text-gray-700 whitespace-nowrap">Filter Brand:</label>
                    <select name="brand" id="brand-filter"
                        class="w-full sm:w-64 block rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        onchange="window.location='{{ route('comparison.index') }}?brand='+encodeURIComponent(this.value)">
                        <option value="">Semua Brand</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand }}" {{ $selectedBrand === $brand ? 'selected' : '' }}>
                                {{ $brand }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="p-4 grid md:grid-cols-3 gap-2" id="alternatives-list">
                    @foreach ($filteredAlternatives as $alternative)
                        <label class="flex items-center gap-2 p-2 border rounded-md hover:bg-gray-50 cursor-pointer text-sm"
                            data-brand="{{ $alternative->brand ?? '' }}">
                            <input type="checkbox" name="alternatives[]" value="{{ $alternative->code }}"
                                {{ in_array($alternative->code, old('alternatives', $selectedCodes), true) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm">
                            <span><strong>{{ $alternative->code }}</strong> — {{ $alternative->name }}
                                @if ($alternative->brand || $alternative->kelas)
                                    <span class="text-xs text-gray-500">({{ trim(($alternative->brand ?? '').' '.($alternative->kelas ?? '')) }})</span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
                
                @if ($filteredAlternatives->isEmpty())
                    <div class="px-4 py-4 text-center text-gray-500">
                        Tidak ada HP untuk brand "{{ $selectedBrand }}".
                    </div>
                @endif

                @error('alternatives')
                    <p class="px-4 pb-3 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('alternatives.*')
                    <p class="px-4 pb-3 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div class="px-4 py-4 border-t flex items-center justify-between gap-3">
                    <p class="text-xs text-gray-500">Bobot prioritas akan memakai acuan bawaan kriteria. Anda bisa ubah prioritas di halaman berikutnya.</p>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Hitung MARCOS</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
