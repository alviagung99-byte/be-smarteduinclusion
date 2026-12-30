<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\LatihanSoal;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Modul;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PengerjaanLatihanTest extends TestCase
{
    use RefreshDatabase;

    private function seedLatihanContext(): array
    {
        $guruUser = User::factory()->create(['role' => 'guru']);
        $guru = Guru::create([
            'user_id' => $guruUser->id,
            'nip' => '198001012005011001',
            'nama_lengkap' => 'Budi Santoso',
        ]);

        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MTK01',
            'nama_mapel' => 'Matematika',
        ]);

        $modul = Modul::create([
            'guru_id' => $guru->id,
            'kode_mapel' => $mapel->kode_mapel,
            'nama_modul' => 'Modul Penjumlahan',
        ]);

        $materi = Materi::create([
            'modul_id' => $modul->id,
            'judul' => 'Penjumlahan Dasar',
            'urutan' => 1,
            'level' => 'dasar',
        ]);

        // Soal 1: poin 20
        $soal1 = LatihanSoal::create([
            'materi_id' => $materi->id,
            'pertanyaan' => '1 + 1 = ?',
            'urutan' => 1,
            'poin' => 20,
        ]);
        $soal1Benar = $soal1->pilihanJawaban()->create(['teks_pilihan' => '2', 'is_benar' => true]);
        $soal1->pilihanJawaban()->create(['teks_pilihan' => '3', 'is_benar' => false]);
        $soal1->pilihanJawaban()->create(['teks_pilihan' => '4', 'is_benar' => false]);

        // Soal 2: poin 30
        $soal2 = LatihanSoal::create([
            'materi_id' => $materi->id,
            'pertanyaan' => '2 + 2 = ?',
            'urutan' => 2,
            'poin' => 30,
        ]);
        $soal2->pilihanJawaban()->create(['teks_pilihan' => '3', 'is_benar' => false]);
        $soal2Benar = $soal2->pilihanJawaban()->create(['teks_pilihan' => '4', 'is_benar' => true]);
        $soal2Salah = $soal2->pilihanJawaban()->create(['teks_pilihan' => '5', 'is_benar' => false]);

        $siswaUser = User::factory()->create(['role' => 'siswa']);
        $siswa = Siswa::create([
            'user_id' => $siswaUser->id,
            'nis' => '1001',
            'nama_lengkap' => 'Ani',
            'level' => 'dasar',
        ]);

        return compact(
            'guruUser',
            'siswaUser',
            'siswa',
            'materi',
            'soal1',
            'soal1Benar',
            'soal2',
            'soal2Benar',
            'soal2Salah'
        );
    }

    public function test_siswa_mengerjakan_latihan_dan_nilai_dihitung_otomatis(): void
    {
        $ctx = $this->seedLatihanContext();
        Sanctum::actingAs($ctx['siswaUser']);

        // Soal 1 benar (20 poin), Soal 2 salah (0 poin) -> 20 dari 50 -> nilai 40
        $this->postJson('/api/latihan-soal/kerjakan', [
            'materi_id' => $ctx['materi']->id,
            'jawaban' => [
                [
                    'latihan_soal_id' => $ctx['soal1']->id,
                    'pilihan_jawaban_id' => $ctx['soal1Benar']->id,
                ],
                [
                    'latihan_soal_id' => $ctx['soal2']->id,
                    'pilihan_jawaban_id' => $ctx['soal2Salah']->id,
                ],
            ],
        ])
            ->assertCreated()
            ->assertJsonPath('data.jumlah_soal', 2)
            ->assertJsonPath('data.jumlah_benar', 1)
            ->assertJsonPath('data.total_poin', 20)
            ->assertJsonPath('data.maksimal_poin', 50)
            ->assertJsonPath('data.nilai', 40);
    }

    public function test_non_siswa_tidak_dapat_mengerjakan_latihan(): void
    {
        $ctx = $this->seedLatihanContext();
        Sanctum::actingAs($ctx['guruUser']);

        $this->postJson('/api/latihan-soal/kerjakan', [
            'materi_id' => $ctx['materi']->id,
            'jawaban' => [
                [
                    'latihan_soal_id' => $ctx['soal1']->id,
                    'pilihan_jawaban_id' => $ctx['soal1Benar']->id,
                ],
            ],
        ])->assertForbidden();
    }
}
