<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Pilih HP untuk Perhitungan MARCOS" description="Langkah 2 dari 2: pilih minimal 3 HP (tanpa batas) untuk dihitung dengan prioritas yang sudah Anda atur." />
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.alerts')

            <div class="bg-white shadow rounded-lg px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Prioritas Anda</span>
                    <div class="text-sm text-gray-700 mt-0.5">
                        Total <strong>{{ number_format(array_sum($priorityInputs), 2) }}%</strong>
                        @if (array_sum($priorityInputs) < 100)
                            <span class="text-xs text-yellow-700">(belum 100%, akan dinormalisasi)</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('user.weighting.index') }}" class="text-sm text-indigo-700 hover:underline">Ubah Prioritas</a>
            </div>

            <form method="POST" action="{{ route('user.weighting.calculate') }}" class="bg-white shadow rounded-lg" id="comparison-form">
                @csrf
                <div class="px-4 py-3 bg-gray-50 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-gray-800">Pilih HP (minimal 3)</h3>
                        <p class="text-xs text-gray-500 mt-1">Centang HP yang ingin dihitung. Tidak ada batas maksimal.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer select-none">
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-indigo-600 shadow-sm">
                        <span id="select-all-label">Pilih Semua</span>
                        <span class="text-xs text-gray-500">(<span id="selected-count">0</span> dipilih)</span>
                    </label>
                </div>

                <div class="px-4 py-3 border-b flex flex-col sm:flex-row sm:items-center gap-3">
                    <label for="brand-filter" class="text-sm font-medium text-gray-700 whitespace-nowrap">Filter Brand:</label>
                    <select name="brand" id="brand-filter"
                        class="w-full sm:w-64 block rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                                class="alt-check rounded border-gray-300 text-indigo-600 shadow-sm">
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
                    <p class="text-xs text-gray-500">Perhitungan memakai prioritas yang sudah Anda atur.</p>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed" id="calculate-btn">
                        Hitung MARCOS
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const checks = Array.from(document.querySelectorAll('.alt-check'));
            const selectAll = document.getElementById('select-all');
            const selectAllLabel = document.getElementById('select-all-label');
            const countEl = document.getElementById('selected-count');
            const calculateBtn = document.getElementById('calculate-btn');
            const brandFilter = document.getElementById('brand-filter');

            function sync() {
                const checked = checks.filter(c => c.checked).length;
                const allChecked = checks.length > 0 && checked === checks.length;
                countEl.textContent = checked;
                selectAll.checked = allChecked;
                selectAll.indeterminate = checked > 0 && !allChecked;
                selectAllLabel.textContent = allChecked ? 'Batalkan Semua' : 'Pilih Semua';
                calculateBtn.disabled = checked < 3;
            }

            selectAll.addEventListener('change', () => {
                checks.forEach(c => { c.checked = selectAll.checked; });
                sync();
            });

            checks.forEach(c => c.addEventListener('change', sync));

            brandFilter.addEventListener('change', () => {
                const params = new URLSearchParams();
                if (brandFilter.value) params.set('brand', brandFilter.value);
                checks.filter(c => c.checked).forEach(c => params.append('alternatives[]', c.value));
                window.location = '{{ route('comparison.index') }}' + (params.toString() ? '?' + params.toString() : '');
            });

            sync();
        })();
    </script>
</x-app-layout>
