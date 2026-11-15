<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Santri;
use App\Models\Tagihan;
use App\Models\Tahfidz;
use App\Models\TahunAjaran;
use App\Models\Ustaz;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the pondok dashboard.
     */
    public function index(): View
    {
        $tahunAktif = TahunAjaran::where('is_active', true)->first();

        $stats = [
            'total_santri' => Santri::where('status', 'aktif')->count(),
            'total_ustaz' => Ustaz::count(),
            'total_kelas' => Kelas::count(),
            'total_tahfidz' => Tahfidz::count(),
            'tagihan_pending' => Tagihan::where('status', 'belum_lunas')->count(),
        ];

        $santriTerbaru = Santri::with(['kelas'])
            ->latest()
            ->take(5)
            ->get();

        $setoranTahfidzTerbaru = Tahfidz::with(['santri', 'ustaz', 'surah'])
            ->latest('tanggal')
            ->take(5)
            ->get();

        $pengumumanList = Pengumuman::with('user')
            ->where('status', 'published')
            ->latest('tanggal_publikasi')
            ->take(4)
            ->get();

        $beritaList = Berita::with(['user', 'galeri'])
            ->where('status', 'published')
            ->latest('tanggal_publikasi')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'tahunAktif',
            'stats',
            'santriTerbaru',
            'setoranTahfidzTerbaru',
            'pengumumanList',
            'beritaList'
        ));
    }
}
