<?php

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Santri;
use App\Models\Ustaz;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Akademik & KBM - SIM-Pondok')] class extends Component {
    public string $tab = 'jadwal';

    // Form Jadwal
    public bool $showJadwalModal = false;
    public ?int $kelas_id = null;
    public ?int $ustaz_id = null;
    public ?int $mata_pelajaran_id = null;
    public string $hari = 'Senin';
    public string $jam_mulai = '07:30';
    public string $jam_selesai = '09:00';

    // Form Mapel
    public bool $showMapelModal = false;
    public string $nama_mapel = '';
    public string $keterangan_mapel = '';

    // Form Nilai
    public bool $showNilaiModal = false;
    public ?int $santri_id = null;
    public ?int $jadwal_pelajaran_id = null;
    public string $jenis_penilaian = 'Ujian Tengah Semester';
    public float $skor = 85.0;
    public string $keterangan_nilai = '';

    public function openCreateJadwal(): void
    {
        $this->kelas_id = Kelas::first()?->id;
        $this->ustaz_id = Ustaz::first()?->id;
        $this->mata_pelajaran_id = MataPelajaran::first()?->id;
        $this->hari = 'Senin';
        $this->jam_mulai = '07:30';
        $this->jam_selesai = '09:00';
        $this->showJadwalModal = true;
    }

    public function saveJadwal(): void
    {
        $this->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'ustaz_id' => ['required', 'exists:ustaz,id'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajaran,id'],
            'hari' => ['required', 'string'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
        ]);

        JadwalPelajaran::create([
            'kelas_id' => $this->kelas_id,
            'ustaz_id' => $this->ustaz_id,
            'mata_pelajaran_id' => $this->mata_pelajaran_id,
            'hari' => $this->hari,
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai,
        ]);

        $this->showJadwalModal = false;
        Flux::toast(variant: 'success', text: 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function openCreateMapel(): void
    {
        $this->reset(['nama_mapel', 'keterangan_mapel']);
        $this->showMapelModal = true;
    }

    public function saveMapel(): void
    {
        $this->validate([
            'nama_mapel' => ['required', 'string', 'max:255'],
            'keterangan_mapel' => ['nullable', 'string'],
        ]);

        MataPelajaran::create([
            'nama' => $this->nama_mapel,
            'keterangan' => $this->keterangan_mapel,
        ]);

        $this->showMapelModal = false;
        Flux::toast(variant: 'success', text: 'Mata pelajaran kitab berhasil ditambahkan.');
    }

    public function openInputNilai(int $jadwalId): void
    {
        $this->jadwal_pelajaran_id = $jadwalId;
        $this->santri_id = Santri::first()?->id;
        $this->jenis_penilaian = 'Ujian Tengah Semester';
        $this->skor = 85.0;
        $this->keterangan_nilai = '';
        $this->showNilaiModal = true;
    }

    public function saveNilai(): void
    {
        $this->validate([
            'santri_id' => ['required', 'exists:santri,id'],
            'jadwal_pelajaran_id' => ['required', 'exists:jadwal_pelajaran,id'],
            'jenis_penilaian' => ['required', 'string'],
            'skor' => ['required', 'numeric', 'min:0', 'max:100'],
            'keterangan_nilai' => ['nullable', 'string'],
        ]);

        Nilai::create([
            'santri_id' => $this->santri_id,
            'jadwal_pelajaran_id' => $this->jadwal_pelajaran_id,
            'jenis_penilaian' => $this->jenis_penilaian,
            'nilai' => $this->skor,
            'keterangan' => $this->keterangan_nilai,
        ]);

        $this->showNilaiModal = false;
        Flux::toast(variant: 'success', text: 'Nilai ujian santri berhasil disimpan.');
    }

    public function deleteJadwal(int $id): void
    {
        JadwalPelajaran::findOrFail($id)->delete();
        Flux::toast(variant: 'success', text: 'Jadwal pelajaran dihapus.');
    }

    public function with(): array
    {
        return [
            'jadwals' => JadwalPelajaran::with(['kelas', 'ustaz', 'mataPelajaran', 'nilai'])->orderBy('hari')->get(),
            'mapels' => MataPelajaran::withCount('jadwalPelajaran')->get(),
            'nilais' => Nilai::with(['santri', 'jadwalPelajaran.mataPelajaran'])->latest()->take(20)->get(),
            'kelasList' => Kelas::all(),
            'ustazList' => Ustaz::all(),
            'santriList' => Santri::where('status', 'aktif')->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-purple-600 dark:text-purple-400">
                <span>Pendidikan & Kurikulum</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Akademik & Jadwal KBM Kitab Kuning
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola jadwal pengajian halaqah kelas, kurikulum kitab asatidz, dan rekap nilai santri.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <flux:button variant="ghost" icon="book-open" wire:click="openCreateMapel">
                + Mata Pelajaran
            </flux:button>
            <flux:button variant="primary" icon="calendar-days" wire:click="openCreateJadwal">
                + Jadwal KBM
            </flux:button>
        </div>
    </div>

    <!-- Tabs Nav -->
    <div class="flex border-b border-zinc-200 dark:border-zinc-800 gap-6 text-sm font-medium">
        <button wire:click="$set('tab', 'jadwal')" class="pb-3 border-b-2 {{ $tab === 'jadwal' ? 'border-emerald-500 text-emerald-600 font-bold' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}">
            Jadwal Pelajaran
        </button>
        <button wire:click="$set('tab', 'mapel')" class="pb-3 border-b-2 {{ $tab === 'mapel' ? 'border-emerald-500 text-emerald-600 font-bold' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}">
            Mata Pelajaran / Kitab ({{ $mapels->count() }})
        </button>
        <button wire:click="$set('tab', 'nilai')" class="pb-3 border-b-2 {{ $tab === 'nilai' ? 'border-emerald-500 text-emerald-600 font-bold' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}">
            Rekap Nilai Santri
        </button>
    </div>

    @if($tab === 'jadwal')
        <!-- Jadwal Table -->
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Hari & Jam</th>
                            <th class="py-3.5 px-4">Mata Pelajaran (Kitab)</th>
                            <th class="py-3.5 px-4">Kelas</th>
                            <th class="py-3.5 px-4">Asatidz Pengampu</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                        @forelse($jadwals as $j)
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ $j->hari }}</span>
                                    <span class="text-xs text-zinc-400 block font-mono">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-emerald-700 dark:text-emerald-300">
                                    {{ $j->mataPelajaran?->nama }}
                                </td>
                                <td class="py-3.5 px-4 text-zinc-600 dark:text-zinc-400 text-xs">
                                    {{ $j->kelas?->nama_kelas }} ({{ $j->kelas?->tingkat }})
                                </td>
                                <td class="py-3.5 px-4 text-zinc-700 dark:text-zinc-300">
                                    Ust. {{ $j->ustaz?->nama }}
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <flux:button size="xs" variant="ghost" icon="document-text" wire:click="openInputNilai({{ $j->id }})">
                                            + Nilai
                                        </flux:button>
                                        <flux:button size="xs" variant="ghost" icon="trash" wire:click="deleteJadwal({{ $j->id }})" wire:confirm="Hapus jadwal ini?">
                                            Hapus
                                        </flux:button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-zinc-400">
                                    Belum ada jadwal pelajaran yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($tab === 'mapel')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($mapels as $mp)
                <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-100">{{ $mp->nama }}</h3>
                        <p class="text-xs text-zinc-500 mt-1">{{ $mp->keterangan ?: 'Kitab turats pesantren.' }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-800 text-xs text-zinc-400 flex items-center justify-between">
                        <span>{{ $mp->jadwal_pelajaran_count }} Jadwal Aktif</span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Nilai Table -->
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Santri</th>
                            <th class="py-3.5 px-4">Mata Pelajaran</th>
                            <th class="py-3.5 px-4">Jenis Ujian</th>
                            <th class="py-3.5 px-4">Nilai</th>
                            <th class="py-3.5 px-4">Evaluasi / Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                        @forelse($nilais as $nl)
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                                <td class="py-3.5 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                                    {{ $nl->santri?->nama }}
                                </td>
                                <td class="py-3.5 px-4 text-emerald-700 dark:text-emerald-300">
                                    {{ $nl->jadwalPelajaran?->mataPelajaran?->nama }}
                                </td>
                                <td class="py-3.5 px-4 text-xs text-zinc-600 dark:text-zinc-400">
                                    {{ $nl->jenis_penilaian }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-base {{ $nl->nilai >= 80 ? 'text-emerald-600' : ($nl->nilai >= 65 ? 'text-amber-600' : 'text-rose-600') }}">
                                        {{ $nl->nilai }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-zinc-500">
                                    {{ $nl->keterangan ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-zinc-400">
                                    Belum ada catatan nilai santri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Modal Buat Jadwal -->
    <flux:modal wire:model="showJadwalModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Tambah Jadwal Pelajaran</flux:heading>
            <flux:text class="text-xs">Atur hari, jam, kelas, dan pengampu pengajian kitab.</flux:text>
        </div>

        <form wire:submit="saveJadwal" class="space-y-4">
            <flux:field>
                <flux:label>Mata Pelajaran (Kitab)</flux:label>
                <flux:select wire:model="mata_pelajaran_id" required>
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <div class="grid grid-cols-2 gap-3">
                <flux:field>
                    <flux:label>Kelas</flux:label>
                    <flux:select wire:model="kelas_id" required>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </flux:select>
                </flux:field>

                <flux:field>
                    <flux:label>Asatidz Pengampu</flux:label>
                    <flux:select wire:model="ustaz_id" required>
                        @foreach($ustazList as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }}</option>
                        @endforeach
                    </flux:select>
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Hari</flux:label>
                <flux:select wire:model="hari">
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                    <option value="Ahad">Ahad</option>
                </flux:select>
            </flux:field>

            <div class="grid grid-cols-2 gap-3">
                <flux:field>
                    <flux:label>Jam Mulai</flux:label>
                    <flux:input type="time" wire:model="jam_mulai" required />
                </flux:field>
                <flux:field>
                    <flux:label>Jam Selesai</flux:label>
                    <flux:input type="time" wire:model="jam_selesai" required />
                </flux:field>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showJadwalModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Jadwal</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Mapel -->
    <flux:modal wire:model="showMapelModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Tambah Mata Pelajaran / Kitab</flux:heading>
            <flux:text class="text-xs">Daftarkan kitab kuning baru yang diajarkan di pondok.</flux:text>
        </div>

        <form wire:submit="saveMapel" class="space-y-4">
            <flux:field>
                <flux:label>Nama Kitab / Pelajaran</flux:label>
                <flux:input wire:model="nama_mapel" placeholder="Contoh: Safinatun Najah, Riyadhus Shalihin..." required />
            </flux:field>

            <flux:field>
                <flux:label>Keterangan / Fan Ilmu</flux:label>
                <flux:textarea wire:model="keterangan_mapel" rows="2" placeholder="Bidang ilmu fiqih, tafsir, dll..." />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showMapelModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Mapel</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Input Nilai -->
    <flux:modal wire:model="showNilaiModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Input Nilai Ujian Santri</flux:heading>
            <flux:text class="text-xs">Catat nilai capaian santri untuk jadwal pelajaran ini.</flux:text>
        </div>

        <form wire:submit="saveNilai" class="space-y-4">
            <flux:field>
                <flux:label>Pilih Santri</flux:label>
                <flux:select wire:model="santri_id" required>
                    @foreach($santriList as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Jenis Ujian / Penilaian</flux:label>
                <flux:select wire:model="jenis_penilaian">
                    <option value="Ujian Tengah Semester">Ujian Tengah Semester (UTS)</option>
                    <option value="Ujian Akhir Semester">Ujian Akhir Semester (UAS)</option>
                    <option value="Ujian Hafalan / Lisan">Ujian Hafalan Matan (Lisan)</option>
                    <option value="Tugas Muthola'ah">Tugas Harian Muthola'ah</option>
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Nilai Angka (0 - 100)</flux:label>
                <flux:input type="number" step="0.5" wire:model="skor" min="0" max="100" required />
            </flux:field>

            <flux:field>
                <flux:label>Catatan Nilai</flux:label>
                <flux:textarea wire:model="keterangan_nilai" rows="2" placeholder="Catatan pemahaman santri..." />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showNilaiModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Nilai</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

