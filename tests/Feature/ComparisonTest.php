<?php

namespace Tests\Feature;

use App\Models\Alternative;
use App\Models\Calculation;
use App\Models\Criterion;
use App\Models\User;
use App\Services\ComparisonService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComparisonTest extends TestCase
{
    use RefreshDatabase;

    private function aturPrioritas(User $user): void
    {
        $weights = Criterion::orderBy('sort_order')->get()
            ->mapWithKeys(fn (Criterion $c) => [$c->code => number_format((float) $c->default_weight * 100, 2, '.', '')])
            ->all();

        $this->actingAs($user)->post(route('user.weighting.priorities'), ['weights' => $weights])
            ->assertRedirect(route('comparison.index'));
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get(route('comparison.index'))->assertRedirect(route('login'));
    }

    public function test_belum_atur_prioritas_arahkan_ke_halaman_prioritas(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('comparison.index'))
            ->assertRedirect(route('user.weighting.index'));
    }

    public function test_halaman_pemilihan_menampilkan_semua_hp_dan_checklist_all(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['role' => 'user']);
        $this->aturPrioritas($user);

        $response = $this->actingAs($user)->get(route('comparison.index'));

        $response->assertOk();
        $response->assertSee('name="alternatives[]"', false);
        $response->assertSee('value="A32"', false);
        $response->assertSee('id="select-all"', false);
        $response->assertSee('Pilih Semua');
        $response->assertSee('Hitung MARCOS');
        $response->assertDontSee('Unggul');
    }

    public function test_perbandingan_minimal_tiga_hp_dan_tanpa_label_unggul(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['role' => 'user']);
        $this->aturPrioritas($user);

        $response = $this->actingAs($user)->get(route('comparison.index', [
            'alternatives' => ['A3', 'A22', 'A1'],
        ]));

        $response->assertOk();
        $response->assertSee('RedMagic 11 Pro');
        $response->assertSee('Infinix GT 20 Pro');
        $response->assertSee('Hitung MARCOS');
        $response->assertDontSee('Unggul');
        $response->assertDontSee('Kriteria terbaik');
    }

    public function test_service_mengembalikan_nilai_tanpa_status_pemenang(): void
    {
        $this->seed(DatabaseSeeder::class);

        $criteria = Criterion::orderBy('sort_order')->get();
        $selected = Alternative::with('values')->whereIn('code', ['A3', 'A22', 'A1'])->get();
        $result = app(ComparisonService::class)->build($criteria, $selected);

        $price = collect($result['rows'])->firstWhere('code', 'C1');
        $this->assertArrayNotHasKey('state', $price['cells']['A22']);
        $this->assertArrayHasKey('raw', $price['cells']['A22']);
        $this->assertSame(8, collect($result['rows'])->count());
    }

    public function test_kode_hp_tidak_valid_divalidasi(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['role' => 'user']);
        $this->aturPrioritas($user);

        $this->actingAs($user)->get(route('comparison.index', ['alternatives' => ['A1', 'A2']]))
            ->assertOk();

        $this->actingAs($user)->get(route('comparison.index', [
            'alternatives' => ['A1', 'XXX', 'A2'],
        ]))->assertSessionHasErrors('alternatives.1');
    }

    public function test_tombol_marcos_memakai_hp_terpilih_dan_prioritas_user(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['role' => 'user']);
        $this->aturPrioritas($user);

        $response = $this->actingAs($user)->post(route('user.weighting.calculate'), [
            'alternatives' => ['A3', 'A22', 'A1'],
        ]);

        $calculation = Calculation::firstOrFail();
        $response->assertRedirect(route('results.show', $calculation));
        $this->assertSame(['A1', 'A22', 'A3'], $calculation->result['matched_codes']);
        $this->assertEqualsWithDelta(100.0, array_sum($calculation->result['priority_inputs']), 0.01);
    }
}
