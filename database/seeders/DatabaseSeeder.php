<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\AuditLog;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\JadwalPelajaran;
use App\Models\JenisAbsensi;
use App\Models\JenisPelanggaran;
use App\Models\JenisTagihan;
use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Notifikasi;
use App\Models\Pelanggaran;
use App\Models\Pembayaran;
use App\Models\Pembinaan;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Santri;
use App\Models\SantriKamar;
use App\Models\SantriWali;
use App\Models\SeleksiPendaftaran;
use App\Models\Surah;
use App\Models\Tagihan;
use App\Models\Tahfidz;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\Ustaz;
use App\Models\WaliSantri;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles & Permissions
        $roles = [
            'Super Admin',
            'Admin Pondok',
            'Ustaz',
            'Wali Santri',
            'Santri',
            'Bendahara',
            'Keamanan / Kedisiplinan',
        ];

        $roleModels = [];
        foreach ($roles as $roleName) {
            $roleModels[$roleName] = Role::create([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $permissions = [
            'manage_santri',
            'manage_akademik',
            'manage_tahfidz',
            'manage_keuangan',
            'manage_pelanggaran',
            'manage_informasi',
        ];

        foreach ($permissions as $perm) {
            $p = Permission::create([
                'name' => $perm,
                'guard_name' => 'web',
            ]);
            $roleModels['Super Admin']->permissions()->attach($p);
            $roleModels['Admin Pondok']->permissions()->attach($p);
        }

        // 2. Users
        $admin = User::create([
            'name' => 'KH. Ahmad Fauzan (Pengasuh / Admin)',
            'email' => 'admin@pondok.id',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->roles()->attach([$roleModels['Super Admin']->id, $roleModels['Admin Pondok']->id]);

        $ustazUser1 = User::create([
            'name' => 'Ust. Abdullah Muhaimin, Lc.',
            'email' => 'ustaz.muhaimin@pondok.id',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $ustazUser1->roles()->attach($roleModels['Ustaz']->id);

        $ustazUser2 = User::create([
            'name' => 'Ust. Muhammad Ridwan, S.Pd.I.',
            'email' => 'ustaz.ridwan@pondok.id',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $ustazUser2->roles()->attach($roleModels['Ustaz']->id);

        $waliUser = User::create([
            'name' => 'H. Bambang Sulistyo',
            'email' => 'wali.bambang@pondok.id',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $waliUser->roles()->attach($roleModels['Wali Santri']->id);

        $santriUser1 = User::create([
            'name' => 'Muhammad Wildan Pratama',
            'email' => 'santri.wildan@pondok.id',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $santriUser1->roles()->attach($roleModels['Santri']->id);

        $santriUser2 = User::create([
            'name' => 'Ahmad Farhan Al-Ghifari',
            'email' => 'santri.farhan@pondok.id',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $santriUser2->roles()->attach($roleModels['Santri']->id);

        // 3. Tahun Ajaran
        $tahunLalu = TahunAjaran::create([
            'nama' => '2025/2026 Genap',
            'tanggal_mulai' => Carbon::parse('2026-01-05'),
            'tanggal_selesai' => Carbon::parse('2026-06-20'),
            'is_active' => false,
        ]);

        $tahunAktif = TahunAjaran::create([
            'nama' => '2026/2027 Ganjil',
            'tanggal_mulai' => Carbon::parse('2026-07-15'),
            'tanggal_selesai' => Carbon::parse('2026-12-24'),
            'is_active' => true,
        ]);

        // 4. Kamar Asrama
        $kamar1 = Kamar::create([
            'nama_kamar' => 'Kamar Abu Bakar Ash-Shiddiq (A1)',
            'kapasitas' => 12,
            'digunakan' => 8,
        ]);

        $kamar2 = Kamar::create([
            'nama_kamar' => 'Kamar Umar bin Khattab (A2)',
            'kapasitas' => 12,
            'digunakan' => 10,
        ]);

        $kamar3 = Kamar::create([
            'nama_kamar' => 'Kamar Utsman bin Affan (B1)',
            'kapasitas' => 10,
            'digunakan' => 6,
        ]);

        // 5. Kelas
        $kelas1 = Kelas::create([
            'tahun_ajaran_id' => $tahunAktif->id,
            'nama_kelas' => 'Kelas 1 Ula A',
            'tingkat' => 'Ula',
        ]);

        $kelas2 = Kelas::create([
            'tahun_ajaran_id' => $tahunAktif->id,
            'nama_kelas' => 'Kelas 2 Wustha B',
            'tingkat' => 'Wustha',
        ]);

        $kelas3 = Kelas::create([
            'tahun_ajaran_id' => $tahunAktif->id,
            'nama_kelas' => 'Kelas 3 Ulya C',
            'tingkat' => 'Ulya',
        ]);

        // 6. Ustaz
        $ustaz1 = Ustaz::create([
            'user_id' => $ustazUser1->id,
            'nip' => 'UST-2024-001',
            'nama' => $ustazUser1->name,
            'no_hp' => '081234567890',
        ]);

        $ustaz2 = Ustaz::create([
            'user_id' => $ustazUser2->id,
            'nip' => 'UST-2024-002',
            'nama' => $ustazUser2->name,
            'no_hp' => '081298765432',
        ]);

        // 7. Wali Santri
        $wali = WaliSantri::create([
            'user_id' => $waliUser->id,
            'nama' => $waliUser->name,
            'no_hp' => '085612345678',
            'alamat' => 'Jl. Diponegoro No. 45, Semarang, Jawa Tengah',
        ]);

        // 8. Santri
        $santri1 = Santri::create([
            'user_id' => $santriUser1->id,
            'kelas_id' => $kelas1->id,
            'tahun_ajaran_id' => $tahunAktif->id,
            'nis' => 'SAN-2026-001',
            'nama' => $santriUser1->name,
            'tanggal_lahir' => Carbon::parse('2011-05-14'),
            'alamat' => 'Semarang, Jawa Tengah',
            'status' => 'aktif',
        ]);

        $santri2 = Santri::create([
            'user_id' => $santriUser2->id,
            'kelas_id' => $kelas2->id,
            'tahun_ajaran_id' => $tahunAktif->id,
            'nis' => 'SAN-2026-002',
            'nama' => $santriUser2->name,
            'tanggal_lahir' => Carbon::parse('2010-09-20'),
            'alamat' => 'Kudus, Jawa Tengah',
            'status' => 'aktif',
        ]);

        // 9. Relasi Santri Wali & Kamar
        SantriWali::create([
            'santri_id' => $santri1->id,
            'wali_santri_id' => $wali->id,
            'hubungan' => 'Ayah Kandung',
        ]);

        SantriKamar::create([
            'santri_id' => $santri1->id,
            'kamar_id' => $kamar1->id,
            'tanggal_masuk' => Carbon::parse('2026-07-16'),
            'tanggal_keluar' => null,
        ]);

        SantriKamar::create([
            'santri_id' => $santri2->id,
            'kamar_id' => $kamar2->id,
            'tanggal_masuk' => Carbon::parse('2026-07-16'),
            'tanggal_keluar' => null,
        ]);

        // 10. PSB / Pendaftaran
        $pendaftaran1 = Pendaftaran::create([
            'tahun_ajaran_id' => $tahunAktif->id,
            'nomor_pendaftaran' => 'PSB-2026-0001',
            'nama_calon' => 'Zaidan Robbani',
            'alamat' => 'Surakarta, Jawa Tengah',
            'status' => 'diterima',
        ]);

        SeleksiPendaftaran::create([
            'pendaftaran_id' => $pendaftaran1->id,
            'jenis_seleksi' => 'Tes Baca Tulis Al-Qur\'an (BTQ)',
            'nilai' => 88.50,
            'catatan' => 'Makharijul huruf sangat fasih, tajwid tertib.',
        ]);

        SeleksiPendaftaran::create([
            'pendaftaran_id' => $pendaftaran1->id,
            'jenis_seleksi' => 'Wawancara Komitmen Orang Tua & Santri',
            'nilai' => 92.00,
            'catatan' => 'Orang tua sangat mendukung dan siap mengikuti tata tertib.',
        ]);

        // 11. Mata Pelajaran, Jadwal & Nilai
        $mapel1 = MataPelajaran::create([
            'nama' => 'Nahwu (Matan Al-Ajurrumiyyah)',
            'keterangan' => 'Kaidah tata bahasa Arab dasar',
        ]);

        $mapel2 = MataPelajaran::create([
            'nama' => 'Fiqih (Fathul Qorib Al-Mujib)',
            'keterangan' => 'Hukum Islam madzhab Syafi\'i',
        ]);

        $mapel3 = MataPelajaran::create([
            'nama' => 'Tahsin & Tahfidz Al-Qur\'an',
            'keterangan' => 'Hafalan dan perbaikan tajwid santri',
        ]);

        $jadwal1 = JadwalPelajaran::create([
            'kelas_id' => $kelas1->id,
            'ustaz_id' => $ustaz1->id,
            'mata_pelajaran_id' => $mapel1->id,
            'hari' => 'Senin',
            'jam_mulai' => '07:30:00',
            'jam_selesai' => '09:00:00',
        ]);

        $jadwal2 = JadwalPelajaran::create([
            'kelas_id' => $kelas1->id,
            'ustaz_id' => $ustaz2->id,
            'mata_pelajaran_id' => $mapel2->id,
            'hari' => 'Selasa',
            'jam_mulai' => '07:30:00',
            'jam_selesai' => '09:00:00',
        ]);

        Nilai::create([
            'santri_id' => $santri1->id,
            'jadwal_pelajaran_id' => $jadwal1->id,
            'jenis_penilaian' => 'Ujian Tengah Semester',
            'nilai' => 90.00,
            'keterangan' => 'Memahami bab Kalam dan tanda-tanda I\'rob dengan baik.',
        ]);

        // 12. Jenis Absensi & Absensi
        $abHadir = JenisAbsensi::create(['nama' => 'Hadir', 'keterangan' => 'Hadir tepat waktu']);
        $abSakit = JenisAbsensi::create(['nama' => 'Sakit', 'keterangan' => 'Sakit dengan surat/keterangan poskestren']);
        $abIzin = JenisAbsensi::create(['nama' => 'Izin', 'keterangan' => 'Izin keperluan keluarga mendesak']);
        $abAlpa = JenisAbsensi::create(['nama' => 'Alpa', 'keterangan' => 'Tanpa keterangan']);

        Absensi::create([
            'santri_id' => $santri1->id,
            'jenis_absensi_id' => $abHadir->id,
            'pencatat_id' => $ustazUser1->id,
            'tanggal' => Carbon::today(),
            'kegiatan' => 'Sholat Shubuh Berjamaah & Wirid',
            'keterangan' => 'Hadir di shaf pertama',
        ]);

        // 13. Surah Al-Qur'an (Juz 30) & Tahfidz
        $daftarSurah = [
            ['nama' => 'An-Naba\'', 'referensi' => 'Surah ke-78', 'jumlah_ayat' => 40],
            ['nama' => 'An-Nazi\'at', 'referensi' => 'Surah ke-79', 'jumlah_ayat' => 46],
            ['nama' => '\'Abasa', 'referensi' => 'Surah ke-80', 'jumlah_ayat' => 42],
            ['nama' => 'At-Takwir', 'referensi' => 'Surah ke-81', 'jumlah_ayat' => 29],
            ['nama' => 'Al-Infithar', 'referensi' => 'Surah ke-82', 'jumlah_ayat' => 19],
            ['nama' => 'Al-Muthaffifin', 'referensi' => 'Surah ke-83', 'jumlah_ayat' => 36],
            ['nama' => 'Al-Insyiqaq', 'referensi' => 'Surah ke-84', 'jumlah_ayat' => 25],
            ['nama' => 'Al-Buruj', 'referensi' => 'Surah ke-85', 'jumlah_ayat' => 22],
            ['nama' => 'Ath-Thariq', 'referensi' => 'Surah ke-86', 'jumlah_ayat' => 17],
            ['nama' => 'Al-A\'la', 'referensi' => 'Surah ke-87', 'jumlah_ayat' => 19],
            ['nama' => 'Al-Ghasyiyah', 'referensi' => 'Surah ke-88', 'jumlah_ayat' => 26],
            ['nama' => 'Al-Fajr', 'referensi' => 'Surah ke-89', 'jumlah_ayat' => 30],
            ['nama' => 'Al-Balad', 'referensi' => 'Surah ke-90', 'jumlah_ayat' => 20],
            ['nama' => 'Asy-Syams', 'referensi' => 'Surah ke-91', 'jumlah_ayat' => 15],
            ['nama' => 'Al-Lail', 'referensi' => 'Surah ke-92', 'jumlah_ayat' => 21],
            ['nama' => 'Ad-Dhuha', 'referensi' => 'Surah ke-93', 'jumlah_ayat' => 11],
            ['nama' => 'Asy-Syarh', 'referensi' => 'Surah ke-94', 'jumlah_ayat' => 8],
            ['nama' => 'At-Tin', 'referensi' => 'Surah ke-95', 'jumlah_ayat' => 8],
            ['nama' => 'Al-\'Alaq', 'referensi' => 'Surah ke-96', 'jumlah_ayat' => 19],
            ['nama' => 'Al-Qadr', 'referensi' => 'Surah ke-97', 'jumlah_ayat' => 5],
            ['nama' => 'Al-Bayyinah', 'referensi' => 'Surah ke-98', 'jumlah_ayat' => 8],
            ['nama' => 'Az-Zalzalah', 'referensi' => 'Surah ke-99', 'jumlah_ayat' => 8],
            ['nama' => 'Al-\'Adiyat', 'referensi' => 'Surah ke-100', 'jumlah_ayat' => 11],
            ['nama' => 'Al-Qari\'ah', 'referensi' => 'Surah ke-101', 'jumlah_ayat' => 11],
            ['nama' => 'At-Takatsur', 'referensi' => 'Surah ke-102', 'jumlah_ayat' => 8],
            ['nama' => 'Al-\'Ashr', 'referensi' => 'Surah ke-103', 'jumlah_ayat' => 3],
            ['nama' => 'Al-Humazah', 'referensi' => 'Surah ke-104', 'jumlah_ayat' => 9],
            ['nama' => 'Al-Fil', 'referensi' => 'Surah ke-105', 'jumlah_ayat' => 5],
            ['nama' => 'Quraisy', 'referensi' => 'Surah ke-106', 'jumlah_ayat' => 4],
            ['nama' => 'Al-Ma\'un', 'referensi' => 'Surah ke-107', 'jumlah_ayat' => 7],
            ['nama' => 'Al-Kautsar', 'referensi' => 'Surah ke-108', 'jumlah_ayat' => 3],
            ['nama' => 'Al-Kafirun', 'referensi' => 'Surah ke-109', 'jumlah_ayat' => 6],
            ['nama' => 'An-Nashr', 'referensi' => 'Surah ke-110', 'jumlah_ayat' => 3],
            ['nama' => 'Al-Lahab', 'referensi' => 'Surah ke-111', 'jumlah_ayat' => 5],
            ['nama' => 'Al-Ikhlas', 'referensi' => 'Surah ke-112', 'jumlah_ayat' => 4],
            ['nama' => 'Al-Falaq', 'referensi' => 'Surah ke-113', 'jumlah_ayat' => 5],
            ['nama' => 'An-Nas', 'referensi' => 'Surah ke-114', 'jumlah_ayat' => 6],
        ];

        $surahModels = [];
        foreach ($daftarSurah as $s) {
            $surahModels[$s['nama']] = Surah::create($s);
        }

        Tahfidz::create([
            'santri_id' => $santri1->id,
            'ustaz_id' => $ustaz1->id,
            'surah_id' => $surahModels['An-Naba\'']->id,
            'ayat_mulai' => 1,
            'ayat_selesai' => 20,
            'tanggal' => Carbon::yesterday(),
            'status' => 'Mumtaz (Sangat Baik)',
            'catatan' => 'Kelancaran bagus, makhraj huruf `ain dan ha` perlu lebih diperjelas.',
        ]);

        Tahfidz::create([
            'santri_id' => $santri1->id,
            'ustaz_id' => $ustaz1->id,
            'surah_id' => $surahModels['An-Naba\'']->id,
            'ayat_mulai' => 21,
            'ayat_selesai' => 40,
            'tanggal' => Carbon::today(),
            'status' => 'Jayyid (Baik)',
            'catatan' => 'Selesai Surah An-Naba, siap lanjut ke Surah An-Nazi\'at.',
        ]);

        // 14. Keuangan (Jenis Tagihan, Tagihan, Pembayaran)
        $tagihanSpp = JenisTagihan::create([
            'nama' => 'Syahriyah (SPP) Bulanan',
            'kategori' => 'bulanan',
            'keterangan' => 'Biaya pendidikan dan operasional pondok per bulan',
        ]);

        $tagihanMakan = JenisTagihan::create([
            'nama' => 'Uang Konsumsi & Dapur Santri',
            'kategori' => 'bulanan',
            'keterangan' => 'Makan 3 kali sehari santri',
        ]);

        $t1 = Tagihan::create([
            'santri_id' => $santri1->id,
            'jenis_tagihan_id' => $tagihanSpp->id,
            'jumlah' => 450000.00,
            'tanggal_jatuh_tempo' => Carbon::parse('2026-11-10'),
            'status' => 'lunas',
        ]);

        Pembayaran::create([
            'tagihan_id' => $t1->id,
            'verifikator_id' => $admin->id,
            'jumlah_bayar' => 450000.00,
            'tanggal_bayar' => Carbon::now()->subDays(2),
            'metode' => 'Transfer Bank BSI',
            'status' => 'diverifikasi',
            'bukti_pembayaran' => 'bukti_spp_wildan_nov.jpg',
        ]);

        Tagihan::create([
            'santri_id' => $santri1->id,
            'jenis_tagihan_id' => $tagihanMakan->id,
            'jumlah' => 600000.00,
            'tanggal_jatuh_tempo' => Carbon::parse('2026-11-15'),
            'status' => 'belum_lunas',
        ]);

        // 15. Kedisiplinan (Jenis Pelanggaran, Pelanggaran, Pembinaan)
        $pRingan = JenisPelanggaran::create([
            'nama' => 'Terlambat Masuk Jam Masbagik / KBM Pondok',
            'tingkat' => 'Ringan',
            'kategori' => 'Kedisiplinan Waktu',
        ]);

        $pSedang = JenisPelanggaran::create([
            'nama' => 'Membawa / Menyimpan HP Tanpa Izin Asatidz',
            'tingkat' => 'Sedang',
            'kategori' => 'Tata Tertib Asrama',
        ]);

        $pelanggaran1 = Pelanggaran::create([
            'santri_id' => $santri2->id,
            'jenis_pelanggaran_id' => $pRingan->id,
            'pencatat_id' => $ustazUser2->id,
            'tanggal' => Carbon::now()->subDays(3),
            'keterangan' => 'Terlambat 15 menit pada pengajian kitab ba\'da Isya.',
        ]);

        Pembinaan::create([
            'pelanggaran_id' => $pelanggaran1->id,
            'pembina_id' => $ustazUser2->id,
            'tanggal' => Carbon::now()->subDays(3),
            'tindakan' => 'Teguran lisan & membaca istighfar 100 kali di depan asatidz.',
            'hasil' => 'Santri menyadari kekhilafan dan berjanji tidak mengulangi.',
        ]);

        // 16. Portal Informasi (Pengumuman, Berita, Galeri)
        Pengumuman::create([
            'user_id' => $admin->id,
            'judul' => 'Jadwal Libur Maulid Nabi Muhammad SAW dan Kepulangan Santri',
            'isi' => 'Diberitahukan kepada seluruh wali santri, perpulangan santri dalam rangka libur Maulid akan dimulai pada hari Kamis pukul 08.00 WIB. Harap melunasi administrasi sebelum penjemputan.',
            'status' => 'published',
            'tanggal_publikasi' => Carbon::now()->subDays(1),
        ]);

        $berita1 = Berita::create([
            'user_id' => $admin->id,
            'judul' => 'Santri Pondok Pesantren Raih Juara 1 Musabaqah Qira\'atil Kutub (MQK) Tingkat Provinsi',
            'isi' => 'Alhamdulillah, santri perwakilan pondok berhasil menyabet juara pertama dalam bidang Fiqih Wustha. Prestasi ini merupakan buah dari ketekunan muthola\'ah dan bimbingan para asatidz.',
            'status' => 'published',
            'tanggal_publikasi' => Carbon::now()->subDays(5),
        ]);

        Galeri::create([
            'berita_id' => $berita1->id,
            'judul' => 'Penyerahan Piala Juara MQK di Kantor Kemenag Wilayah',
            'file_path' => 'galeri/mqk-juara-2026.jpg',
        ]);

        // 17. Notifikasi & Audit Log
        Notifikasi::create([
            'user_id' => $waliUser->id,
            'judul' => 'Konfirmasi Pembayaran Diterima',
            'pesan' => 'Alhamdulillah, pembayaran Syahriyah santri Muhammad Wildan Pratama bulan November 2026 sebesar Rp 450.000 telah diverifikasi.',
            'dibaca_pada' => Carbon::now()->subDay(),
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'aktivitas' => 'Verifikasi Pembayaran Syahriyah Santri',
            'tabel' => 'pembayaran',
        ]);

        $this->call(SyncSantriDataSeeder::class);
    }
}
