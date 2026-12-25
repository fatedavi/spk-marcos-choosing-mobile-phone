<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Calculation;
use App\Models\Criterion;
use App\Services\MarcosService;
use App\Services\MatrixBuilderService;
use App\Services\WeightService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WeightingController extends Controller
{
    public function __construct(
        private WeightService $weightService,
        private MatrixBuilderService $matrixBuilder,
        private MarcosService $marcos
    ) {}

    public function index()
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $priceMode = config('spk.price_mode');

        return view('user.weighting.index', compact('criteria', 'priceMode'));
    }

    public function calculate(Request $request)
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $codes = $criteria->pluck('code')->all();
        $alternativeCodes = Alternative::pluck('code')->all();

        $rules = [
            'alternatives' => 'nullable|array|min:3',
            'alternatives.*' => Rule::in($alternativeCodes),
            'weights' => 'nullable|array',
        ];
        foreach ($codes as $code) {
            $rules['weights.'.$code] = 'nullable|numeric|min:0|max:100';
        }

        $data = $request->validate($rules, [
            'alternatives.min' => 'Minimal pilih 3 alternatif untuk dibandingkan.',
            'alternatives.*.in' => 'HP yang dipilih tidak valid.',
            'weights.*.numeric' => 'Prioritas harus berupa angka.',
            'weights.*.min' => 'Prioritas tidak boleh kurang dari 0%.',
            'weights.*.max' => 'Prioritas tidak boleh lebih dari 100%.',
        ]);

        if (! empty($data['alternatives'])) {
            $selected = Alternative::with('values')
                ->whereIn('code', $data['alternatives'])
                ->orderBy('code')->get();
        } else {
            $selected = Alternative::with('values')->orderBy('code')->get();
        }

        if ($selected->count() < 3) {
            return back()->withErrors([
                'alternatives' => 'Minimal 3 HP diperlukan untuk perhitungan MARCOS.',
            ])->withInput();
        }

        $priorityInputs = $criteria->mapWithKeys(function (Criterion $criterion) use ($data) {
            $raw = $data['weights'][$criterion->code] ?? null;
            $value = ($raw === null || $raw === '') ? (float) $criterion->default_weight * 100 : (float) $raw;

            return [$criterion->code => $value];
        })->all();

        if (array_sum($priorityInputs) <= 0) {
            return back()->withErrors(['weights' => 'Total prioritas harus lebih dari 0%.'])->withInput();
        }

        try {
            $weights = $this->weightService->normalize($priorityInputs);
            $priceMode = config('spk.price_mode');
            $built = $this->matrixBuilder->build($criteria, $selected, $priceMode);
            $output = $this->marcos->calculate($built['matrix'], array_values($weights), $built['types']);
        } catch (\InvalidArgumentException|\DomainException $e) {
            return back()->withErrors(['weights' => $e->getMessage()])->withInput();
        }

        $calculation = Calculation::create([
            'user_id' => $request->user()->id,
            'weights' => $weights,
            'price_mode' => $priceMode,
            'result' => $built + [
                'weights' => $weights,
                'price_mode' => $priceMode,
                'output' => $output,
                'criteria_names' => $criteria->pluck('name', 'code')->all(),
                'criteria_units' => $criteria->pluck('unit', 'code')->all(),
                'filters' => [],
                'matched_codes' => $selected->pluck('code')->all(),
                'weight_source' => 'user_priority_percent',
                'priority_inputs' => $priorityInputs,
            ],
        ]);

        return redirect()->route('results.show', $calculation)
            ->with('success', 'Perhitungan MARCOS berhasil menggunakan '.$selected->count().' HP.');
    }
}
