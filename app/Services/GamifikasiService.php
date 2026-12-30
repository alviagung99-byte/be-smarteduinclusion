<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\BadgeSiswa;
use App\Models\ProgresGamifikasiSiswa;
use App\Models\RiwayatPermainan;
use App\Models\RiwayatPoinSiswa;
use App\Models\Siswa;
use App\Models\TantanganGamifikasi;
use Illuminate\Support\Facades\DB;

class GamifikasiService
{
    public function hitungSkor(array $jawabanSiswa, array $jawabanBenar): int
    {
        if (empty($jawabanBenar)) {
            return 100;
        }

        $jumlahCocok = 0;

        foreach ($jawabanBenar as $kunci => $nilaiBenar) {
            if (array_key_exists($kunci, $jawabanSiswa) && $jawabanSiswa[$kunci] == $nilaiBenar) {
                $jumlahCocok++;
            }
        }

        return (int) round(($jumlahCocok / count($jawabanBenar)) * 100);
    }

    public function prosesPermainan(
        Siswa $siswa,
        TantanganGamifikasi $tantangan,
        array $jawabanSiswa,
        ?int $durasiDetik = null
    ): array {
        return DB::transaction(function () use ($siswa, $tantangan, $jawabanSiswa, $durasiDetik) {
            $skor = $this->hitungSkor($jawabanSiswa, $tantangan->jawaban_benar ?? []);
            $isLulus = $skor >= 70;
            $poinDiperoleh = $isLulus ? (int) round(($skor / 100) * $tantangan->poin_dasar) : 0;

            $riwayat = RiwayatPermainan::create([
                'siswa_id' => $siswa->id,
                'tantangan_gamifikasi_id' => $tantangan->id,
                'jawaban_siswa' => $jawabanSiswa,
                'skor' => $skor,
                'poin_diperoleh' => $poinDiperoleh,
                'is_lulus' => $isLulus,
                'durasi_detik' => $durasiDetik,
            ]);

            if ($poinDiperoleh > 0) {
                $this->tambahPoin(
                    $siswa,
                    'tantangan',
                    $riwayat->id,
                    $poinDiperoleh,
                    'Menyelesaikan tantangan: ' . $tantangan->judul
                );
            }

            $progres = $this->perbaruiProgresDanLevel($siswa, $tantangan, $skor, $isLulus);
            $badgeBaru = $this->cekDanBerikanBadge($siswa->fresh());

            return [
                'riwayat' => $riwayat,
                'progres' => $progres,
                'badge_baru' => $badgeBaru,
            ];
        });
    }

    public function tambahPoin(
        Siswa $siswa,
        string $sumber,
        ?int $referensiId,
        int $poin,
        string $keterangan
    ): void {
        $siswa->increment('total_poin_gamifikasi', $poin);

        RiwayatPoinSiswa::create([
            'siswa_id' => $siswa->id,
            'sumber' => $sumber,
            'referensi_id' => $referensiId,
            'poin' => $poin,
            'keterangan' => $keterangan,
        ]);
    }

    private function perbaruiProgresDanLevel(
        Siswa $siswa,
        TantanganGamifikasi $tantangan,
        int $skor,
        bool $isLulus
    ): ProgresGamifikasiSiswa {
        $progres = ProgresGamifikasiSiswa::firstOrCreate(
            [
                'siswa_id' => $siswa->id,
                'aktivitas_gamifikasi_id' => $tantangan->aktivitas_gamifikasi_id,
            ],
            [
                'level_saat_ini' => $siswa->level ?? 'dasar',
                'jumlah_percobaan' => 0,
                'jumlah_berhasil' => 0,
                'rata_rata_skor' => 0,
                'skor_tertinggi' => 0,
            ]
        );

        $percobaanBaru = $progres->jumlah_percobaan + 1;
        $berhasilBaru = $progres->jumlah_berhasil + ($isLulus ? 1 : 0);
        $rataRataBaru = (int) round((($progres->rata_rata_skor * $progres->jumlah_percobaan) + $skor) / $percobaanBaru);
        $skorTertinggiBaru = max($progres->skor_tertinggi, $skor);
        $levelBaru = $this->sesuaikanLevel($progres->level_saat_ini, $skor, $percobaanBaru, $berhasilBaru, $rataRataBaru);

        $progres->update([
            'level_saat_ini' => $levelBaru,
            'jumlah_percobaan' => $percobaanBaru,
            'jumlah_berhasil' => $berhasilBaru,
            'rata_rata_skor' => $rataRataBaru,
            'skor_tertinggi' => $skorTertinggiBaru,
            'terakhir_main_pada' => now(),
        ]);

        return $progres->fresh();
    }

    private function sesuaikanLevel(
        string $levelSaatIni,
        int $skorTerakhir,
        int $jumlahPercobaan,
        int $jumlahBerhasil,
        int $rataRataSkor
    ): string {
        // Naik level jika sudah berhasil minimal 2 kali dan skor terakhir bagus (>= 80)
        if ($skorTerakhir >= 80 && $jumlahBerhasil >= 2) {
            if ($levelSaatIni === 'dasar') {
                return 'menengah';
            }
            if ($levelSaatIni === 'menengah') {
                return 'lanjut';
            }
        }

        // Turun level jika siswa kesulitan (rata-rata < 50 setelah minimal 2 percobaan)
        if ($skorTerakhir < 50 && $jumlahPercobaan >= 2 && $rataRataSkor < 50) {
            if ($levelSaatIni === 'lanjut') {
                return 'menengah';
            }
            if ($levelSaatIni === 'menengah') {
                return 'dasar';
            }
        }

        return $levelSaatIni;
    }

    public function cekDanBerikanBadge(Siswa $siswa): array
    {
        $badgeDimilikiIds = BadgeSiswa::where('siswa_id', $siswa->id)->pluck('badge_id');
        $kandidatBadge = Badge::whereNotIn('id', $badgeDimilikiIds)->get();

        if ($kandidatBadge->isEmpty()) {
            return [];
        }

        $jumlahSelesai = RiwayatPermainan::where('siswa_id', $siswa->id)
            ->where('is_lulus', true)
            ->count();

        $jumlahSkorSempurna = RiwayatPermainan::where('siswa_id', $siswa->id)
            ->where('skor', 100)
            ->count();

        $badgeBaru = [];

        foreach ($kandidatBadge as $badge) {
            $tercapai = match ($badge->syarat_jenis) {
                'total_poin' => $siswa->total_poin_gamifikasi >= $badge->syarat_nilai,
                'jumlah_selesai' => $jumlahSelesai >= $badge->syarat_nilai,
                'skor_sempurna' => $jumlahSkorSempurna >= $badge->syarat_nilai,
                default => false,
            };

            if ($tercapai) {
                BadgeSiswa::create([
                    'siswa_id' => $siswa->id,
                    'badge_id' => $badge->id,
                    'diperoleh_pada' => now(),
                ]);

                if ($badge->poin_bonus > 0) {
                    $this->tambahPoin(
                        $siswa,
                        'badge',
                        $badge->id,
                        $badge->poin_bonus,
                        'Bonus badge: ' . $badge->nama
                    );
                }

                $badgeBaru[] = $badge;
            }
        }

        return $badgeBaru;
    }
}
