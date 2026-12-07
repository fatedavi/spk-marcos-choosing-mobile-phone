<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Criterion extends Model
{
    use HasFactory;

    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'unit',
        'type',
        'direction',
        'default_weight',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'default_weight' => 'decimal:8',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $criterion) {
            if (empty($criterion->code)) {
                $criterion->code = self::generateNextCode();
            }
            if (empty($criterion->sort_order)) {
                $criterion->sort_order = self::calculateNextSortOrder($criterion->default_weight);
            }
        });

        static::updating(function (self $criterion) {
            if ($criterion->isDirty('default_weight')) {
                self::recalculateSortOrders($criterion->id, $criterion->default_weight);
            }
        });

        static::deleted(function (self $criterion) {
            self::recalculateSortOrdersAfterDelete($criterion->sort_order);
        });
    }

    public static function generateNextCode(): string
    {
        $lastCode = self::query()
            ->where('code', 'like', 'C%')
            ->orderByRaw('CAST(SUBSTRING(code, 2) AS UNSIGNED) DESC')
            ->value('code');

        if (!$lastCode) {
            return 'C1';
        }

        $number = (int) substr($lastCode, 1);
        return 'C' . ($number + 1);
    }

    public static function calculateNextSortOrder(float $weight): int
    {
        $count = self::where('default_weight', '>', $weight)->count();
        return $count + 1;
    }

    public static function recalculateSortOrders(?int $excludeId = null, ?float $newWeight = null): void
    {
        $criteria = self::query()
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->orderByDesc('default_weight')
            ->orderBy('code')
            ->get();

        $sortOrder = 1;
        foreach ($criteria as $criterion) {
            if ($excludeId && $newWeight !== null && $criterion->id === $excludeId) {
                continue;
            }
            if ($criterion->sort_order !== $sortOrder) {
                $criterion->updateQuietly(['sort_order' => $sortOrder]);
            }
            $sortOrder++;
        }

        if ($excludeId && $newWeight !== null) {
            $excludeCriterion = self::find($excludeId);
            if ($excludeCriterion) {
                $position = 1;
                foreach ($criteria as $criterion) {
                    if ($newWeight > $criterion->default_weight ||
                        ($newWeight == $criterion->default_weight && $excludeCriterion->code < $criterion->code)) {
                        break;
                    }
                    $position++;
                }
                $excludeCriterion->updateQuietly(['sort_order' => $position]);
            }
        }
    }

    public static function recalculateSortOrdersAfterDelete(int $deletedSortOrder): void
    {
        self::where('sort_order', '>', $deletedSortOrder)
            ->decrement('sort_order');
    }

    public function subCriteria(): HasMany
    {
        return $this->hasMany(SubCriterion::class, 'criteria_id')->orderByDesc('min_value');
    }

    public function questionnaire(): HasOne
    {
        return $this->hasOne(Questionnaire::class, 'criteria_id');
    }

    public function alternativeValues(): HasMany
    {
        return $this->hasMany(AlternativeValue::class, 'criteria_id');
    }
}
