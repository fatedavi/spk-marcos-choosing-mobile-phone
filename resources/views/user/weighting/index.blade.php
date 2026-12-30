<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Atur Prioritas Kriteria" description="Langkah 1 dari 2: atur prioritas kriteria 0-100% (total maksimal 100%), lalu lanjut memilih HP." />
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('partials.alerts')

            @if ($priceMode === 'proposal_compat')
                <div class="rounded-md bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-800">
                    Kriteria Harga tidak membedakan alternatif pada mode ini.
                </div>
            @endif

            <form method="POST" action="{{ route('user.weighting.priorities') }}" class="space-y-6" id="marcos-form">
                @csrf

                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-3 bg-gray-50 border-b">
                        <h3 class="font-semibold text-gray-800">Prioritas Kriteria (0-100%)</h3>
                        <p class="text-xs text-gray-500 mt-1">Isi sesuai keinginan Anda. Total tidak boleh lebih dari 100% dan akan dinormalisasi saat perhitungan. Total saat ini: <span id="weight-total" class="font-semibold text-indigo-700">0.00</span>%</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($criteria as $criterion)
                            @php
                                $defaultPercent = number_format((float) $criterion->default_weight * 100, 2, '.', '');
                                $value = old('weights.'.$criterion->code, $selectedWeights[$criterion->code] ?? $defaultPercent);
                            @endphp
                            <div class="px-4 py-4 grid grid-cols-1 md:grid-cols-5 gap-3 items-center">
                                <div class="md:col-span-2">
                                    <div class="font-medium text-gray-800">{{ $criterion->code }} — {{ $criterion->name }}</div>
                                    <div class="text-xs text-gray-500">Satuan {{ $criterion->unit ?: '-' }} · acuan {{ number_format((float) $criterion->default_weight * 100, 2) }}%</div>
                                </div>
                                <div class="md:col-span-2">
                                    <input type="range" min="0" max="100" step="0.01" value="{{ $value }}"
                                        class="w-full weight-range" data-target="weight-{{ $criterion->code }}">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Prioritas (%)</label>
                                    <input type="number" min="0" max="100" step="0.01" id="weight-{{ $criterion->code }}"
                                        class="weight-input block w-full rounded-md border-gray-300 shadow-sm text-sm"
                                        name="weights[{{ $criterion->code }}]"
                                        value="{{ $value }}" required>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @error('weights')
                    <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
                @enderror
                @error('weights.*')
                    <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
                @enderror

                <div id="weight-warning" class="hidden rounded-md px-4 py-3 text-sm"></div>

                <div class="flex items-center gap-3">
                    <button type="submit" id="weight-submit"
                        class="px-5 py-3 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 w-full sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed">
                        Lanjut Pilih HP
                    </button>
                    @if (session('marcos_selected'))
                        <a href="{{ route('comparison.index') }}" class="text-sm text-indigo-700 hover:underline">Kembali ke HP terpilih ({{ count(session('marcos_selected')) }})</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const totalEl = document.getElementById('weight-total');
            const warningEl = document.getElementById('weight-warning');
            const submitEl = document.getElementById('weight-submit');
            const inputs = document.querySelectorAll('.weight-input');
            const ranges = document.querySelectorAll('.weight-range');

            function updateTotal() {
                let sum = 0;
                inputs.forEach(i => sum += parseFloat(i.value || 0));
                const rounded = Math.round(sum * 100) / 100;
                totalEl.textContent = rounded.toFixed(2);

                warningEl.classList.remove('hidden', 'bg-yellow-50', 'border-yellow-200', 'text-yellow-800', 'bg-red-50', 'border-red-200', 'text-red-700');

                if (rounded > 100) {
                    totalEl.className = 'font-semibold text-red-600';
                    warningEl.classList.add('bg-red-50', 'border', 'border-red-200', 'text-red-700');
                    warningEl.textContent = 'Total prioritas tidak boleh lebih dari 100% (kelebihan ' + (rounded - 100).toFixed(2) + '%). Kurangi terlebih dahulu.';
                    submitEl.disabled = true;
                } else if (rounded <= 0) {
                    totalEl.className = 'font-semibold text-red-600';
                    warningEl.classList.add('bg-red-50', 'border', 'border-red-200', 'text-red-700');
                    warningEl.textContent = 'Total prioritas harus lebih dari 0%.';
                    submitEl.disabled = true;
                } else if (rounded < 100) {
                    totalEl.className = 'font-semibold text-yellow-700';
                    warningEl.classList.add('bg-yellow-50', 'border', 'border-yellow-200', 'text-yellow-800');
                    warningEl.textContent = 'Total baru ' + rounded.toFixed(2) + '%, belum 100%. Nilai akan dinormalisasi saat perhitungan.';
                    submitEl.disabled = false;
                } else {
                    totalEl.className = 'font-semibold text-indigo-700';
                    submitEl.disabled = false;
                }
            }

            inputs.forEach(i => i.addEventListener('input', () => {
                const r = document.querySelector('.weight-range[data-target="' + i.id + '"]');
                if (r) r.value = i.value;
                updateTotal();
            }));

            ranges.forEach(r => r.addEventListener('input', () => {
                const i = document.getElementById(r.dataset.target);
                if (i) i.value = r.value;
                updateTotal();
            }));

            updateTotal();
        })();
    </script>
</x-app-layout>
