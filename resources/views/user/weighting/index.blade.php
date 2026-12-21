<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Hitung Rekomendasi MARCOS" description="Pilih minimal 3 HP, atur prioritas kriteria (0-100%), lalu sistem langsung menghitung peringkat MARCOS." />
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.alerts')

            @if ($priceMode === 'proposal_compat')
                <div class="rounded-md bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-800">
                    Kriteria Harga tidak membedakan alternatif pada mode ini.
                </div>
            @endif

            <form method="POST" action="{{ route('user.weighting.calculate') }}" class="space-y-6" id="marcos-form">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-3 bg-gray-50 border-b flex items-center justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-gray-800">Pilih HP (minimal 3, tanpa batas)</h3>
                            <p class="text-xs text-gray-500 mt-1">Centang semua HP yang ingin dihitung. Tidak ada batas maksimal.</p>
                        </div>
                        <div class="text-xs text-gray-500"><span id="selected-count">0</span> dipilih</div>
                    </div>
                    <div class="p-4 grid md:grid-cols-3 gap-2 max-h-72 overflow-y-auto">
                        @foreach ($alternatives as $alternative)
                            <label class="flex items-center gap-2 p-2 border rounded-md hover:bg-gray-50 cursor-pointer text-sm">
                                <input type="checkbox" name="alternatives[]" value="{{ $alternative->code }}"
                                    {{ in_array($alternative->code, old('alternatives', []), true) ? 'checked' : '' }}
                                    class="alt-check rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span><strong>{{ $alternative->code }}</strong> — {{ $alternative->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-3 bg-gray-50 border-b">
                        <h3 class="font-semibold text-gray-800">Prioritas Kriteria (0-100%)</h3>
                        <p class="text-xs text-gray-500 mt-1">Isi sesuai keinginan Anda. Nilai akan dinormalisasi otomatis sebelum perhitungan MARCOS. Total saat ini: <span id="weight-total" class="font-semibold text-indigo-700">0.00</span>%</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($criteria as $criterion)
                            @php $defaultPercent = number_format((float) $criterion->default_weight * 100, 2, '.', ''); @endphp
                            <div class="px-4 py-4 grid grid-cols-1 md:grid-cols-5 gap-3 items-center">
                                <div class="md:col-span-2">
                                    <div class="font-medium text-gray-800">{{ $criterion->code }} — {{ $criterion->name }}</div>
                                    <div class="text-xs text-gray-500">Satuan {{ $criterion->unit ?: '-' }} · acuan {{ number_format((float) $criterion->default_weight * 100, 2) }}%</div>
                                </div>
                                <div class="md:col-span-2">
                                    <input type="range" min="0" max="100" step="0.01" value="{{ old('weights.'.$criterion->code, $defaultPercent) }}"
                                        class="w-full weight-range" data-target="weight-{{ $criterion->code }}">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Prioritas (%)</label>
                                    <input type="number" min="0" max="100" step="0.01" id="weight-{{ $criterion->code }}"
                                        class="weight-input block w-full rounded-md border-gray-300 shadow-sm text-sm"
                                        name="weights[{{ $criterion->code }}]"
                                        value="{{ old('weights.'.$criterion->code, $defaultPercent) }}" required>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-3 bg-gray-50 border-b">
                        <h3 class="font-semibold text-gray-800">Filter Rentang Nilai (Opsional)</h3>
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin memfilter. Hanya HP yang lolos filter yang dihitung.</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($criteria as $criterion)
                            <div class="px-4 py-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-center">
                                <div class="md:col-span-2">
                                    <div class="font-medium text-gray-800">{{ $criterion->code }} — {{ $criterion->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $criterion->unit ?: '-' }}</div>
                                </div>
                                @php $isManualInput = in_array($criterion->code, ['C1', 'C2']); $options = $filterOptions[$criterion->code] ?? []; @endphp
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Minimum</label>
                                    @if ($isManualInput)
                                        <input type="number" min="0" step="any" class="block w-full rounded-md border-gray-300 shadow-sm text-sm"
                                            name="filters[{{ $criterion->code }}][min]" value="{{ old('filters.'.$criterion->code.'.min') }}">
                                    @else
                                        <select name="filters[{{ $criterion->code }}][min]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                            <option value="">Tidak difilter</option>
                                            @foreach ($options as $option)
                                                <option value="{{ $option }}" {{ (string) old('filters.'.$criterion->code.'.min') === (string) $option ? 'selected' : '' }}>{{ number_format($option, 0, ',', '.') }} {{ $criterion->unit ?: '' }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Maksimum</label>
                                    @if ($isManualInput)
                                        <input type="number" min="0" step="any" class="block w-full rounded-md border-gray-300 shadow-sm text-sm"
                                            name="filters[{{ $criterion->code }}][max]" value="{{ old('filters.'.$criterion->code.'.max') }}">
                                    @else
                                        <select name="filters[{{ $criterion->code }}][max]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                            <option value="">Tidak difilter</option>
                                            @foreach ($options as $option)
                                                <option value="{{ $option }}" {{ (string) old('filters.'.$criterion->code.'.max') === (string) $option ? 'selected' : '' }}>{{ number_format($option, 0, ',', '.') }} {{ $criterion->unit ?: '' }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <button type="submit" class="px-5 py-3 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 w-full sm:w-auto">
                        Hitung Peringkat MARCOS
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const checks = document.querySelectorAll('.alt-check');
            const countEl = document.getElementById('selected-count');
            const totalEl = document.getElementById('weight-total');
            const inputs = document.querySelectorAll('.weight-input');
            const ranges = document.querySelectorAll('.weight-range');
            function updateCount() { countEl.textContent = Array.from(checks).filter(c => c.checked).length; }
            function updateTotal() {
                let sum = 0; inputs.forEach(i => sum += parseFloat(i.value || 0));
                totalEl.textContent = sum.toFixed(2);
                totalEl.className = 'font-semibold ' + (sum > 0 ? 'text-indigo-700' : 'text-red-600');
            }
            checks.forEach(c => c.addEventListener('change', updateCount));
            inputs.forEach(i => i.addEventListener('input', () => {
                const r = document.querySelector('.weight-range[data-target="' + i.id + '"]'); if (r) r.value = i.value; updateTotal();
            }));
            ranges.forEach(r => r.addEventListener('input', () => {
                const i = document.getElementById(r.dataset.target); if (i) i.value = r.value; updateTotal();
            }));
            updateCount(); updateTotal();
        })();
    </script>
</x-app-layout>
