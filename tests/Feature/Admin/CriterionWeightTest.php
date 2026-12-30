<?php

namespace Tests\Feature\Admin;

use App\Models\Criterion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CriterionWeightTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_formulir_bobot_awal_mengizinkan_sampai_100_persen(): void
    {
        $criterion = Criterion::create([
            'code' => 'C1',
            'name' => 'Harga',
            'unit' => 'Rp',
            'type' => 'cost',
            'direction' => 'asc',
            'default_weight' => 0.285714,
        ]);

        $response = $this->actingAs($this->admin())->get(route('admin.criteria.edit', $criterion));

        $response->assertOk();
        $response->assertSee('maks 100', false);
        $response->assertSee('max="100"', false);
        $response->assertSee('value="28.57"', false);
    }

    public function test_admin_dapat_menyimpan_bobot_awal_hingga_100_persen(): void
    {
        $criterion = Criterion::create([
            'code' => 'C1',
            'name' => 'Harga',
            'unit' => 'Rp',
            'type' => 'cost',
            'direction' => 'asc',
            'default_weight' => 0.01,
        ]);

        $response = $this->actingAs($this->admin())
            ->from(route('admin.criteria.edit', $criterion))
            ->put(route('admin.criteria.update', $criterion), [
                'name' => 'Harga',
                'unit' => 'Rp',
                'type' => 'cost',
                'direction' => 'asc',
                'default_weight' => '28.57',
            ]);

        $response->assertRedirect(route('admin.criteria.index'));
        $this->assertEqualsWithDelta(0.2857, (float) $criterion->fresh()->default_weight, 0.000001);
    }

    public function test_bobot_awal_di_atas_100_ditolak(): void
    {
        $criterion = Criterion::create([
            'code' => 'C1',
            'name' => 'Harga',
            'unit' => 'Rp',
            'type' => 'cost',
            'direction' => 'asc',
            'default_weight' => 0.01,
        ]);

        $response = $this->actingAs($this->admin())
            ->from(route('admin.criteria.edit', $criterion))
            ->put(route('admin.criteria.update', $criterion), [
                'name' => 'Harga',
                'unit' => 'Rp',
                'type' => 'cost',
                'direction' => 'asc',
                'default_weight' => '100.01',
            ]);

        $response->assertRedirect(route('admin.criteria.edit', $criterion));
        $response->assertSessionHasErrors('default_weight');
    }
}
