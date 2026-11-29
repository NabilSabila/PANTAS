<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_can_open_integrated_pages_and_other_roles_are_forbidden(): void
    {
        $wilayah = Wilayah::firstOrCreate(['nama' => 'Tegalsari'], ['lat' => -7.27, 'lng' => 112.74, 'aktif' => true]);
        $petugas = User::factory()->create(['role' => 'petugas', 'wilayah_id' => $wilayah->id]);
        $petugas->areaTugas()->attach($wilayah);
        $paths = ['beranda', 'rute', 'rute/skema', 'laporan', 'edukasi', 'profil', 'profil/edit', 'pengaturan/notifikasi', 'pengaturan/privasi', 'pengaturan/bantuan'];

        $this->actingAs($petugas);
        foreach ($paths as $path) {
            $this->get('/petugas/'.$path)->assertOk();
        }

        $warga = User::factory()->create(['role' => 'warga', 'wilayah_id' => $wilayah->id]);
        $this->actingAs($warga)->get('/petugas/laporan')->assertForbidden();
    }
}
