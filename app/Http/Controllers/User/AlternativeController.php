<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criterion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlternativeController extends Controller
{
    public function index()
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $alternatives = Alternative::with('values')->orderBy('code')->get();

        return view('user.alternatives.index', compact('criteria', 'alternatives'));
    }

    public function select(Request $request)
    {
        $codes = Alternative::pluck('code')->all();

        $data = $request->validate([
            'alternatives' => 'required|array|min:3',
            'alternatives.*' => Rule::in($codes),
        ], [
            'alternatives.required' => 'Pilih minimal 3 HP terlebih dahulu.',
            'alternatives.min' => 'Pilih minimal 3 HP terlebih dahulu.',
            'alternatives.*.in' => 'HP yang dipilih tidak valid.',
        ]);

        $request->session()->put('marcos_selected', array_values($data['alternatives']));

        return redirect()->route('comparison.index')
            ->with('success', count($data['alternatives']).' HP dipilih. Lanjutkan untuk menghitung MARCOS.');
    }
}
