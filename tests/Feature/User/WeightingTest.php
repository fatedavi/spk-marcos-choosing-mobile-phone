<?php

namespace Tests\Feature\User;

use App\Models\Calculation;
use App\Models\Criterion;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeightingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function defaultWeights(): array
    {
        return Criterion::orderBy('sort_order')->get()
            ->mapWithKeys(fn (Criterion $c) => [$c->code => number_format((float) $c->default_weight * 100, 2, '.', '')])
            ->all();
    }

    public function test_halaman_weighting_hanya_menampilkan_prioritas(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('user.weighting.index'));

        $response->assertOk();
        $response->assertDontSee('name="filters[C1][min]"', false);
        $response->assertDontSee('name="filters[C1][max]"', false);
        $response->assertDontSee('name="alternatives[]"', false);
        $response->assertSee('name="weights[C1]"', false);
        $response->assertSee('id="weight-warning"', false);
        $response->assertSee('Lanjut Pilih HP');
    }

    public function test_prioritas_disimpan_ke_session_lalu_lanjut_ke_pemilihan_hp(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $weights = $this->defaultWeights();

        $response = $this->actingAs($user)->post(route('user.weighting.priorities'), [
            'weights' => $weights,
        ]);

        $response->assertRedirect(route('comparison.index'));
        $this->assertEqualsWithDelta(100.0, array_sum(session('marcos_weights')), 0.01);
        $this->actingAs($user)->get(route('comparison.index'))->assertOk();
    }

    public function test_total_prioritas_kurang_dari_100_boleh_lanjut(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $weights = Criterion::pluck('code')->mapWithKeys(fn ($c) => [$c => 10])->all();

        $response = $this->actingAs($user)->post(route('user.weighting.priorities'), [
            'weights' => $weights,
        ]);

        $response->assertRedirect(route('comparison.index'));
        $this->assertEqualsWithDelta(80.0, array_sum(session('marcos_weights')), 0.000001);
    }

    public function test_total_prioritas_di_atas_100_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $weights = $this->defaultWeights();
        $weights['C1'] = number_format((float) $weights['C1'] + 1, 2, '.', '');

        $response = $this->actingAs($user)->from(route('user.weighting.index'))
            ->post(route('user.weighting.priorities'), ['weights' => $weights]);

        $response->assertRedirect(route('user.weighting.index'));
        $response->assertSessionHasErrors('weights');
        $this->assertNull(session('marcos_weights'));
    }

    public function test_total_prioritas_nol_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $weights = Criterion::pluck('code')->mapWithKeys(fn ($c) => [$c => 0])->all();

        $response = $this->actingAs($user)->from(route('user.weighting.index'))
            ->post(route('user.weighting.priorities'), ['weights' => $weights]);

        $response->assertRedirect(route('user.weighting.index'));
        $response->assertSessionHasErrors('weights');
        $this->assertDatabaseCount('calculations', 0);
    }

    public function test_hitung_tanpa_pemilihan_hp_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->post(route('user.weighting.priorities'), [
            'weights' => $this->defaultWeights(),
        ]);

        $response = $this->actingAs($user)->from(route('comparison.index'))
            ->post(route('user.weighting.calculate'), []);

        $response->assertRedirect(route('comparison.index'));
        $response->assertSessionHasErrors('alternatives');
        $this->assertDatabaseCount('calculations', 0);
    }

    public function test_hitung_tanpa_prioritas_arahkan_ke_weighting(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $codes = \App\Models\Alternative::orderBy('code')->limit(3)->pluck('code')->all();

        $response = $this->actingAs($user)->post(route('user.weighting.calculate'), [
            'alternatives' => $codes,
        ]);

        $response->assertRedirect(route('user.weighting.index'));
        $response->assertSessionHasErrors('weights');
        $this->assertDatabaseCount('calculations', 0);
    }

    public function test_pilih_hp_dari_daftar_menyimpan_pilihan_lalu_ke_prioritas(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $codes = \App\Models\Alternative::orderBy('code')->limit(3)->pluck('code')->all();

        $response = $this->actingAs($user)->post(route('user.alternatives.select'), [
            'alternatives' => $codes,
        ]);

        $response->assertRedirect(route('comparison.index'));
        $this->assertSame($codes, session('marcos_selected'));

        $this->actingAs($user)->post(route('user.weighting.priorities'), [
            'weights' => $this->defaultWeights(),
        ]);

        $this->actingAs($user)->get(route('comparison.index'))
            ->assertOk()
            ->assertSee('value="'.$codes[0].'"', false);
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_prioritas(): void
    {
        $this->get(route('user.weighting.index'))->assertRedirect(route('login'));
    }
}
