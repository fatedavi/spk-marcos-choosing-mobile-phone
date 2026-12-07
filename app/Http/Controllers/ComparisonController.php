<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Services\ComparisonService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComparisonController extends Controller
{
    public function __construct(private ComparisonService $comparison) {}

    public function index(Request $request)
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $alternatives = Alternative::with('values')->orderBy('code')->get();

        $brands = Alternative::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand')
            ->all();

        $selectedCodes = $request->validate([
            'alternatives' => 'nullable|array|min:2|max:4',
            'alternatives.*' => Rule::in($alternatives->pluck('code')->all()),
            'brand' => 'nullable|string',
        ], [
            'alternatives.min' => 'Pilih minimal 2 HP untuk dibandingkan.',
            'alternatives.max' => 'Maksimal 4 HP yang bisa dibandingkan.',
            'alternatives.*.in' => 'HP yang dipilih tidak valid.',
        ])['alternatives'] ?? [];

        $selectedBrand = $request->get('brand');

        $filteredAlternatives = $alternatives;
        if ($selectedBrand) {
            $filteredAlternatives = $filteredAlternatives->where('brand', $selectedBrand);
        }

        $selected = $filteredAlternatives
            ->filter(fn (Alternative $alternative) => in_array($alternative->code, $selectedCodes, true))
            ->values();

        $result = $selected->count() >= 2 ? $this->comparison->build($criteria, $selected) : null;

        return view('comparison.index', compact('criteria', 'alternatives', 'filteredAlternatives', 'selectedCodes', 'selectedBrand', 'brands', 'result'));
    }
}
