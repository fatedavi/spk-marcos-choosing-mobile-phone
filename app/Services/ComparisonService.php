<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ComparisonService
{
    public function __construct(private ScoreConverterService $scoreConverter) {}

    public function build(Collection $criteria, Collection $alternatives): array
    {
        $codes = $alternatives->pluck('code')->all();
        $labels = $alternatives->mapWithKeys(fn ($alternative) => [$alternative->code => $alternative->name])->all();
        $rows = [];
        $scoreSums = array_fill_keys($codes, 0);

        foreach ($criteria as $criterion) {
            $cells = [];

            foreach ($alternatives as $alternative) {
                $value = $alternative->values->firstWhere('criteria_id', $criterion->id);
                $raw = $value ? (float) $value->raw_value : 0.0;
                $score = $value && $value->score !== null
                    ? (int) $value->score
                    : $this->scoreConverter->toScore($criterion, $raw);

                $scoreSums[$alternative->code] += $score;
                $cells[$alternative->code] = [
                    'raw' => $raw,
                    'score' => $score,
                ];
            }

            $rows[] = [
                'code' => $criterion->code,
                'name' => $criterion->name,
                'unit' => $criterion->unit,
                'type' => $criterion->type,
                'weight' => (float) $criterion->default_weight,
                'cells' => $cells,
            ];
        }

        $count = max($criteria->count(), 1);
        $summary = [];
        foreach ($codes as $code) {
            $summary[$code] = ['average' => $scoreSums[$code] / $count];
        }

        return [
            'codes' => $codes,
            'labels' => $labels,
            'rows' => $rows,
            'summary' => $summary,
        ];
    }
}
