<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\Role;
use App\Models\Santri;
use App\Models\SantriKamar;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Menambahkan daftar santri nyata ke database.
 * Aman dijalankan berulang kali (idempotent berdasarkan NIS).
 */
class SantriRealSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAktif = TahunAjaran::where('is_active', true)->first();
        $roleSantri = Role::where('name', 'Santri')->first();

        $kelas = Kelas::orderBy('id')->get();
        $kamar = Kamar::orderBy('id')->get();

        // Urutan kelas & kamar: distribusi merata
        $kelasList = $kelas->pluck('id')->toArray();
        $kamarList = $kamar->pluck('id')->toArray();

        // Nomor urut berikutnya
        $lastNis = Santri::orderBy('id', 'desc')->value('nis') ?? 'SAN-2026-010';
        preg_match('/(\d+)$/', $lastNis, $matches);
        $counter = isset($matches[1]) ? (int) $matches[1] + 1 : 11;

        /** @var array<int,array{nama:string,lahir:string}> $daftarSantri */
        $daftarSantri = [
            ['nama' => 'Abdurrohman bin Eka Saputra',         'lahir' => '2010-03-10'],
            ['nama' => 'Alvian Ade Syahputra',                'lahir' => '2010-07-14'],
            ['nama' => 'Haidar Mumtaz Al-Faruq',              'lahir' => '2011-01-05'],
            ['nama' => 'M. Azam Alief Fatur Rokhman',         'lahir' => '2010-09-22'],
            ['nama' => 'Muhammad Yasir Ayatullah',            'lahir' => '2010-11-30'],
            ['nama' => 'Nashrullah Bilal Dzulqarnaeen',       'lahir' => '2011-04-17'],
            ['nama' => 'Abdurrohman bin Hidayahna',           'lahir' => '2010-06-08'],
            ['nama' => 'Abdurrohman bin Irianto',             'lahir' => '2010-02-25'],
            ['nama' => 'Ammar Abdillah Syah',                 'lahir' => '2011-08-11'],
            ['nama' => 'Awat Yusuf Fadheil Aliman',           'lahir' => '2010-05-03'],
            ['nama' => 'Fauzan Mutahajjid',                   'lahir' => '2011-02-19'],
            ['nama' => 'Riyadh',                              'lahir' => '2010-10-07'],
            ['nama' => 'Sufyan Abdurrahman',                  'lahir' => '2011-06-28'],
            ['nama' => 'Muhammad Abidzar Kanza Alilzulhaq',  'lahir' => '2010-12-15'],
        ];

        foreach ($daftarSantri as $i => $data) {
            $nis = 'SAN-2026-'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT);

            // Lewati jika NIS sudah ada
            if (Santri::where('nis', $nis)->exists()) {
                $counter++;

                continue;
            }

            // Buat slug email dari nama
            $emailSlug = Str::slug(Str::ascii($data['nama']), '.');
            $email = 'santri.'.$emailSlug.'@pondok.id';

            // Pastikan email unik
            if (User::where('email', $email)->exists()) {
                $email = 'santri.'.$emailSlug.'.'.$counter.'@pondok.id';
            }

            $user = User::create([
                'name' => $data['nama'],
                'email' => $email,
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            if ($roleSantri) {
                $user->roles()->attach($roleSantri->id);
            }

            // Distribusi kelas & kamar secara merata
            $kelasId = $kelasList[$i % count($kelasList)] ?? null;
            $kamarId = $kamarList[$i % count($kamarList)] ?? null;

            $santri = Santri::create([
                'user_id' => $user->id,
                'kelas_id' => $kelasId,
                'tahun_ajaran_id' => $tahunAktif?->id,
                'nis' => $nis,
                'nama' => $data['nama'],
                'tanggal_lahir' => Carbon::parse($data['lahir']),
                'alamat' => 'Indonesia',
                'status' => 'aktif',
            ]);

            if ($kamarId) {
                SantriKamar::create([
                    'santri_id' => $santri->id,
                    'kamar_id' => $kamarId,
                    'tanggal_masuk' => Carbon::parse('2026-07-16'),
                    'tanggal_keluar' => null,
                ]);
            }

            $counter++;
        }
    }
}
