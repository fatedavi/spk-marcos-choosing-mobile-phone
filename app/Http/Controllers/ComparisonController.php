<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComparisonController extends Controller
{
    public function index(Request $request)
    {
        if (! is_array(session('marcos_weights')) || session('marcos_weights') === []) {
            return redirect()->route('user.weighting.index')
                ->withErrors(['weights' => 'Atur prioritas kriteria terlebih dahulu sebelum memilih HP.']);
        }

        $criteria = Criterion::orderBy('sort_order')->get();
        $alternatives = Alternative::with('values')->orderBy('code')->get();

        $brands = Alternative::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand')
            ->all();

        $selectedCodes = $request->validate([
            'alternatives' => 'nullable|array',
            'alternatives.*' => Rule::in($alternatives->pluck('code')->all()),
            'brand' => 'nullable|string',
        ], [
            'alternatives.*.in' => 'HP yang dipilih tidak valid.',
        ])['alternatives'] ?? session('marcos_selected', []);

        $selectedBrand = $request->get('brand');

        $filteredAlternatives = $alternatives;
        if ($selectedBrand) {
            $filteredAlternatives = $filteredAlternatives->where('brand', $selectedBrand);
        }

        $priorityInputs = [];
        foreach ($criteria as $criterion) {
            $priorityInputs[$criterion->code] = (float) (session('marcos_weights')[$criterion->code] ?? (float) $criterion->default_weight * 100);
        }

        return view('comparison.index', compact(
            'criteria',
            'alternatives',
            'filteredAlternatives',
            'selectedCodes',
            'selectedBrand',
            'brands',
            'priorityInputs'
        ));
    }
}
