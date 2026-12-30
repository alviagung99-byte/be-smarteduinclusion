<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\LatihanSoal;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Modul;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LatihanSoalTest extends TestCase
{
    use RefreshDatabase;

    private function seedMateriContext(): array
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

        return compact('guruUser', 'guru', 'modul', 'materi');
    }

    public function test_guru_dapat_membuat_latihan_soal_dengan_3_atau_4_pilihan(): void
    {
        $ctx = $this->seedMateriContext();
        Sanctum::actingAs($ctx['guruUser']);

        $this->postJson('/api/latihan-soal', [
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Berapa hasil dari 1 + 1?',
            'urutan' => 1,
            'pilihan_jawaban' => [
                ['teks_pilihan' => '1', 'is_benar' => false],
                ['teks_pilihan' => '2', 'is_benar' => true],
                ['teks_pilihan' => '3', 'is_benar' => false],
            ],
        ])
            ->assertCreated()
            ->assertJsonPath('data.pertanyaan', 'Berapa hasil dari 1 + 1?')
            ->assertJsonCount(3, 'data.pilihan_jawaban');
    }

    public function test_validasi_gagal_jika_pilihan_kurang_dari_3_atau_lebih_dari_4(): void
    {
        $ctx = $this->seedMateriContext();
        Sanctum::actingAs($ctx['guruUser']);

        // Kurang dari 3 pilihan
        $this->postJson('/api/latihan-soal', [
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Soal 2 pilihan?',
            'pilihan_jawaban' => [
                ['teks_pilihan' => 'A', 'is_benar' => true],
                ['teks_pilihan' => 'B', 'is_benar' => false],
            ],
        ])->assertStatus(422);

        // Lebih dari 4 pilihan
        $this->postJson('/api/latihan-soal', [
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Soal 5 pilihan?',
            'pilihan_jawaban' => [
                ['teks_pilihan' => 'A', 'is_benar' => true],
                ['teks_pilihan' => 'B', 'is_benar' => false],
                ['teks_pilihan' => 'C', 'is_benar' => false],
                ['teks_pilihan' => 'D', 'is_benar' => false],
                ['teks_pilihan' => 'E', 'is_benar' => false],
            ],
        ])->assertStatus(422);
    }

    public function test_validasi_gagal_jika_jawaban_benar_bukan_tepat_satu(): void
    {
        $ctx = $this->seedMateriContext();
        Sanctum::actingAs($ctx['guruUser']);

        // Tidak ada jawaban benar
        $this->postJson('/api/latihan-soal', [
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Soal tanpa kunci?',
            'pilihan_jawaban' => [
                ['teks_pilihan' => 'A', 'is_benar' => false],
                ['teks_pilihan' => 'B', 'is_benar' => false],
                ['teks_pilihan' => 'C', 'is_benar' => false],
            ],
        ])->assertStatus(422);

        // Lebih dari satu jawaban benar
        $this->postJson('/api/latihan-soal', [
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Soal dua kunci?',
            'pilihan_jawaban' => [
                ['teks_pilihan' => 'A', 'is_benar' => true],
                ['teks_pilihan' => 'B', 'is_benar' => true],
                ['teks_pilihan' => 'C', 'is_benar' => false],
            ],
        ])->assertStatus(422);
    }

    public function test_guru_dapat_mengubah_dan_menghapus_latihan_soal(): void
    {
        $ctx = $this->seedMateriContext();
        Sanctum::actingAs($ctx['guruUser']);

        $soal = LatihanSoal::create([
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Soal lama',
            'urutan' => 1,
        ]);
        $soal->pilihanJawaban()->createMany([
            ['teks_pilihan' => 'A', 'is_benar' => true],
            ['teks_pilihan' => 'B', 'is_benar' => false],
            ['teks_pilihan' => 'C', 'is_benar' => false],
        ]);

        $this->putJson('/api/latihan-soal/'.$soal->id, [
            'pertanyaan' => 'Soal baru',
            'pilihan_jawaban' => [
                ['teks_pilihan' => '1', 'is_benar' => false],
                ['teks_pilihan' => '2', 'is_benar' => false],
                ['teks_pilihan' => '3', 'is_benar' => true],
                ['teks_pilihan' => '4', 'is_benar' => false],
            ],
        ])
            ->assertOk()
            ->assertJsonPath('data.pertanyaan', 'Soal baru')
            ->assertJsonCount(4, 'data.pilihan_jawaban');

        $this->deleteJson('/api/latihan-soal/'.$soal->id)
            ->assertOk();

        $this->assertDatabaseMissing('latihan_soal', ['id' => $soal->id]);
    }

    public function test_non_guru_tidak_dapat_mengelola_latihan_soal(): void
    {
        $ctx = $this->seedMateriContext();
        $siswaUser = User::factory()->create(['role' => 'siswa']);
        Sanctum::actingAs($siswaUser);

        $this->postJson('/api/latihan-soal', [
            'materi_id' => $ctx['materi']->id,
            'pertanyaan' => 'Coba buat soal',
            'pilihan_jawaban' => [
                ['teks_pilihan' => 'A', 'is_benar' => true],
                ['teks_pilihan' => 'B', 'is_benar' => false],
                ['teks_pilihan' => 'C', 'is_benar' => false],
            ],
        ])->assertForbidden();
    }
}
