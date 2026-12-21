<?php

namespace Tests\Feature;

use App\Enums\StatusAntrean;
use App\Models\Antrean;
use App\Models\Poli;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResetAntreanEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_tanpa_token_atau_token_salah_ditolak(): void
    {
        config(['antrisehat.reset_token' => 'rahasia-uji']);

        $this->postJson('/antrean/reset')->assertStatus(401);
        $this->postJson('/antrean/reset', [], ['X-Reset-Token' => 'salah'])->assertStatus(401);
    }

    public function test_reset_dengan_token_benar_menandai_antrean_lama_kedaluwarsa(): void
    {
        config(['antrisehat.reset_token' => 'rahasia-uji']);
        $this->travelTo('2026-11-17 00:00:05');
        $poli = Poli::factory()->create();

        $lama = Antrean::create([
            'poli_id' => $poli->id,
            'tanggal' => '2026-11-16',
            'nomor' => 1,
            'status' => StatusAntrean::Menunggu,
        ]);

        $this->postJson('/antrean/reset', [], ['X-Reset-Token' => 'rahasia-uji'])
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->assertSame(StatusAntrean::Kedaluwarsa, $lama->fresh()->status);

        // Setelah reset, tampilan antrean berjalan hari ini kosong.
        $this->getJson('/antrean/berjalan')
            ->assertOk()
            ->assertJsonPath('data.0.nomor_dipanggil', null)
            ->assertJsonPath('data.0.nomor_berikutnya', null)
            ->assertJsonPath('data.0.jumlah_menunggu', 0)
            ->assertJsonPath('data.0.total_hari_ini', 0);

        // Nomor antrean pertama hari ini mulai lagi dari 1.
        $this->postJson('/antrean', ['poli_id' => $poli->id])
            ->assertCreated()
            ->assertJsonPath('data.nomor', 1);
    }
}
