<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use Illuminate\Http\Request;

class CriterionController extends Controller
{
    public function index()
    {
        $criteria = Criterion::orderBy('sort_order')->get();

        return view('admin.criteria.index', compact('criteria'));
    }

    public function create()
    {
        $nextCode = Criterion::generateNextCode();
        return view('admin.criteria.create', compact('nextCode'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['code'] = strtoupper(Criterion::generateNextCode());

        Criterion::create($data);

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criterion $criterion)
    {
        return view('admin.criteria.edit', compact('criterion'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $data = $this->validateRequest($request, $criterion->id);

        $criterion->update($data);

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Criterion $criterion)
    {
        $criterion->delete();

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }

    private function validateRequest(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'unit' => 'nullable|string|max:30',
            'type' => 'required|in:cost,benefit',
            'direction' => 'required|in:asc,desc',
            'default_weight' => 'required|numeric|min:0|max:100',
        ], [
            'default_weight.max' => 'Bobot awal tidak boleh lebih dari 100%.',
            'default_weight.min' => 'Bobot tidak boleh kurang dari 0%.',
        ]);

        $data['default_weight'] = ((float) $data['default_weight']) / 100;

        return $data;
    }
}
