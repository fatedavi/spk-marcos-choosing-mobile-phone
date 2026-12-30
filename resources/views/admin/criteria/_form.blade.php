@php $otherWeightTotal = (float) ($otherWeightTotal ?? 0); @endphp
<form method="POST" action="{{ $action }}" class="bg-white shadow rounded-lg p-6 space-y-5" id="criteria-form">
    @csrf
    @if ($criterion) @method('PUT') @endif

    <div class="grid md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700">Kode</label>
            @if ($criterion)
                <input type="text" name="code" value="{{ $criterion->code }}" readonly
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm bg-gray-50 cursor-not-allowed">
                <p class="mt-1 text-xs text-gray-500">Kode tidak dapat diubah setelah dibuat.</p>
            @else
                <div class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm bg-gray-50 px-3 py-2 font-mono text-indigo-700">
                    {{ $nextCode ?? 'C1' }}
                </div>
                <p class="mt-1 text-xs text-gray-500">Kode akan digenerate otomatis ({{ $nextCode ?? 'C1' }}).</p>
            @endif
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Kriteria</label>
            <input type="text" name="name" value="{{ old('name', $criterion->name ?? '') }}" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Satuan</label>
            <input type="text" name="unit" value="{{ old('unit', $criterion->unit ?? '') }}"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Jenis</label>
            <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                @foreach (['benefit' => 'Benefit', 'cost' => 'Cost'] as $value => $text)
                    <option value="{{ $value }}" @selected(old('type', $criterion->type ?? 'benefit') === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Arah Skala</label>
            <select name="direction" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                @foreach (['asc' => 'Naik (makin besar makin baik)', 'desc' => 'Turun (makin kecil makin baik)'] as $value => $text)
                    <option value="{{ $value }}" @selected(old('direction', $criterion->direction ?? 'asc') === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Bobot Awal (%) — maks 100</label>
            <input type="number" step="0.01" min="0" max="100" name="default_weight"
                value="{{ old('default_weight', isset($criterion) ? number_format((float) $criterion->default_weight * 100, 2, '.', '') : '0.00') }}" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
            <p class="mt-1 text-xs text-gray-500">Isi 0–100 persen (contoh 28,57). Urutan otomatis mengikuti bobot tertinggi.</p>
        </div>
    </div>

    <div id="criteria-total-box" class="rounded-md border px-4 py-3 text-sm">
        Total bobot awal seluruh kriteria: <strong id="criteria-total">0,00</strong>% / 100%
        <span id="criteria-warning" class="block mt-1 text-xs"></span>
    </div>

    <div class="flex gap-3">
        <button type="submit" id="criteria-submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">{{ $label }}</button>
        <a href="{{ route('admin.criteria.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Batal</a>
    </div>
</form>

<script>
    (function () {
        const input = document.querySelector('input[name="default_weight"]');
        const totalEl = document.getElementById('criteria-total');
        const warningEl = document.getElementById('criteria-warning');
        const boxEl = document.getElementById('criteria-total-box');
        const submitEl = document.getElementById('criteria-submit');
        const others = {{ $otherWeightTotal }};

        function sync() {
            const current = parseFloat(input.value || 0);
            const total = Math.round((others + current) * 100) / 100;
            totalEl.textContent = total.toFixed(2).replace('.', ',');
            boxEl.className = 'rounded-md border px-4 py-3 text-sm';
            warningEl.textContent = '';

            if (total > 100) {
                boxEl.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
                warningEl.textContent = 'Total tidak boleh lebih dari 100% (kelebihan ' + (total - 100).toFixed(2).replace('.', ',') + '%). Simpan dinonaktifkan.';
                submitEl.disabled = true;
            } else if (total < 100) {
                boxEl.classList.add('bg-yellow-50', 'border-yellow-200', 'text-yellow-800');
                warningEl.textContent = 'Total belum 100%, masih kurang ' + (100 - total).toFixed(2).replace('.', ',') + '%. Anda tetap bisa menyimpan.';
                submitEl.disabled = false;
            } else {
                boxEl.classList.add('bg-green-50', 'border-green-200', 'text-green-800');
                submitEl.disabled = false;
            }
        }

        input.addEventListener('input', sync);
        sync();
    })();
</script>
