<?php

namespace Tests\Feature;

use App\Models\AktivitasGamifikasi;
use App\Models\Badge;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\TantanganGamifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GamifikasiTest extends TestCase
{
    use RefreshDatabase;

    private function seedContext(): array
    {
        $guruUser = User::factory()->create(['role' => 'guru']);
        $guru = Guru::create([
            'user_id' => $guruUser->id,
            'nip' => '198001012005011001',
            'nama_lengkap' => 'Budi Santoso',
        ]);

        $siswaUser = User::factory()->create(['role' => 'siswa']);
        $siswa = Siswa::create([
            'user_id' => $siswaUser->id,
            'nis' => '1001',
            'nama_lengkap' => 'Ani',
            'level' => 'dasar',
        ]);

        $aktivitas = AktivitasGamifikasi::create([
            'jenis' => 'counting_adventure',
            'nama' => 'Counting Adventure',
            'tingkat_kesulitan' => 'dasar',
        ]);

        $tantangan1 = TantanganGamifikasi::create([
            'aktivitas_gamifikasi_id' => $aktivitas->id,
            'guru_id' => $guru->id,
            'judul' => 'Hitung Apel 1',
            'tingkat_kesulitan' => 'dasar',
            'data_soal' => ['pertanyaan' => '1 + 1 = ?'],
            'jawaban_benar' => ['hasil' => 2],
            'poin_dasar' => 20,
            'urutan' => 1,
        ]);

        $tantangan2 = TantanganGamifikasi::create([
            'aktivitas_gamifikasi_id' => $aktivitas->id,
            'guru_id' => $guru->id,
            'judul' => 'Hitung Apel 2',
            'tingkat_kesulitan' => 'dasar',
            'data_soal' => ['pertanyaan' => '2 + 2 = ?'],
            'jawaban_benar' => ['hasil' => 4],
            'poin_dasar' => 20,
            'urutan' => 2,
        ]);

        $badge = Badge::create([
            'nama' => 'Pemula Hebat',
            'syarat_jenis' => 'jumlah_selesai',
            'syarat_nilai' => 1,
            'poin_bonus' => 10,
        ]);

        return compact('guruUser', 'siswaUser', 'siswa', 'aktivitas', 'tantangan1', 'tantangan2', 'badge');
    }

    public function test_guru_dapat_mengatur_kesulitan_aktivitas_dan_membuat_tantangan(): void
    {
        $ctx = $this->seedContext();
        Sanctum::actingAs($ctx['guruUser']);

        $this->patchJson('/api/gamifikasi/aktivitas/'.$ctx['aktivitas']->id.'/kesulitan', [
            'tingkat_kesulitan' => 'menengah',
        ])
            ->assertOk()
            ->assertJsonPath('data.tingkat_kesulitan', 'menengah');

        $this->postJson('/api/gamifikasi/tantangan', [
            'aktivitas_gamifikasi_id' => $ctx['aktivitas']->id,
            'judul' => 'Hitung Apel Menengah',
            'tingkat_kesulitan' => 'menengah',
            'data_soal' => ['pertanyaan' => '5 + 5 = ?'],
            'jawaban_benar' => ['hasil' => 10],
            'poin_dasar' => 30,
        ])->assertCreated();
    }

    public function test_siswa_bermain_dapat_poin_badge_dan_level_naik_otomatis(): void
    {
        $ctx = $this->seedContext();
        Sanctum::actingAs($ctx['siswaUser']);

        // Permainan 1: lulus skor 100 -> dapat 20 poin + bonus badge 10 = 30 poin
        $this->postJson('/api/gamifikasi/tantangan/'.$ctx['tantangan1']->id.'/kerjakan', [
            'jawaban' => ['hasil' => 2],
            'durasi_detik' => 15,
        ])
            ->assertCreated()
            ->assertJsonPath('data.riwayat.skor', 100)
            ->assertJsonPath('data.riwayat.is_lulus', true)
            ->assertJsonPath('data.total_poin_siswa', 30)
            ->assertJsonCount(1, 'data.badge_baru')
            ->assertJsonPath('data.progres.level_saat_ini', 'dasar');

        // Permainan 2: lulus skor 100 -> jumlah_berhasil jadi 2 -> level naik otomatis ke menengah!
        $this->postJson('/api/gamifikasi/tantangan/'.$ctx['tantangan2']->id.'/kerjakan', [
            'jawaban' => ['hasil' => 4],
        ])
            ->assertCreated()
            ->assertJsonPath('data.progres.level_saat_ini', 'menengah')
            ->assertJsonPath('data.total_poin_siswa', 50);

        $this->getJson('/api/gamifikasi/ringkasan')
            ->assertOk()
            ->assertJsonPath('data.siswa.total_poin_gamifikasi', 50);
    }

    public function test_non_guru_tidak_boleh_membuat_aktivitas_atau_badge(): void
    {
        $ctx = $this->seedContext();
        Sanctum::actingAs($ctx['siswaUser']);

        $this->postJson('/api/gamifikasi/aktivitas', [
            'jenis' => 'word_builder',
            'nama' => 'Word Builder',
        ])->assertForbidden();

        $this->postJson('/api/gamifikasi/badge', [
            'nama' => 'Badge Curang',
            'syarat_jenis' => 'total_poin',
            'syarat_nilai' => 1,
        ])->assertForbidden();
    }
}
