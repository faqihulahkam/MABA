<?php

use App\Models\Absensi;
use App\Models\JenisAbsensi;
use App\Models\Santri;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Presensi Santri - SIM-Pondok')] class extends Component {
    public string $tanggal = '';
    public string $kegiatan = 'Sholat Shubuh Berjamaah & Wirid';
    public array $kehadiran = []; // santri_id => jenis_absensi_id

    public function mount(): void
    {
        $this->tanggal = date('Y-m-d');
        $this->loadKehadiran();
    }

    public function updatedTanggal(): void
    {
        $this->loadKehadiran();
    }

    public function updatedKegiatan(): void
    {
        $this->loadKehadiran();
    }

    public function loadKehadiran(): void
    {
        $hadirDefault = JenisAbsensi::where('nama', 'Hadir')->first()?->id;

        $existing = Absensi::whereDate('tanggal', $this->tanggal)
            ->where('kegiatan', $this->kegiatan)
            ->pluck('jenis_absensi_id', 'santri_id')
            ->toArray();

        $santris = Santri::where('status', 'aktif')->pluck('id');

        $this->kehadiran = [];
        foreach ($santris as $sid) {
            $this->kehadiran[$sid] = $existing[$sid] ?? $hadirDefault;
        }
    }

    public function setStatus(int $santriId, int $jenisAbsensiId): void
    {
        $this->kehadiran[$santriId] = $jenisAbsensiId;

        Absensi::updateOrCreate(
            [
                'santri_id' => $santriId,
                'tanggal' => $this->tanggal,
                'kegiatan' => $this->kegiatan,
            ],
            [
                'jenis_absensi_id' => $jenisAbsensiId,
                'pencatat_id' => Auth::id(),
            ]
        );
    }

    public function markAll(int $jenisAbsensiId): void
    {
        foreach ($this->kehadiran as $sid => $val) {
            $this->setStatus($sid, $jenisAbsensiId);
        }

        Flux::toast(variant: 'success', text: 'Semua santri diset dengan status yang sama.');
    }

    public function with(): array
    {
        return [
            'santriList' => Santri::with('kelas')->where('status', 'aktif')->orderBy('nama')->get(),
            'jenisList' => JenisAbsensi::all(),
            'statsHariIni' => [
                'hadir' => Absensi::whereDate('tanggal', $this->tanggal)->where('kegiatan', $this->kegiatan)->whereHas('jenisAbsensi', fn ($q) => $q->where('nama', 'Hadir'))->count(),
                'sakit' => Absensi::whereDate('tanggal', $this->tanggal)->where('kegiatan', $this->kegiatan)->whereHas('jenisAbsensi', fn ($q) => $q->where('nama', 'Sakit'))->count(),
                'izin' => Absensi::whereDate('tanggal', $this->tanggal)->where('kegiatan', $this->kegiatan)->whereHas('jenisAbsensi', fn ($q) => $q->where('nama', 'Izin'))->count(),
                'alpa' => Absensi::whereDate('tanggal', $this->tanggal)->where('kegiatan', $this->kegiatan)->whereHas('jenisAbsensi', fn ($q) => $q->where('nama', 'Alpa'))->count(),
            ],
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                <span>Disiplin & Kehadiran</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Presensi Santri (Sholat & KBM)
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Pencatatan kehadiran harian santri pada kegiatan wajib sholat berjamaah dan halaqah pondok.
            </p>
        </div>
    </div>

    <!-- Filter Kegiatan & Tanggal -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <flux:field>
                <flux:label>Tanggal Presensi</flux:label>
                <flux:input type="date" wire:model.live="tanggal" />
            </flux:field>

            <flux:field>
                <flux:label>Kegiatan Wajib Pondok</flux:label>
                <flux:select wire:model.live="kegiatan">
                    <option value="Sholat Shubuh Berjamaah & Wirid">Sholat Shubuh Berjamaah & Wirid</option>
                    <option value="KBM Kitab Pagi (Halaqah)">KBM Kitab Pagi (Halaqah)</option>
                    <option value="Sholat Maghrib & Isya Berjamaah">Sholat Maghrib & Isya Berjamaah</option>
                    <option value="Muthola'ah & Sorogan Malam">Muthola'ah & Sorogan Malam</option>
                </flux:select>
            </flux:field>
        </div>
    </div>

    <!-- Ringkasan Kehadiran Sesi Ini -->
    <div class="grid grid-cols-4 gap-3">
        <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50/50 dark:bg-emerald-950/40 text-center">
            <span class="text-xs text-emerald-700 dark:text-emerald-300 font-medium">Hadir</span>
            <div class="text-xl font-bold text-emerald-800 dark:text-emerald-200 mt-0.5">{{ $statsHariIni['hadir'] }}</div>
        </div>
        <div class="p-3 rounded-xl border border-blue-200 bg-blue-50/50 dark:bg-blue-950/40 text-center">
            <span class="text-xs text-blue-700 dark:text-blue-300 font-medium">Sakit</span>
            <div class="text-xl font-bold text-blue-800 dark:text-blue-200 mt-0.5">{{ $statsHariIni['sakit'] }}</div>
        </div>
        <div class="p-3 rounded-xl border border-amber-200 bg-amber-50/50 dark:bg-amber-950/40 text-center">
            <span class="text-xs text-amber-700 dark:text-amber-300 font-medium">Izin</span>
            <div class="text-xl font-bold text-amber-800 dark:text-amber-200 mt-0.5">{{ $statsHariIni['izin'] }}</div>
        </div>
        <div class="p-3 rounded-xl border border-rose-200 bg-rose-50/50 dark:bg-rose-950/40 text-center">
            <span class="text-xs text-rose-700 dark:text-rose-300 font-medium">Alpa</span>
            <div class="text-xl font-bold text-rose-800 dark:text-rose-200 mt-0.5">{{ $statsHariIni['alpa'] }}</div>
        </div>
    </div>

    <!-- List Santri & Presensi Cepat -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
            <span class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Daftar Santri Aktif ({{ $santriList->count() }})</span>
            @if($jenisList->isNotEmpty())
                <div class="flex items-center gap-2">
                    <span class="text-xs text-zinc-400">Set semua:</span>
                    <button wire:click="markAll({{ $jenisList->firstWhere('nama', 'Hadir')?->id ?? 1 }})" class="text-xs font-semibold px-2 py-1 rounded bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 hover:opacity-80">
                        Semua Hadir
                    </button>
                </div>
            @endif
        </div>

        <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
            @forelse($santriList as $s)
                @php
                    $curStatus = $kehadiran[$s->id] ?? null;
                @endphp
                <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                    <div class="flex items-center gap-3">
                        <div class="size-9 rounded-full bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 font-bold flex items-center justify-center text-xs">
                            {{ Str::substr($s->nama, 0, 2) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $s->nama }}</div>
                            <div class="text-xs text-zinc-400">NIS: {{ $s->nis }} • {{ $s->kelas?->nama_kelas ?? 'Tanpa Kelas' }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5">
                        @foreach($jenisList as $j)
                            <button
                                wire:click="setStatus({{ $s->id }}, {{ $j->id }})"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition border {{ $curStatus == $j->id ? ($j->nama === 'Hadir' ? 'bg-emerald-600 text-white border-emerald-600' : ($j->nama === 'Alpa' ? 'bg-rose-600 text-white border-rose-600' : 'bg-amber-600 text-white border-amber-600')) : 'bg-white dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 border-zinc-200 dark:border-zinc-700 hover:bg-zinc-100' }}"
                            >
                                {{ $j->nama }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-zinc-400">
                    Tidak ada santri aktif.
                </div>
            @endforelse
        </div>
    </div>
</div>

