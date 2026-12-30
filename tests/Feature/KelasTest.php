<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KelasTest extends TestCase
{
    use RefreshDatabase;

    private function createStaffTu(): User
    {
        return User::factory()->create(['role' => 'staff_tu']);
    }

    private function createGuru(string $nip = '198001012005011001'): array
    {
        $user = User::factory()->create(['role' => 'guru']);
        $guru = Guru::create([
            'user_id' => $user->id,
            'nip' => $nip,
            'nama_lengkap' => 'Guru '.$nip,
        ]);

        return [$user, $guru];
    }

    private function createSiswa(string $nis = '1001'): array
    {
        $user = User::factory()->create(['role' => 'siswa']);
        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'nama_lengkap' => 'Siswa '.$nis,
        ]);

        return [$user, $siswa];
    }

    public function test_staff_tu_dapat_crud_kelas(): void
    {
        $staff = $this->createStaffTu();
        [, $guru] = $this->createGuru();

        Sanctum::actingAs($staff);

        // Create
        $create = $this->postJson('/api/kelas', [
            'nama_kelas' => '7A',
            'tingkat' => '7',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => $guru->id,
            'deskripsi' => 'Kelas inklusi 7A',
        ]);

        $create->assertCreated()
            ->assertJsonPath('data.nama_kelas', '7A')
            ->assertJsonPath('data.wali_kelas.id', $guru->id);

        $kelasId = $create->json('data.id');

        // Nama kelas duplikat ditolak
        $this->postJson('/api/kelas', [
            'nama_kelas' => '7A',
        ])->assertStatus(422);

        // Index & filter
        $this->getJson('/api/kelas?tingkat=7&tahun_ajaran=2026/2027')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.siswa_count', 0);

        // Show
        $this->getJson('/api/kelas/'.$kelasId)
            ->assertOk()
            ->assertJsonPath('data.nama_kelas', '7A');

        // Update
        $this->putJson('/api/kelas/'.$kelasId, [
            'nama_kelas' => '7A-Baru',
            'tingkat' => '7',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama_kelas', '7A-Baru');

        // Delete
        $this->deleteJson('/api/kelas/'.$kelasId)->assertOk();
        $this->assertDatabaseMissing('kelas', ['id' => $kelasId]);
    }

    public function test_staff_tu_dapat_menambah_dan_mengeluarkan_siswa_dari_kelas(): void
    {
        $staff = $this->createStaffTu();
        [, $siswa] = $this->createSiswa();

        $kelas = Kelas::create([
            'nama_kelas' => '8A',
            'tingkat' => '8',
            'tahun_ajaran' => '2026/2027',
        ]);

        Sanctum::actingAs($staff);

        // Tambah siswa
        $this->postJson('/api/kelas/'.$kelas->id.'/siswa', [
            'siswa_id' => $siswa->id,
        ])
            ->assertOk()
            ->assertJsonPath('data.kelas_id', $kelas->id)
            ->assertJsonPath('data.kelas', '8A');

        // Ganti nama kelas -> kolom teks kelas di siswa ikut berubah
        $this->patchJson('/api/kelas/'.$kelas->id, [
            'nama_kelas' => '8A-Inklusi',
        ])->assertOk();

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'kelas' => '8A-Inklusi',
        ]);

        // Detail kelas menampilkan daftar siswa
        $this->getJson('/api/kelas/'.$kelas->id)
            ->assertOk()
            ->assertJsonCount(1, 'data.siswa')
            ->assertJsonPath('data.siswa.0.id', $siswa->id);

        // Keluarkan siswa
        $this->deleteJson('/api/kelas/'.$kelas->id.'/siswa/'.$siswa->id)->assertOk();

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'kelas_id' => null,
            'kelas' => null,
        ]);

        // Keluarkan lagi -> 404
        $this->deleteJson('/api/kelas/'.$kelas->id.'/siswa/'.$siswa->id)->assertNotFound();
    }

    public function test_non_staff_tu_hanya_bisa_melihat_kelas(): void
    {
        [$guruUser] = $this->createGuru();
        [, $siswa] = $this->createSiswa();

        $kelas = Kelas::create([
            'nama_kelas' => '9A',
            'tingkat' => '9',
        ]);

        Sanctum::actingAs($guruUser);

        $this->getJson('/api/kelas')->assertOk();
        $this->getJson('/api/kelas/'.$kelas->id)->assertOk();

        $this->postJson('/api/kelas', ['nama_kelas' => '9B'])->assertForbidden();
        $this->putJson('/api/kelas/'.$kelas->id, ['nama_kelas' => '9A-X'])->assertForbidden();
        $this->deleteJson('/api/kelas/'.$kelas->id)->assertForbidden();
        $this->postJson('/api/kelas/'.$kelas->id.'/siswa', ['siswa_id' => $siswa->id])->assertForbidden();
        $this->deleteJson('/api/kelas/'.$kelas->id.'/siswa/'.$siswa->id)->assertForbidden();
    }

    public function test_hapus_kelas_mengosongkan_kelas_pada_siswa(): void
    {
        $staff = $this->createStaffTu();
        [, $siswa] = $this->createSiswa();

        $kelas = Kelas::create(['nama_kelas' => '7B']);
        $siswa->update([
            'kelas_id' => $kelas->id,
            'kelas' => $kelas->nama_kelas,
        ]);

        Sanctum::actingAs($staff);

        $this->deleteJson('/api/kelas/'.$kelas->id)->assertOk();

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'kelas_id' => null,
            'kelas' => null,
        ]);
    }
}
