<?php

namespace Tests\Feature;

use App\Enums\StatusJanjiTemu;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\JanjiTemu;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DokterCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_dokter_dan_jadwal_wajib_login_petugas(): void
    {
        $poli = Poli::factory()->create();

        $this->getJson('/dokters')->assertUnauthorized();
        $this->getJson('/jadwal-dokters')->assertUnauthorized();
        $this->postJson('/dokters', ['nama' => 'dr. Iseng', 'poli_id' => $poli->id])->assertUnauthorized();
        $this->assertDatabaseMissing('dokters', ['nama' => 'dr. Iseng']);

        // Login lewat header HTTP Basic, seperti dari browser.
        $user = User::factory()->create(['email' => 'petugas@klinik.test', 'password' => 'rahasia-uji']);
        $this->getJson('/dokters', ['Authorization' => 'Basic '.base64_encode('petugas@klinik.test:rahasia-uji')])
            ->assertOk();
    }

    public function test_crud_dokter(): void
    {
        $this->actingAs(User::factory()->create());
        $poli = Poli::factory()->create();

        $id = $this->postJson('/dokters', ['nama' => 'dr. Uji', 'poli_id' => $poli->id])
            ->assertCreated()
            ->json('data.id');

        $this->getJson('/dokters')->assertOk()->assertJsonPath('data.0.nama', 'dr. Uji');

        $this->putJson("/dokters/{$id}", ['nama' => 'dr. Uji Baru', 'poli_id' => $poli->id])
            ->assertOk()
            ->assertJsonPath('data.nama', 'dr. Uji Baru');

        $this->deleteJson("/dokters/{$id}")->assertNoContent();
        $this->assertDatabaseMissing('dokters', ['id' => $id]);
    }

    public function test_crud_jadwal_dokter(): void
    {
        $this->actingAs(User::factory()->create());
        $dokter = Dokter::factory()->create();

        $id = $this->postJson('/jadwal-dokters', [
            'dokter_id' => $dokter->id,
            'hari' => 2,
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ])->assertCreated()->assertJsonPath('data.maks_pasien', 30)->json('data.id');

        $this->postJson('/jadwal-dokters', [
            'dokter_id' => $dokter->id,
            'hari' => 2,
            'jam_mulai' => '12:00',
            'jam_selesai' => '08:00',
        ])->assertUnprocessable()->assertJsonValidationErrors('jam_selesai');

        $this->putJson("/jadwal-dokters/{$id}", [
            'dokter_id' => $dokter->id,
            'hari' => 3,
            'jam_mulai' => '13:00',
            'jam_selesai' => '16:00',
            'maks_pasien' => 20,
        ])->assertOk()->assertJsonPath('data.hari', 3);

        $this->assertSame('13:00:00', JadwalDokter::find($id)->jam_mulai);

        $this->deleteJson("/jadwal-dokters/{$id}")->assertNoContent();
    }

    public function test_dokter_dan_jadwal_yang_punya_janji_temu_tidak_bisa_dihapus_atau_dipindah(): void
    {
        $this->actingAs(User::factory()->create());
        $this->travelTo('2026-11-16 06:00:00'); // Senin
        $jadwal = JadwalDokter::factory()->create(); // Senin 08:00 - 12:00

        $janji = JanjiTemu::create([
            'dokter_id' => $jadwal->dokter_id,
            'jadwal_dokter_id' => $jadwal->id,
            'pasien_id' => Pasien::factory()->create()->id,
            'tanggal' => '2026-11-23',
            'jam_mulai' => '08:00',
            'jam_selesai' => '08:15',
            'status' => StatusJanjiTemu::Dijadwalkan,
        ]);

        $this->deleteJson("/dokters/{$jadwal->dokter_id}")->assertUnprocessable();
        $this->deleteJson("/jadwal-dokters/{$jadwal->id}")->assertUnprocessable();

        $ubah = fn (array $override) => $this->putJson("/jadwal-dokters/{$jadwal->id}", array_merge([
            'dokter_id' => $jadwal->dokter_id,
            'hari' => 1,
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'maks_pasien' => 30,
        ], $override));

        $ubah(['hari' => 4])->assertUnprocessable()->assertJsonValidationErrors('hari');
        $ubah(['maks_pasien' => 20])->assertOk(); // Kuota tetap boleh diubah.

        $this->assertModelExists($janji);
        $this->assertSame(1, $jadwal->fresh()->hari);
    }

    public function test_halaman_web_dapat_dibuka(): void
    {
        $this->seed();

        foreach (['/', '/antrean/berjalan', '/janji-temu'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs(User::factory()->create());

        foreach (['/dokters', '/dokters/create', '/jadwal-dokters', '/jadwal-dokters/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
