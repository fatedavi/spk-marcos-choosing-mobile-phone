<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Skalakan bobot awal yang sudah ada agar maksimal 1% per kriteria.
     * Rasio antar kriteria tetap dipertahankan (bobot dinormalisasi saat perhitungan).
     */
    public function up(): void
    {
        if (! Schema::hasTable('criteria')) {
            return;
        }

        $rows = DB::table('criteria')->select('id', 'default_weight')->get();
        $max = $rows->max(fn ($row) => (float) $row->default_weight);

        if (! $max || $max <= 0.01) {
            return;
        }

        $factor = 0.01 / $max;

        foreach ($rows as $row) {
            DB::table('criteria')->where('id', $row->id)->update([
                'default_weight' => round((float) $row->default_weight * $factor, 8),
            ]);
        }
    }

    public function down(): void
    {
        // Penyesuaian data tidak dapat dikembalikan ke nilai semula.
    }
};
