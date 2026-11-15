<?php

use App\Models\Pendaftaran;
use App\Models\Santri;
use App\Models\SeleksiPendaftaran;
use App\Models\TahunAjaran;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Penerimaan Santri Baru (PSB) - SIM-Pondok')] class extends Component {
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    // Modal Pendaftaran
    public bool $showPendaftaranModal = false;
    public string $nama_calon = '';
    public string $nomor_pendaftaran = '';
    public string $alamat = '';

    // Modal Nilai Seleksi
    public bool $showSeleksiModal = false;
    public ?int $selectedPendaftaranId = null;
    public string $jenis_seleksi = 'Tes Baca Tulis Al-Qur\'an (BTQ)';
    public float $nilai = 85.0;
    public string $catatan_seleksi = '';

    public function openCreateModal(): void
    {
        $this->reset(['nama_calon', 'alamat']);
        $count = Pendaftaran::count() + 1;
        $this->nomor_pendaftaran = 'PSB-'.date('Y').'-'.str_pad((string)$count, 4, '0', STR_PAD_LEFT);
        $this->showPendaftaranModal = true;
    }

    public function savePendaftaran(): void
    {
        $this->validate([
            'nama_calon' => ['required', 'string', 'max:255'],
            'nomor_pendaftaran' => ['required', 'string', 'unique:pendaftaran,nomor_pendaftaran'],
            'alamat' => ['required', 'string'],
        ]);

        $tahunAktif = TahunAjaran::where('is_active', true)->first();

        Pendaftaran::create([
            'tahun_ajaran_id' => $tahunAktif?->id,
            'nomor_pendaftaran' => $this->nomor_pendaftaran,
            'nama_calon' => $this->nama_calon,
            'alamat' => $this->alamat,
            'status' => 'pending',
        ]);

        $this->showPendaftaranModal = false;
        Flux::toast(variant: 'success', text: 'Calon santri baru berhasil didaftarkan.');
    }

    public function openSeleksi(int $id): void
    {
        $this->selectedPendaftaranId = $id;
        $this->jenis_seleksi = 'Tes Baca Tulis Al-Qur\'an (BTQ)';
        $this->nilai = 85.0;
        $this->catatan_seleksi = '';
        $this->showSeleksiModal = true;
    }

    public function saveSeleksi(): void
    {
        $this->validate([
            'selectedPendaftaranId' => ['required', 'exists:pendaftaran,id'],
            'jenis_seleksi' => ['required', 'string'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'catatan_seleksi' => ['nullable', 'string'],
        ]);

        SeleksiPendaftaran::create([
            'pendaftaran_id' => $this->selectedPendaftaranId,
            'jenis_seleksi' => $this->jenis_seleksi,
            'nilai' => $this->nilai,
            'catatan' => $this->catatan_seleksi,
        ]);

        $this->showSeleksiModal = false;
        Flux::toast(variant: 'success', text: 'Nilai seleksi berhasil dicatat.');
    }

    public function updateStatus(int $id, string $status): void
    {
        $p = Pendaftaran::findOrFail($id);
        $p->update(['status' => $status]);

        // Jika diterima, otomatis bisa dijadikan santri aktif jika belum ada
        if ($status === 'diterima') {
            $tahunAktif = TahunAjaran::where('is_active', true)->first();
            $count = Santri::count() + 1;
            Santri::firstOrCreate(
                ['nis' => 'SAN-'.date('Y').'-'.str_pad((string)$count, 3, '0', STR_PAD_LEFT)],
                [
                    'nama' => $p->nama_calon,
                    'tahun_ajaran_id' => $tahunAktif?->id,
                    'tanggal_lahir' => now()->subYears(12)->format('Y-m-d'),
                    'alamat' => $p->alamat,
                    'status' => 'aktif',
                ]
            );
        }

        Flux::toast(variant: 'success', text: "Status pendaftaran diubah menjadi: {$status}.");
    }

    public function with(): array
    {
        $query = Pendaftaran::with('seleksi')
            ->when($this->search, fn ($q) => $q->where(fn ($sq) => $sq->where('nama_calon', 'like', "%{$this->search}%")->orWhere('nomor_pendaftaran', 'like', "%{$this->search}%")))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest();

        return [
            'pendaftarans' => $query->paginate(10),
            'totalPendaftar' => Pendaftaran::count(),
            'totalDiterima' => Pendaftaran::where('status', 'diterima')->count(),
            'totalPending' => Pendaftaran::where('status', 'pending')->count(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                <span>Penerimaan Santri Baru</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Pendaftaran & Seleksi Masuk Santri (PSB)
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola pendaftaran santri baru, ujian seleksi BTQ dan wawancara, serta pengumuman kelulusan.
            </p>
        </div>
        <div>
            <flux:button variant="primary" icon="user-plus" wire:click="openCreateModal">
                Daftarkan Calon Santri
            </flux:button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-3 gap-4">
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Total Pendaftar</div>
            <div class="text-2xl font-bold text-zinc-900 dark:text-zinc-100 mt-1">{{ $totalPendaftar }} calon</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Menunggu Seleksi</div>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $totalPending }} berkas</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Santri Diterima</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $totalDiterima }} santri</div>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nomor daftar atau nama calon..." icon="magnifying-glass" />
            <flux:select wire:model.live="filterStatus" placeholder="Semua Status">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="seleksi">Sedang Seleksi</option>
                <option value="diterima">Diterima</option>
                <option value="ditolak">Ditolak</option>
            </flux:select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">No. Pendaftaran</th>
                        <th class="py-3.5 px-4">Nama Calon Santri</th>
                        <th class="py-3.5 px-4">Alamat Asal</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Hasil Seleksi</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                    @forelse($pendaftarans as $p)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                            <td class="py-3.5 px-4 font-mono text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                {{ $p->nomor_pendaftaran }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                                {{ $p->nama_calon }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-zinc-500">
                                {{ $p->alamat }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $p->status === 'diterima' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($p->status === 'ditolak' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @forelse($p->seleksi as $sel)
                                    <div class="text-[11px] text-zinc-600 dark:text-zinc-300">
                                        • {{ $sel->jenis_seleksi }}: <span class="font-bold text-emerald-600">{{ $sel->nilai }}</span>
                                    </div>
                                @empty
                                    <span class="text-zinc-400 italic">Belum ada nilai</span>
                                @endforelse
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <flux:button size="xs" variant="ghost" icon="document-check" wire:click="openSeleksi({{ $p->id }})">
                                        + Nilai
                                    </flux:button>
                                    @if($p->status !== 'diterima')
                                        <flux:button size="xs" variant="primary" wire:click="updateStatus({{ $p->id }}, 'diterima')">
                                            Terima
                                        </flux:button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-zinc-400">
                                Tidak ada data pendaftaran santri baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
            {{ $pendaftarans->links() }}
        </div>
    </div>

    <!-- Modal Form Pendaftaran -->
    <flux:modal wire:model="showPendaftaranModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Formulir Pendaftaran Calon Santri</flux:heading>
            <flux:text class="text-xs">Daftarkan calon santri baru untuk tahun ajaran aktif.</flux:text>
        </div>

        <form wire:submit="savePendaftaran" class="space-y-4">
            <flux:field>
                <flux:label>Nomor Pendaftaran</flux:label>
                <flux:input wire:model="nomor_pendaftaran" readonly />
            </flux:field>

            <flux:field>
                <flux:label>Nama Calon Santri</flux:label>
                <flux:input wire:model="nama_calon" placeholder="Nama lengkap..." required />
                <flux:error name="nama_calon" />
            </flux:field>

            <flux:field>
                <flux:label>Alamat Asal Calon Santri</flux:label>
                <flux:textarea wire:model="alamat" rows="2" placeholder="Kota/Kabupaten dan alamat rumah..." required />
                <flux:error name="alamat" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showPendaftaranModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Daftarkan</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Input Nilai Seleksi -->
    <flux:modal wire:model="showSeleksiModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Input Nilai Ujian Seleksi</flux:heading>
            <flux:text class="text-xs">Catat nilai tes kemampuan Al-Qur'an atau wawancara calon santri.</flux:text>
        </div>

        <form wire:submit="saveSeleksi" class="space-y-4">
            <flux:field>
                <flux:label>Materi Seleksi</flux:label>
                <flux:select wire:model="jenis_seleksi">
                    <option value="Tes Baca Tulis Al-Qur'an (BTQ)">Tes Baca Tulis Al-Qur'an (BTQ)</option>
                    <option value="Wawancara Komitmen Orang Tua & Santri">Wawancara Komitmen Orang Tua & Santri</option>
                    <option value="Tes Kemampuan Dasar Agama (Fasholatan)">Tes Kemampuan Dasar Agama (Fasholatan)</option>
                </flux:select>
                <flux:error name="jenis_seleksi" />
            </flux:field>

            <flux:field>
                <flux:label>Nilai Ujian (Skala 0 - 100)</flux:label>
                <flux:input type="number" step="0.5" wire:model="nilai" min="0" max="100" required />
                <flux:error name="nilai" />
            </flux:field>

            <flux:field>
                <flux:label>Catatan Penguji</flux:label>
                <flux:textarea wire:model="catatan_seleksi" rows="2" placeholder="Catatan evaluasi kelancaran tajwid atau adab..." />
                <flux:error name="catatan_seleksi" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showSeleksiModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Nilai</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

