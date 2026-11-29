<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminJadwalIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_schedule_day_is_derived_from_date(): void
    {
        $wilayah = Wilayah::firstOrCreate(['nama' => 'Tegalsari'], ['lat' => -7.27, 'lng' => 112.74, 'aktif' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'wilayah_id' => $wilayah->id]);
        $this->actingAs($admin);
        $data = ['wilayah_id' => $wilayah->id, 'tanggal' => '2026-11-16', 'hari' => ['Jumat'], 'jam_mulai' => '07:00', 'jam_selesai' => '11:00', 'jenis_sampah' => 'Umum', 'status' => 'aktif'];

        $this->post('/admin/jadwal', $data)->assertSessionHasNoErrors()->assertRedirect('/admin/jadwal');
        $jadwal = Jadwal::firstOrFail();
        $this->assertSame(['Senin'], $jadwal->hari);

        $this->put('/admin/jadwal/'.$jadwal->id, array_merge($data, ['tanggal' => '2026-11-17']))->assertSessionHasNoErrors();
        $this->assertSame(['Selasa'], $jadwal->fresh()->hari);
        $this->post('/admin/jadwal', array_merge($data, ['tanggal' => '2026-02-30']))->assertSessionHasErrors('tanggal');
    }

    public function test_admin_cannot_create_users_from_dashboard_or_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertDontSee('Tambah Pengguna');
        $this->get('/admin/pengguna/create')->assertStatus(405);
        $this->post('/admin/pengguna', [])->assertStatus(405);
    }
}
