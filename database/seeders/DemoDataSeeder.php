<?php

namespace Database\Seeders;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\Pendaftaran;
use App\Models\Santri;
use App\Models\SeleksiPendaftaran;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Seeds extra demo data for the 14 real santri.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SyncSantriDataSeeder::class);

        $tahunAktif = TahunAjaran::where('is_active', true)->first();
        $admin = User::where('email', 'admin@pondok.id')->first();

        // Tambah pelanggaran untuk demo kedisiplinan
        $pRingan = JenisPelanggaran::where('tingkat', 'Ringan')->first();
        $pSedang = JenisPelanggaran::where('tingkat', 'Sedang')->first();

        $santriForPelanggaran = Santri::where('status', 'aktif')->take(3)->get();

        foreach ($santriForPelanggaran as $i => $santri) {
            $jenisP = ($i % 2 === 0) ? $pRingan : $pSedang;

            if ($jenisP && $admin) {
                $existing = Pelanggaran::where('santri_id', $santri->id)->exists();

                if (! $existing) {
                    $pelanggaran = Pelanggaran::create([
                        'santri_id' => $santri->id,
                        'jenis_pelanggaran_id' => $jenisP->id,
                        'pencatat_id' => $admin->id,
                        'tanggal' => Carbon::now()->subDays($i + 1),
                        'keterangan' => 'Pelanggaran tata tertib demo '.($i + 1),
                    ]);

                    Pembinaan::create([
                        'pelanggaran_id' => $pelanggaran->id,
                        'pembina_id' => $admin->id,
                        'tanggal' => Carbon::now()->subDays($i + 1),
                        'tindakan' => 'Teguran lisan dan arahan untuk memperbaiki diri.',
                        'hasil' => 'Santri menerima dan berjanji tidak mengulangi.',
                    ]);
                }
            }
        }

        // Tambah pendaftaran PSB baru
        $extraPendaftaran = [
            ['nomor' => 'PSB-2026-0002', 'nama' => 'Fatih Qomaruddin', 'alamat' => 'Demak, Jawa Tengah', 'status' => 'menunggu'],
            ['nomor' => 'PSB-2026-0003', 'nama' => 'Bilal Nasrullah', 'alamat' => 'Jepara, Jawa Tengah', 'status' => 'seleksi'],
            ['nomor' => 'PSB-2026-0004', 'nama' => 'Naufal Hidayatullah', 'alamat' => 'Rembang, Jawa Tengah', 'status' => 'diterima'],
            ['nomor' => 'PSB-2026-0005', 'nama' => 'Abdul Ghani Robbani', 'alamat' => 'Pati, Jawa Tengah', 'status' => 'ditolak'],
        ];

        foreach ($extraPendaftaran as $p) {
            if (! Pendaftaran::where('nomor_pendaftaran', $p['nomor'])->exists()) {
                $pend = Pendaftaran::create([
                    'tahun_ajaran_id' => $tahunAktif?->id,
                    'nomor_pendaftaran' => $p['nomor'],
                    'nama_calon' => $p['nama'],
                    'alamat' => $p['alamat'],
                    'status' => $p['status'],
                ]);

                SeleksiPendaftaran::create([
                    'pendaftaran_id' => $pend->id,
                    'jenis_seleksi' => 'Tes Baca Tulis Al-Qur\'an (BTQ)',
                    'nilai' => rand(70, 100) + (rand(0, 99) / 100),
                    'catatan' => 'Hasil seleksi BTQ.',
                ]);
            }
        }
    }
}
