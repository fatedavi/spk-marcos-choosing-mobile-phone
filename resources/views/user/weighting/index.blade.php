<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Hitung Rekomendasi MARCOS" description="Atur prioritas kriteria (0-100%), lalu sistem menghitung peringkat MARCOS menggunakan seluruh HP yang tersedia." />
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
            const totalEl = document.getElementById('weight-total');
            const inputs = document.querySelectorAll('.weight-input');
            const ranges = document.querySelectorAll('.weight-range');

            function updateTotal() {
                let sum = 0;
                inputs.forEach(i => sum += parseFloat(i.value || 0));
                totalEl.textContent = sum.toFixed(2);
                totalEl.className = 'font-semibold ' + (sum > 0 ? 'text-indigo-700' : 'text-red-600');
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
