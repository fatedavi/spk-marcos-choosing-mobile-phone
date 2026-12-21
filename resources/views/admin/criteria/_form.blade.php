<form method="POST" action="{{ $action }}" class="bg-white shadow rounded-lg p-6 space-y-5">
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
            <label class="block text-sm font-medium text-gray-700">Bobot Awal (%) — maks 1,00</label>
            <input type="number" step="0.01" min="0" max="1" name="default_weight"
                value="{{ old('default_weight', isset($criterion) ? number_format(min((float) $criterion->default_weight * 100, 1), 2, '.', '') : '0.00') }}" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
            <p class="mt-1 text-xs text-gray-500">Isi 0–1,00 persen (contoh 0,85). Urutan otomatis mengikuti bobot tertinggi.</p>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">{{ $label }}</button>
        <a href="{{ route('admin.criteria.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Batal</a>
    </div>
</form>
