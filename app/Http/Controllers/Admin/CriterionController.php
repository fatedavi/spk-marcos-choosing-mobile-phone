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
        $totalWeight = $criteria->sum(fn (Criterion $criterion) => (float) $criterion->default_weight * 100);

        return view('admin.criteria.index', compact('criteria', 'totalWeight'));
    }

    public function create()
    {
        $nextCode = Criterion::generateNextCode();
        $otherWeightTotal = (float) Criterion::sum('default_weight') * 100;

        return view('admin.criteria.create', compact('nextCode', 'otherWeightTotal'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $otherWeightTotal = (float) Criterion::sum('default_weight') * 100;
        $error = $this->totalError((float) $data['default_weight'] * 100, $otherWeightTotal);

        if ($error) {
            return redirect()->route('admin.criteria.create')
                ->withErrors(['default_weight' => $error])->withInput();
        }

        $data['code'] = strtoupper(Criterion::generateNextCode());

        Criterion::create($data);

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criterion $criterion)
    {
        $otherWeightTotal = (float) Criterion::where('id', '!=', $criterion->id)->sum('default_weight') * 100;

        return view('admin.criteria.edit', compact('criterion', 'otherWeightTotal'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $data = $this->validateRequest($request, $criterion->id);
        $otherWeightTotal = (float) Criterion::where('id', '!=', $criterion->id)->sum('default_weight') * 100;
        $error = $this->totalError((float) $data['default_weight'] * 100, $otherWeightTotal);

        if ($error) {
            return redirect()->route('admin.criteria.edit', $criterion)
                ->withErrors(['default_weight' => $error])->withInput();
        }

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

    private function totalError(float $newPercent, float $otherPercent): ?string
    {
        $total = $newPercent + $otherPercent;

        return $total > 100 + 0.000001
            ? 'Total bobot awal tidak boleh lebih dari 100% (total '.$this->fmt($total).'%). Kurangi bobot kriteria.'
            : null;
    }

    private function fmt(float $value): string
    {
        return number_format($value, 2, ',', '.');
    }
}
