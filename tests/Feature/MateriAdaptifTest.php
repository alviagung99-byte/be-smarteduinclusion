<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Modul;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MateriAdaptifTest extends TestCase
{
    use RefreshDatabase;

    private function seedAcademicContext(): array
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

        $modulA = Modul::create([
            'guru_id' => $guru->id,
            'kode_mapel' => $mapel->kode_mapel,
            'nama_modul' => 'Modul Penjumlahan',
        ]);

        $modulB = Modul::create([
            'guru_id' => $guru->id,
            'kode_mapel' => $mapel->kode_mapel,
            'nama_modul' => 'Modul Pengurangan',
        ]);

        $materiDasarA = Materi::create([
            'modul_id' => $modulA->id,
            'judul' => 'Penjumlahan Dasar',
            'urutan' => 1,
            'level' => 'dasar',
        ]);

        $materiMenengahA = Materi::create([
            'modul_id' => $modulA->id,
            'judul' => 'Penjumlahan Menengah',
            'urutan' => 2,
            'level' => 'menengah',
        ]);

        $materiLanjutA = Materi::create([
            'modul_id' => $modulA->id,
            'judul' => 'Penjumlahan Lanjut',
            'urutan' => 3,
            'level' => 'lanjut',
        ]);

        $materiDasarB = Materi::create([
            'modul_id' => $modulB->id,
            'judul' => 'Pengurangan Dasar',
            'urutan' => 1,
            'level' => 'dasar',
        ]);

        return compact(
            'guruUser',
            'modulA',
            'modulB',
            'materiDasarA',
            'materiMenengahA',
            'materiLanjutA',
            'materiDasarB'
        );
    }

    private function createSiswa(?string $level = null, ?OrangTua $orangTua = null, string $nis = '1001'): array
    {
        $user = User::factory()->create(['role' => 'siswa']);
        $siswa = Siswa::create([
            'user_id' => $user->id,
            'orang_tua_id' => $orangTua?->id,
            'nis' => $nis,
            'nama_lengkap' => 'Siswa '.$nis,
            'kelas' => '5A',
            'level' => $level,
        ]);

        return [$user, $siswa];
    }

    public function test_siswa_tanpa_level_diarahkan_ke_materi_level_dasar(): void
    {
        $ctx = $this->seedAcademicContext();
        [$siswaUser] = $this->createSiswa(null);

        Sanctum::actingAs($siswaUser);

        $this->getJson('/api/materi/adaptif?modul_id='.$ctx['modulA']->id)
            ->assertOk()
            ->assertJsonPath('level_siswa', null)
            ->assertJsonPath('level_digunakan', 'dasar')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ctx['materiDasarA']->id);
    }

    public function test_siswa_dengan_level_menengah_mendapat_materi_menengah(): void
    {
        $ctx = $this->seedAcademicContext();
        [$siswaUser] = $this->createSiswa('menengah');

        Sanctum::actingAs($siswaUser);

        $this->getJson('/api/materi/adaptif?modul_id='.$ctx['modulA']->id)
            ->assertOk()
            ->assertJsonPath('level_siswa', 'menengah')
            ->assertJsonPath('level_digunakan', 'menengah')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ctx['materiMenengahA']->id);
    }

    public function test_fallback_ke_dasar_jika_modul_belum_punya_materi_level_siswa(): void
    {
        $ctx = $this->seedAcademicContext();
        [$siswaUser] = $this->createSiswa('lanjut');

        Sanctum::actingAs($siswaUser);

        $this->getJson('/api/materi/adaptif?modul_id='.$ctx['modulB']->id)
            ->assertOk()
            ->assertJsonPath('level_siswa', 'lanjut')
            ->assertJsonPath('level_digunakan', 'dasar')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ctx['materiDasarB']->id);
    }

    public function test_siswa_tidak_boleh_melihat_materi_adaptif_siswa_lain(): void
    {
        $this->seedAcademicContext();
        [$siswaAUser] = $this->createSiswa('dasar', null, '1001');
        [, $siswaB] = $this->createSiswa('lanjut', null, '1002');

        Sanctum::actingAs($siswaAUser);

        $this->getJson('/api/materi/adaptif?siswa_id='.$siswaB->id)
            ->assertForbidden();
    }

    public function test_orang_tua_hanya_boleh_melihat_materi_adaptif_anak_sendiri(): void
    {
        $ctx = $this->seedAcademicContext();

        $ortuUser = User::factory()->create(['role' => 'orang_tua']);
        $ortu = OrangTua::create([
            'user_id' => $ortuUser->id,
            'nama_lengkap' => 'Orang Tua A',
        ]);

        [, $anakSendiri] = $this->createSiswa('lanjut', $ortu, '1001');
        [, $anakLain] = $this->createSiswa('menengah', null, '1002');

        Sanctum::actingAs($ortuUser);

        $this->getJson('/api/materi/adaptif?siswa_id='.$anakSendiri->id.'&modul_id='.$ctx['modulA']->id)
            ->assertOk()
            ->assertJsonPath('level_digunakan', 'lanjut')
            ->assertJsonPath('data.0.id', $ctx['materiLanjutA']->id);

        $this->getJson('/api/materi/adaptif?siswa_id='.$anakLain->id)
            ->assertForbidden();
    }

    public function test_guru_dapat_mengubah_level_siswa_dan_cek_materi_adaptif(): void
    {
        $ctx = $this->seedAcademicContext();
        [, $siswa] = $this->createSiswa(null);

        Sanctum::actingAs($ctx['guruUser']);

        $this->getJson('/api/materi/adaptif')
            ->assertStatus(422);

        $this->patchJson('/api/siswa/'.$siswa->id.'/level', ['level' => 'menengah'])
            ->assertOk()
            ->assertJsonPath('data.level', 'menengah');

        $this->getJson('/api/materi/adaptif?siswa_id='.$siswa->id.'&modul_id='.$ctx['modulA']->id)
            ->assertOk()
            ->assertJsonPath('level_digunakan', 'menengah')
            ->assertJsonPath('data.0.id', $ctx['materiMenengahA']->id);

        $this->patchJson('/api/siswa/'.$siswa->id.'/level', ['level' => null])
            ->assertOk()
            ->assertJsonPath('data.level', null);

        $this->getJson('/api/materi/adaptif?siswa_id='.$siswa->id.'&modul_id='.$ctx['modulA']->id)
            ->assertOk()
            ->assertJsonPath('level_digunakan', 'dasar')
            ->assertJsonPath('data.0.id', $ctx['materiDasarA']->id);
    }

    public function test_non_guru_tidak_boleh_mengubah_level_siswa(): void
    {
        $this->seedAcademicContext();
        [$siswaUser, $siswa] = $this->createSiswa('dasar');

        Sanctum::actingAs($siswaUser);

        $this->patchJson('/api/siswa/'.$siswa->id.'/level', ['level' => 'lanjut'])
            ->assertForbidden();
    }

    public function test_crud_materi_mendukung_field_level_dan_filter_level(): void
    {
        $ctx = $this->seedAcademicContext();
        Sanctum::actingAs($ctx['guruUser']);

        $this->postJson('/api/materi', [
            'modul_id' => $ctx['modulA']->id,
            'judul' => 'Materi Default Dasar',
            'urutan' => 4,
        ])
            ->assertCreated()
            ->assertJsonPath('data.level', 'dasar');

        $this->postJson('/api/materi', [
            'modul_id' => $ctx['modulA']->id,
            'judul' => 'Materi Invalid',
            'level' => 'expert',
        ])->assertStatus(422);

        $this->getJson('/api/materi?modul_id='.$ctx['modulA']->id.'&level=menengah')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ctx['materiMenengahA']->id);
    }
}
