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

    public function test_formulir_dan_tabel_menampilkan_warning_kalau_total_kurang_100(): void
    {
        $criterion = Criterion::create([
            'code' => 'C1',
            'name' => 'Harga',
            'unit' => 'Rp',
            'type' => 'cost',
            'direction' => 'asc',
            'default_weight' => 0.285714,
        ]);

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.criteria.edit', $criterion))
            ->assertOk()
            ->assertSee('Total belum 100%');

        $this->actingAs($admin)->get(route('admin.criteria.index'))
            ->assertOk()
            ->assertSee('Belum penuh 100%');
    }

    public function test_total_bobot_awal_di_atas_100_ditolak(): void
    {
        Criterion::create([
            'code' => 'C1',
            'name' => 'Harga',
            'unit' => 'Rp',
            'type' => 'cost',
            'direction' => 'asc',
            'default_weight' => 0.60,
        ]);

        $admin = $this->admin();
        $response = $this->actingAs($admin)->from(route('admin.criteria.create'))
            ->post(route('admin.criteria.store'), [
                'name' => 'RAM',
                'unit' => 'GB',
                'type' => 'benefit',
                'direction' => 'asc',
                'default_weight' => '50.00',
            ]);

        $response->assertRedirect(route('admin.criteria.create'));
        $response->assertSessionHasErrors('default_weight');
        $this->assertDatabaseCount('criteria', 1);
    }

    public function test_total_bobot_awal_kurang_100_tetap_bisa_disimpan(): void
    {
        Criterion::create([
            'code' => 'C1',
            'name' => 'Harga',
            'unit' => 'Rp',
            'type' => 'cost',
            'direction' => 'asc',
            'default_weight' => 0.30,
        ]);

        $admin = $this->admin();
        $response = $this->actingAs($admin)->from(route('admin.criteria.create'))
            ->post(route('admin.criteria.store'), [
                'name' => 'RAM',
                'unit' => 'GB',
                'type' => 'benefit',
                'direction' => 'asc',
                'default_weight' => '20.00',
            ]);

        $response->assertRedirect(route('admin.criteria.index'));
        $this->assertDatabaseCount('criteria', 2);
    }
}
