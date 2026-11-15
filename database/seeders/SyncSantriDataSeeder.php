<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\JenisAbsensi;
use App\Models\JenisPelanggaran;
use App\Models\JenisTagihan;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pembayaran;
use App\Models\Pembinaan;
use App\Models\Role;
use App\Models\Santri;
use App\Models\SantriWali;
use App\Models\Surah;
use App\Models\Tagihan;
use App\Models\Tahfidz;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\Ustaz;
use App\Models\WaliSantri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SyncSantriDataSeeder extends Seeder
{
    public function run(): void
    {
        $allowedNames = [
            'Abdurrohman bin Eka Saputra',
            'Alvian Ade Syahputra',
            'Haidar Mumtaz Al-Faruq',
            'M. Azam Alief Fatur Rokhman',
            'Muhammad Yasir Ayatullah',
            'Nashrullah Bilal Dzulqarnaeen',
            'Abdurrohman bin Hidayahna',
            'Abdurrohman bin Irianto',
            'Ammar Abdillah Syah',
            'Awat Yusuf Fadheil Aliman',
            'Fauzan Mutahajjid',
            'Riyadh',
            'Sufyan Abdurrahman',
            'Muhammad Abidzar Kanza Alilzulhaq',
        ];

        // 1. Hapus semua santri di luar 14 santri di atas
        $santriToDelete = Santri::whereNotIn('nama', $allowedNames)->get();
        foreach ($santriToDelete as $s) {
            $userId = $s->user_id;
            $s->delete();
            if ($userId) {
                $user = User::find($userId);
                if ($user && ! in_array($user->email, ['admin@pondok.id', 'ustaz.muhaimin@pondok.id', 'ustaz.ridwan@pondok.id', 'wali.bambang@pondok.id'])) {
                    $user->delete();
                }
            }
        }

        // 2. Sinkronkan 14 santri dengan NIS berurutan SAN-2026-001 s/d SAN-2026-014
        $tahunAktif = TahunAjaran::where('is_active', true)->first();
        $roleSantri = Role::where('name', 'Santri')->first();
        $kelasList = Kelas::orderBy('id')->pluck('id')->toArray();
        $admin = User::where('email', 'admin@pondok.id')->first();
        $ustaz1 = Ustaz::first();
        $ustaz2 = Ustaz::skip(1)->first() ?? $ustaz1;
        $wali = WaliSantri::first();

        $birthDates = [
            '2010-03-10', '2010-07-14', '2011-01-05', '2010-09-22',
            '2010-11-30', '2011-04-17', '2010-06-08', '2010-02-25',
            '2011-08-11', '2010-05-03', '2011-02-19', '2010-10-07',
            '2011-06-28', '2010-12-15',
        ];

        foreach ($allowedNames as $i => $nama) {
            $nis = 'SAN-2026-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT);
            $kelasId = $kelasList[$i % count($kelasList)] ?? null;

            // Akun user santri
            $emailSlug = Str::slug(Str::ascii($nama), '.');
            $email = 'santri.'.$emailSlug.'@pondok.id';

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            if ($roleSantri && ! $user->roles()->where('name', 'Santri')->exists()) {
                $user->roles()->attach($roleSantri->id);
            }

            // Santri
            $santri = Santri::where('nama', $nama)->first();
            if ($santri) {
                $santri->update([
                    'nis' => $nis,
                    'kelas_id' => $kelasId,
                    'tahun_ajaran_id' => $tahunAktif?->id,
                    'status' => 'aktif',
                    'user_id' => $user->id,
                ]);
            } else {
                Santri::create([
                    'user_id' => $user->id,
                    'kelas_id' => $kelasId,
                    'tahun_ajaran_id' => $tahunAktif?->id,
                    'nis' => $nis,
                    'nama' => $nama,
                    'tanggal_lahir' => Carbon::parse($birthDates[$i] ?? '2011-01-01'),
                    'alamat' => 'Indonesia',
                    'status' => 'aktif',
                ]);
            }
        }

        $allRealSantri = Santri::orderBy('id')->get();

        // 3. Relasi Wali Santri
        if ($wali && $allRealSantri->isNotEmpty()) {
            SantriWali::firstOrCreate(
                ['santri_id' => $allRealSantri->first()->id, 'wali_santri_id' => $wali->id],
                ['hubungan' => 'Ayah Kandung']
            );
        }

        // 4. Tambahkan setoran tahfidz untuk santri
        $surahAnNaba = Surah::where('nama', "An-Naba'")->first() ?? Surah::first();
        $surahAnNaziat = Surah::where('nama', "An-Nazi'at")->first() ?? Surah::skip(1)->first();

        foreach ($allRealSantri->take(8) as $idx => $s) {
            if ($surahAnNaba && $ustaz1) {
                Tahfidz::firstOrCreate(
                    ['santri_id' => $s->id, 'surah_id' => $surahAnNaba->id, 'ayat_mulai' => 1],
                    [
                        'ustaz_id' => $ustaz1->id,
                        'ayat_selesai' => 20,
                        'tanggal' => Carbon::now()->subDays($idx + 1),
                        'status' => 'Mumtaz (Sangat Baik)',
                        'catatan' => 'Makharijul huruf fasih dan tajwid tertib.',
                    ]
                );
            }

            if ($surahAnNaziat && $ustaz2 && $idx < 4) {
                Tahfidz::firstOrCreate(
                    ['santri_id' => $s->id, 'surah_id' => $surahAnNaziat->id, 'ayat_mulai' => 1],
                    [
                        'ustaz_id' => $ustaz2->id,
                        'ayat_selesai' => 15,
                        'tanggal' => Carbon::now()->subDays($idx),
                        'status' => 'Jayyid Jiddan (Baik Sekali)',
                        'catatan' => 'Kelancaran hafalan sangat baik.',
                    ]
                );
            }
        }

        // 5. Tambahkan absensi hari ini
        $hadirType = JenisAbsensi::where('nama', 'Hadir')->first();
        if ($hadirType && $admin) {
            foreach ($allRealSantri as $s) {
                Absensi::firstOrCreate(
                    ['santri_id' => $s->id, 'tanggal' => Carbon::today(), 'kegiatan' => 'Sholat Shubuh Berjamaah & Wirid'],
                    [
                        'jenis_absensi_id' => $hadirType->id,
                        'pencatat_id' => $admin->id,
                        'keterangan' => 'Hadir tepat waktu',
                    ]
                );
            }
        }

        // 6. Tambahkan tagihan SPP & Pembayaran
        $tagihanSpp = JenisTagihan::where('kategori', 'bulanan')->first();
        if ($tagihanSpp) {
            foreach ($allRealSantri as $idx => $s) {
                $status = ($idx % 3 === 0) ? 'lunas' : 'belum_lunas';
                $tagihan = Tagihan::firstOrCreate(
                    ['santri_id' => $s->id, 'jenis_tagihan_id' => $tagihanSpp->id],
                    [
                        'jumlah' => 450000.00,
                        'tanggal_jatuh_tempo' => Carbon::parse('2026-11-10'),
                        'status' => $status,
                    ]
                );

                if ($status === 'lunas' && $admin) {
                    Pembayaran::firstOrCreate(
                        ['tagihan_id' => $tagihan->id],
                        [
                            'verifikator_id' => $admin->id,
                            'jumlah_bayar' => 450000.00,
                            'tanggal_bayar' => Carbon::now()->subDays(1),
                            'metode' => 'Transfer Bank BSI',
                            'status' => 'diverifikasi',
                            'bukti_pembayaran' => 'bukti_spp.jpg',
                        ]
                    );
                }
            }
        }

        // 7. Tambahkan Pelanggaran & Pembinaan
        $pRingan = JenisPelanggaran::first();
        if ($pRingan && $admin && $allRealSantri->count() > 1) {
            $pelanggaran = Pelanggaran::firstOrCreate(
                ['santri_id' => $allRealSantri[1]->id, 'jenis_pelanggaran_id' => $pRingan->id],
                [
                    'pencatat_id' => $admin->id,
                    'tanggal' => Carbon::now()->subDays(2),
                    'keterangan' => 'Terlambat mengikuti halaqah pagi',
                ]
            );

            Pembinaan::firstOrCreate(
                ['pelanggaran_id' => $pelanggaran->id],
                [
                    'pembina_id' => $admin->id,
                    'tanggal' => Carbon::now()->subDays(2),
                    'tindakan' => 'Nasihat dan teguran lisan',
                    'hasil' => 'Santri memahami dan berjanji tidak mengulangi',
                ]
            );
        }
    }
}
