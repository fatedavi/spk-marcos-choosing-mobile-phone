<?php

namespace Tests\Feature\User;

use App\Exports\MarcosResultExport;
use App\Models\Alternative;
use App\Models\Calculation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Tests\TestCase;

class WeightingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_weighting_hanya_menampilkan_prioritas(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('user.weighting.index'));

        $response->assertOk();
        $response->assertDontSee('name="filters[C1][min]"', false);
        $response->assertDontSee('name="filters[C1][max]"', false);
        $response->assertDontSee('name="filters[C3][min]"', false);
        $response->assertDontSee('name="filters[C3][max]"', false);
        $response->assertDontSee('name="alternatives[]"', false);
        $response->assertSee('name="weights[C1]"', false);
        $response->assertSee('Hitung Peringkat MARCOS', false);
    }

    public function test_tanpa_pilihan_hp_semua_hp_dihitung(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $allCodes = Alternative::orderBy('code')->pluck('code')->all();

        $response = $this->actingAs($user)->post(route('user.weighting.calculate'), []);

        $calculation = Calculation::firstOrFail();
        $response->assertRedirect(route('results.show', $calculation));
        $response->assertSessionHas('success');

        $result = $calculation->result;
        $this->assertSame($allCodes, $result['matched_codes']);
        $this->assertSame([], $result['filters']);
        $this->assertSame(config('spk.price_mode'), $calculation->price_mode);
        $this->assertSame('user_priority_percent', $result['weight_source']);
        $this->assertEqualsWithDelta(1.0, array_sum($result['weights']), 0.000001);

        $ranking = $result['output']['ranking'];
        $this->assertSame([], array_diff($ranking, $allCodes));
        $this->assertSame([], array_diff($allCodes, $ranking));
        $this->assertSame(1, min(array_column($result['output']['alternatives'], 'rank')));

        $response = $this->actingAs($user)->get(route('results.show', $calculation));
        $response->assertOk();
        $response->assertDontSee('Kriteria yang Diminta');

        $export = ExcelFacade::raw(new MarcosResultExport($calculation), Excel::XLSX);
        $this->assertNotEmpty($export);
    }

    public function test_alternatives_dari_halaman_bandingkan_tetap_dipakai(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $codes = Alternative::orderBy('code')->limit(3)->pluck('code')->all();

        $response = $this->actingAs($user)->post(route('user.weighting.calculate'), [
            'alternatives' => $codes,
        ]);

        $calculation = Calculation::firstOrFail();
        $response->assertRedirect(route('results.show', $calculation));
        $response->assertSessionHas('success');
        $this->assertSame($codes, $calculation->result['matched_codes']);
        $this->assertSame([], $calculation->result['filters']);
    }

    public function test_minimal_tiga_alternatif_wajib(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $codes = Alternative::orderBy('code')->limit(2)->pluck('code')->all();

        $response = $this->actingAs($user)->from(route('user.weighting.index'))->post(route('user.weighting.calculate'), [
            'alternatives' => $codes,
        ]);

        $response->assertRedirect(route('user.weighting.index'));
        $response->assertSessionHasErrors('alternatives');
        $this->assertDatabaseCount('calculations', 0);
    }

    public function test_total_prioritas_nol_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $weights = \App\Models\Criterion::pluck('code')->mapWithKeys(fn ($c) => [$c => 0])->all();

        $response = $this->actingAs($user)->from(route('user.weighting.index'))->post(route('user.weighting.calculate'), [
            'weights' => $weights,
        ]);

        $response->assertRedirect(route('user.weighting.index'));
        $response->assertSessionHasErrors('weights');
        $this->assertDatabaseCount('calculations', 0);
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_pencarian(): void
    {
        $this->get(route('user.weighting.index'))->assertRedirect(route('login'));
    }
}
