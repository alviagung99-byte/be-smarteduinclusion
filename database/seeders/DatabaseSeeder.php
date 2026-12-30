<?php

namespace Database\Seeders;

use App\Models\AktivitasGamifikasi;
use App\Models\Badge;
use App\Models\DetailPesan;
use App\Models\Guru;
use App\Models\HasilLatihan;
use App\Models\JawabanSiswa;
use App\Models\Kelas;
use App\Models\LatihanSoal;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Modul;
use App\Models\OrangTua;
use App\Models\Pesan;
use App\Models\Siswa;
use App\Models\StaffTu;
use App\Models\TantanganGamifikasi;
use App\Models\User;
use App\Services\GamifikasiService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. STAFF TU
        $staffUser = User::firstOrCreate(
            ['email' => 'stafftu@smartedu.test'],
            ['name' => 'Rina Kartika', 'role' => 'staff_tu', 'password' => $password]
        );
        StaffTu::firstOrCreate(
            ['user_id' => $staffUser->id],
            [
                'nip' => '198501012010012001',
                'nama_lengkap' => 'Rina Kartika',
                'jabatan' => 'Admin Tata Usaha',
                'no_telepon' => '081234567801',
                'alamat' => 'Jl. Pendidikan No. 1, Bandung',
            ]
        );

        // 2. GURU
        $guruUser1 = User::firstOrCreate(
            ['email' => 'guru1@smartedu.test'],
            ['name' => 'Budi Santoso', 'role' => 'guru', 'password' => $password]
        );
        $guru1 = Guru::firstOrCreate(
            ['user_id' => $guruUser1->id],
            [
                'nip' => '198003152005011001',
                'nama_lengkap' => 'Budi Santoso, S.Pd',
                'no_telepon' => '081234567802',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
            ]
        );

        $guruUser2 = User::firstOrCreate(
            ['email' => 'guru2@smartedu.test'],
            ['name' => 'Siti Aminah', 'role' => 'guru', 'password' => $password]
        );
        $guru2 = Guru::firstOrCreate(
            ['user_id' => $guruUser2->id],
            [
                'nip' => '198407202008012002',
                'nama_lengkap' => 'Siti Aminah, S.Pd',
                'no_telepon' => '081234567803',
                'alamat' => 'Jl. Melati No. 5, Bandung',
            ]
        );

        // 3. ORANG TUA
        $ortuUser1 = User::firstOrCreate(
            ['email' => 'ortu1@smartedu.test'],
            ['name' => 'Ahmad Wijaya', 'role' => 'orang_tua', 'password' => $password]
        );
        $ortu1 = OrangTua::firstOrCreate(
            ['user_id' => $ortuUser1->id],
            [
                'nama_lengkap' => 'Ahmad Wijaya',
                'no_telepon' => '081234567804',
                'alamat' => 'Jl. Anggrek No. 12, Bandung',
                'pekerjaan' => 'Wiraswasta',
            ]
        );

        $ortuUser2 = User::firstOrCreate(
            ['email' => 'ortu2@smartedu.test'],
            ['name' => 'Dewi Lestari', 'role' => 'orang_tua', 'password' => $password]
        );
        $ortu2 = OrangTua::firstOrCreate(
            ['user_id' => $ortuUser2->id],
            [
                'nama_lengkap' => 'Dewi Lestari',
                'no_telepon' => '081234567805',
                'alamat' => 'Jl. Kenanga No. 8, Bandung',
                'pekerjaan' => 'Pegawai Swasta',
            ]
        );

        // 4. KELAS
        $kelas1A = Kelas::firstOrCreate(
            ['nama_kelas' => '1A Inklusi'],
            [
                'tingkat' => '1',
                'tahun_ajaran' => '2026/2027',
                'wali_kelas_id' => $guru1->id,
                'deskripsi' => 'Kelas 1 program pendidikan inklusi',
            ]
        );

        $kelas2A = Kelas::firstOrCreate(
            ['nama_kelas' => '2A Inklusi'],
            [
                'tingkat' => '2',
                'tahun_ajaran' => '2026/2027',
                'wali_kelas_id' => $guru2->id,
                'deskripsi' => 'Kelas 2 program pendidikan inklusi',
            ]
        );

        // 5. SISWA
        $siswaUser1 = User::firstOrCreate(
            ['email' => 'siswa1@smartedu.test'],
            ['name' => 'Ani Wijaya', 'role' => 'siswa', 'password' => $password]
        );
        $siswa1 = Siswa::firstOrCreate(
            ['user_id' => $siswaUser1->id],
            [
                'orang_tua_id' => $ortu1->id,
                'kelas_id' => $kelas1A->id,
                'nis' => '2026001',
                'nama_lengkap' => 'Ani Wijaya',
                'level' => 'dasar',
                'tanggal_lahir' => '2018-05-12',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Anggrek No. 12, Bandung',
            ]
        );

        $siswaUser2 = User::firstOrCreate(
            ['email' => 'siswa2@smartedu.test'],
            ['name' => 'Bima Pratama', 'role' => 'siswa', 'password' => $password]
        );
        Siswa::firstOrCreate(
            ['user_id' => $siswaUser2->id],
            [
                'orang_tua_id' => $ortu2->id,
                'kelas_id' => $kelas1A->id,
                'nis' => '2026002',
                'nama_lengkap' => 'Bima Pratama',
                'level' => 'menengah',
                'tanggal_lahir' => '2018-09-20',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Kenanga No. 8, Bandung',
            ]
        );

        $siswaUser3 = User::firstOrCreate(
            ['email' => 'siswa3@smartedu.test'],
            ['name' => 'Citra Kirana', 'role' => 'siswa', 'password' => $password]
        );
        Siswa::firstOrCreate(
            ['user_id' => $siswaUser3->id],
            [
                'orang_tua_id' => $ortu2->id,
                'kelas_id' => $kelas2A->id,
                'nis' => '2026003',
                'nama_lengkap' => 'Citra Kirana',
                'level' => 'lanjut',
                'tanggal_lahir' => '2017-11-03',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Kenanga No. 8, Bandung',
            ]
        );

        // 6. MATA PELAJARAN
        $mapelMtk = MataPelajaran::firstOrCreate(
            ['kode_mapel' => 'MTK01'],
            ['nama_mapel' => 'Matematika Dasar']
        );

        $mapelBind = MataPelajaran::firstOrCreate(
            ['kode_mapel' => 'BIND01'],
            ['nama_mapel' => 'Bahasa Indonesia']
        );

        // 7. MODUL
        $modulMtk = Modul::firstOrCreate(
            ['nama_modul' => 'Mengenal Angka & Penjumlahan', 'guru_id' => $guru1->id],
            [
                'kode_mapel' => $mapelMtk->kode_mapel,
                'deskripsi' => 'Modul belajar berhitung sederhana dengan gambar dan contoh konkret.',
            ]
        );

        $modulBind = Modul::firstOrCreate(
            ['nama_modul' => 'Membaca Kata Sederhana', 'guru_id' => $guru2->id],
            [
                'kode_mapel' => $mapelBind->kode_mapel,
                'deskripsi' => 'Modul pengenalan huruf vokal dan kata benda sehari-hari.',
            ]
        );

        // 8. MATERI
        $materiDasar = Materi::firstOrCreate(
            ['modul_id' => $modulMtk->id, 'judul' => 'Penjumlahan 1 sampai 5'],
            [
                'deskripsi' => 'Belajar menjumlahkan benda sederhana 1 sampai 5.',
                'konten' => 'Contoh: 1 apel ditambah 2 apel sama dengan 3 apel.',
                'urutan' => 1,
                'level' => 'dasar',
            ]
        );

        Materi::firstOrCreate(
            ['modul_id' => $modulMtk->id, 'judul' => 'Penjumlahan 6 sampai 10'],
            [
                'deskripsi' => 'Belajar menjumlahkan bilangan sampai 10.',
                'konten' => 'Contoh: 4 bola ditambah 3 bola sama dengan 7 bola.',
                'urutan' => 2,
                'level' => 'menengah',
            ]
        );

        Materi::firstOrCreate(
            ['modul_id' => $modulMtk->id, 'judul' => 'Penjumlahan Puluhan Sederhana'],
            [
                'deskripsi' => 'Belajar menjumlahkan bilangan 10 sampai 20.',
                'konten' => 'Contoh: 10 + 5 = 15.',
                'urutan' => 3,
                'level' => 'lanjut',
            ]
        );

        $materiBind = Materi::firstOrCreate(
            ['modul_id' => $modulBind->id, 'judul' => 'Mengenal Huruf Vokal'],
            [
                'deskripsi' => 'Mengenal huruf A, I, U, E, O dengan mudah.',
                'konten' => 'Huruf vokal terdiri dari A, I, U, E, dan O.',
                'urutan' => 1,
                'level' => 'dasar',
            ]
        );

        // 9. LATIHAN SOAL & PILIHAN JAWABAN (3-4 OPSI + POIN PASTI)
        if ($materiDasar->latihanSoal()->count() === 0) {
            $soal1 = LatihanSoal::create([
                'materi_id' => $materiDasar->id,
                'pertanyaan' => 'Berapa hasil dari 1 + 2?',
                'urutan' => 1,
                'poin' => 50,
            ]);
            $soal1->pilihanJawaban()->createMany([
                ['teks_pilihan' => '2', 'is_benar' => false],
                ['teks_pilihan' => '3', 'is_benar' => true],
                ['teks_pilihan' => '4', 'is_benar' => false],
            ]);

            $soal2 = LatihanSoal::create([
                'materi_id' => $materiDasar->id,
                'pertanyaan' => 'Berapa hasil dari 2 + 2?',
                'urutan' => 2,
                'poin' => 50,
            ]);
            $soal2->pilihanJawaban()->createMany([
                ['teks_pilihan' => '3', 'is_benar' => false],
                ['teks_pilihan' => '4', 'is_benar' => true],
                ['teks_pilihan' => '5', 'is_benar' => false],
                ['teks_pilihan' => '6', 'is_benar' => false],
            ]);

            // 10. CONTOH HASIL LATIHAN & JAWABAN SISWA
            $pilihan1Benar = $soal1->pilihanJawaban()->where('is_benar', true)->first();
            $pilihan2Salah = $soal2->pilihanJawaban()->where('is_benar', false)->first();

            $hasil = HasilLatihan::create([
                'siswa_id' => $siswa1->id,
                'materi_id' => $materiDasar->id,
                'jumlah_soal' => 2,
                'jumlah_benar' => 1,
                'total_poin' => 50,
                'maksimal_poin' => 100,
                'nilai' => 50,
            ]);

            JawabanSiswa::create([
                'hasil_latihan_id' => $hasil->id,
                'latihan_soal_id' => $soal1->id,
                'pilihan_jawaban_id' => $pilihan1Benar->id,
                'is_benar' => true,
                'poin_didapat' => 50,
            ]);

            JawabanSiswa::create([
                'hasil_latihan_id' => $hasil->id,
                'latihan_soal_id' => $soal2->id,
                'pilihan_jawaban_id' => $pilihan2Salah->id,
                'is_benar' => false,
                'poin_didapat' => 0,
            ]);
        }

        if ($materiBind->latihanSoal()->count() === 0) {
            $soalBind = LatihanSoal::create([
                'materi_id' => $materiBind->id,
                'pertanyaan' => 'Manakah yang termasuk huruf vokal?',
                'urutan' => 1,
                'poin' => 100,
            ]);
            $soalBind->pilihanJawaban()->createMany([
                ['teks_pilihan' => 'A', 'is_benar' => true],
                ['teks_pilihan' => 'B', 'is_benar' => false],
                ['teks_pilihan' => 'C', 'is_benar' => false],
            ]);
        }

        // 11. PESAN & DETAIL PESAN (ORANG TUA & GURU)
        $pesan = Pesan::firstOrCreate([
            'orang_tua_user_id' => $ortuUser1->id,
            'guru_user_id' => $guruUser1->id,
            'siswa_id' => $siswa1->id,
        ]);

        if ($pesan->detailPesan()->count() === 0) {
            DetailPesan::create([
                'pesan_id' => $pesan->id,
                'pengirim_id' => $ortuUser1->id,
                'isi_pesan' => 'Selamat pagi Pak Budi, bagaimana perkembangan belajar Ani hari ini?',
                'sudah_dibaca' => true,
            ]);

            DetailPesan::create([
                'pesan_id' => $pesan->id,
                'pengirim_id' => $guruUser1->id,
                'isi_pesan' => 'Selamat pagi Pak Ahmad, Ani sudah mulai lancar berhitung penjumlahan 1 sampai 5.',
                'sudah_dibaca' => false,
            ]);
        }

        // 12. GAMIFIKASI: 6 AKTIVITAS, TANTANGAN, BADGE & PROGRES
        $daftarAktivitas = [
            [
                'jenis' => 'matching_mission',
                'nama' => 'Matching Mission',
                'deskripsi' => 'Mencocokkan gambar, huruf, angka, atau objek.',
                'tingkat_kesulitan' => 'dasar',
                'judul' => 'Cocokkan Buah dan Warna',
                'instruksi' => 'Pasangkan nama buah dengan warnanya yang tepat.',
                'data_soal' => [
                    'kiri' => ['apel', 'pisang'],
                    'kanan' => ['merah', 'kuning', 'biru'],
                ],
                'jawaban_benar' => ['apel' => 'merah', 'pisang' => 'kuning'],
            ],
            [
                'jenis' => 'counting_adventure',
                'nama' => 'Counting Adventure',
                'deskripsi' => 'Menghitung objek dan menyelesaikan penjumlahan sederhana.',
                'tingkat_kesulitan' => 'dasar',
                'judul' => 'Hitung Apel di Keranjang',
                'instruksi' => 'Hitung jumlah 2 apel + 3 apel.',
                'data_soal' => [
                    'pertanyaan' => '2 + 3 = ?',
                    'opsi' => [4, 5, 6],
                ],
                'jawaban_benar' => ['hasil' => 5],
            ],
            [
                'jenis' => 'word_builder',
                'nama' => 'Word Builder',
                'deskripsi' => 'Mengenali huruf dan menyusun kata atau kalimat.',
                'tingkat_kesulitan' => 'dasar',
                'judul' => 'Susun Kata BUKU',
                'instruksi' => 'Susun huruf acak menjadi kata BUKU.',
                'data_soal' => [
                    'huruf_acak' => ['U', 'B', 'K', 'U'],
                ],
                'jawaban_benar' => ['kata' => 'BUKU'],
            ],
            [
                'jenis' => 'story_sequence',
                'nama' => 'Story Sequence',
                'deskripsi' => 'Menyusun gambar berdasarkan urutan cerita.',
                'tingkat_kesulitan' => 'dasar',
                'judul' => 'Urutan Kegiatan Pagi',
                'instruksi' => 'Urutkan kegiatan pagi dari awal sampai akhir.',
                'data_soal' => [
                    'kartu' => ['sarapan', 'bangun', 'mandi'],
                ],
                'jawaban_benar' => ['bangun', 'mandi', 'sarapan'],
            ],
            [
                'jenis' => 'memory_challenge',
                'nama' => 'Memory Challenge',
                'deskripsi' => 'Mengingat dan mencocokkan pasangan kartu.',
                'tingkat_kesulitan' => 'dasar',
                'judul' => 'Pasangan Kartu Hewan',
                'instruksi' => 'Cocokkan pasangan hewan yang sama.',
                'data_soal' => [
                    'kartu' => ['kucing', 'anjing', 'kucing', 'anjing'],
                ],
                'jawaban_benar' => ['pasangan_1' => 'kucing', 'pasangan_2' => 'anjing'],
            ],
            [
                'jenis' => 'daily_life_mission',
                'nama' => 'Daily Life Mission',
                'deskripsi' => 'Menyelesaikan tantangan berdasarkan situasi kehidupan sehari-hari.',
                'tingkat_kesulitan' => 'dasar',
                'judul' => 'Sebelum Makan Harus Apa?',
                'instruksi' => 'Pilih tindakan yang tepat sebelum makan.',
                'data_soal' => [
                    'situasi' => 'Tangan kotor setelah bermain di taman, lalu ingin makan.',
                    'pilihan' => ['cuci_tangan', 'langsung_makan', 'tidur'],
                ],
                'jawaban_benar' => ['pilihan' => 'cuci_tangan'],
            ],
        ];

        foreach ($daftarAktivitas as $item) {
            $aktivitas = AktivitasGamifikasi::firstOrCreate(
                ['jenis' => $item['jenis']],
                [
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'tingkat_kesulitan' => $item['tingkat_kesulitan'],
                    'is_aktif' => true,
                ]
            );

            if ($aktivitas->tantangan()->count() === 0) {
                TantanganGamifikasi::create([
                    'aktivitas_gamifikasi_id' => $aktivitas->id,
                    'guru_id' => $guru1->id,
                    'judul' => $item['judul'],
                    'instruksi' => $item['instruksi'],
                    'tingkat_kesulitan' => 'dasar',
                    'data_soal' => $item['data_soal'],
                    'jawaban_benar' => $item['jawaban_benar'],
                    'poin_dasar' => 20,
                    'urutan' => 1,
                    'is_aktif' => true,
                ]);
            }
        }

        // 13. BADGE GAMIFIKASI
        Badge::firstOrCreate(
            ['nama' => 'Pemula Hebat'],
            [
                'deskripsi' => 'Berhasil menyelesaikan 1 tantangan gamifikasi.',
                'ikon' => 'star',
                'syarat_jenis' => 'jumlah_selesai',
                'syarat_nilai' => 1,
                'poin_bonus' => 10,
            ]
        );

        Badge::firstOrCreate(
            ['nama' => 'Kolektor Poin'],
            [
                'deskripsi' => 'Berhasil mengumpulkan minimal 50 poin gamifikasi.',
                'ikon' => 'trophy',
                'syarat_jenis' => 'total_poin',
                'syarat_nilai' => 50,
                'poin_bonus' => 15,
            ]
        );

        Badge::firstOrCreate(
            ['nama' => 'Juara Sempurna'],
            [
                'deskripsi' => 'Mendapatkan skor 100 sebanyak 2 kali.',
                'ikon' => 'crown',
                'syarat_jenis' => 'skor_sempurna',
                'syarat_nilai' => 2,
                'poin_bonus' => 25,
            ]
        );

        // 14. CONTOH PERMAINAN PERTAMA SISWA 1
        if ($siswa1->riwayatPermainan()->count() === 0) {
            $tantanganPertama = TantanganGamifikasi::first();
            if ($tantanganPertama) {
                app(GamifikasiService::class)->prosesPermainan(
                    $siswa1,
                    $tantanganPertama,
                    $tantanganPertama->jawaban_benar,
                    25
                );
            }
        }
    }
}
