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
        $selectedWeights = session('marcos_weights', []);

        return view('user.weighting.index', compact('criteria', 'priceMode', 'selectedWeights'));
    }

    public function storePriorities(Request $request)
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $codes = $criteria->pluck('code')->all();

        $rules = ['weights' => 'nullable|array'];
        foreach ($codes as $code) {
            $rules['weights.'.$code] = 'nullable|numeric|min:0|max:100';
        }

        $data = $request->validate($rules, [
            'weights.*.numeric' => 'Prioritas harus berupa angka.',
            'weights.*.min' => 'Prioritas tidak boleh kurang dari 0%.',
            'weights.*.max' => 'Prioritas tidak boleh lebih dari 100%.',
        ]);

        $priorityInputs = $this->collectPriorities($criteria, $data['weights'] ?? []);
        $total = array_sum($priorityInputs);

        if ($total <= 0) {
            return redirect()->route('user.weighting.index')
                ->withErrors(['weights' => 'Total prioritas harus lebih dari 0%.'])->withInput();
        }

        if ($total > 100 + 0.000001) {
            return redirect()->route('user.weighting.index')
                ->withErrors(['weights' => 'Total prioritas tidak boleh lebih dari 100%.'])->withInput();
        }

        $request->session()->put('marcos_weights', $priorityInputs);

        return redirect()->route('comparison.index')
            ->with('success', 'Prioritas tersimpan. Pilih minimal 3 HP untuk menghitung MARCOS.');
    }

    public function calculate(Request $request)
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $alternativeCodes = Alternative::pluck('code')->all();

        $data = $request->validate([
            'alternatives' => 'required|array|min:3',
            'alternatives.*' => Rule::in($alternativeCodes),
        ], [
            'alternatives.required' => 'Pilih minimal 3 HP untuk dibandingkan.',
            'alternatives.min' => 'Pilih minimal 3 HP untuk dibandingkan.',
            'alternatives.*.in' => 'HP yang dipilih tidak valid.',
        ]);

        $priorityInputs = $this->collectPriorities($criteria, session('marcos_weights', []));
        if (empty(session('marcos_weights'))) {
            return redirect()->route('user.weighting.index')
                ->withErrors(['weights' => 'Atur prioritas kriteria terlebih dahulu.']);
        }

        $total = array_sum($priorityInputs);
        if ($total <= 0 || $total > 100 + 0.000001) {
            return redirect()->route('user.weighting.index')
                ->withErrors(['weights' => 'Total prioritas harus lebih dari 0% dan tidak lebih dari 100%.']);
        }

        $selected = Alternative::with('values')
            ->whereIn('code', $data['alternatives'])
            ->orderBy('code')->get();

        if ($selected->count() < 3) {
            return back()->withErrors([
                'alternatives' => 'Minimal 3 HP diperlukan untuk perhitungan MARCOS.',
            ])->withInput();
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

    private function collectPriorities($criteria, array $inputs): array
    {
        return $criteria->mapWithKeys(function (Criterion $criterion) use ($inputs) {
            $raw = $inputs[$criterion->code] ?? (float) $criterion->default_weight * 100;

            return [$criterion->code => (float) $raw];
        })->all();
    }
}
