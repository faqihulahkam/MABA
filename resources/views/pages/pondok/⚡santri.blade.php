<?php

use App\Models\Kelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Data Santri - SIM-Pondok')] class extends Component {
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterKelas = '';

    // Form modal state
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $nama = '';
    public string $nis = '';
    public ?int $kelas_id = null;
    public string $tanggal_lahir = '';
    public string $alamat = '';
    public string $status = 'aktif';

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:50', 'unique:santri,nis,'.$this->editingId],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'status' => ['required', 'in:aktif,non-aktif,lulus,pindah'],
        ];
    }

    public function openCreateModal(): void
    {
        $this->reset(['editingId', 'nama', 'nis', 'kelas_id', 'tanggal_lahir', 'alamat']);
        $this->status = 'aktif';
        // Auto-generate NIS contoh
        $count = Santri::count() + 1;
        $this->nis = 'SAN-'.date('Y').'-'.str_pad((string)$count, 3, '0', STR_PAD_LEFT);
        $this->tanggal_lahir = '2012-01-01';
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $santri = Santri::findOrFail($id);
        $this->editingId = $santri->id;
        $this->nama = $santri->nama;
        $this->nis = $santri->nis;
        $this->kelas_id = $santri->kelas_id;
        $this->tanggal_lahir = $santri->tanggal_lahir->format('Y-m-d');
        $this->alamat = $santri->alamat;
        $this->status = $santri->status;
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();
        $tahunAktif = TahunAjaran::where('is_active', true)->first();

        $santri = Santri::updateOrCreate(
            ['id' => $this->editingId],
            [
                'nama' => $this->nama,
                'nis' => $this->nis,
                'kelas_id' => $this->kelas_id ?: null,
                'tahun_ajaran_id' => $tahunAktif?->id,
                'tanggal_lahir' => $this->tanggal_lahir,
                'alamat' => $this->alamat,
                'status' => $this->status,
            ]
        );

        $this->showModal = false;
        Flux::toast(variant: 'success', text: $this->editingId ? 'Data santri berhasil diperbarui.' : 'Santri baru berhasil didaftarkan.');
    }

    public function delete(int $id): void
    {
        $santri = Santri::findOrFail($id);
        $santri->delete();
        Flux::toast(variant: 'success', text: 'Data santri berhasil dihapus.');
    }

    public function with(): array
    {
        $query = Santri::with(['kelas', 'wali'])
            ->when($this->search, fn ($q) => $q->where(fn ($sq) => $sq->where('nama', 'like', "%{$this->search}%")->orWhere('nis', 'like', "%{$this->search}%")))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterKelas, fn ($q) => $q->where('kelas_id', $this->filterKelas))
            ->latest();

        return [
            'santris' => $query->paginate(10),
            'kelasList' => Kelas::orderBy('nama_kelas')->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                <span>Kesiswaan & Tarbiyah</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Data Santri Pondok Pesantren
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola data pokok santri dan penempatan kelas halaqah.
            </p>
        </div>
        <div>
            <flux:button variant="primary" icon="plus" wire:click="openCreateModal">
                Tambah Santri Baru
            </flux:button>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama santri atau NIS..." icon="magnifying-glass" />
            </div>
            <div>
                <flux:select wire:model.live="filterKelas" placeholder="Semua Kelas">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->tingkat }})</option>
                    @endforeach
                </flux:select>
            </div>
            <div>
                <flux:select wire:model.live="filterStatus" placeholder="Semua Status">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="non-aktif">Non-Aktif</option>
                    <option value="lulus">Lulus</option>
                    <option value="pindah">Pindah</option>
                </flux:select>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Santri</th>
                        <th class="py-3.5 px-4">NIS</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                    @forelse($santris as $s)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-9 rounded-full bg-emerald-100 dark:bg-emerald-950/70 text-emerald-700 dark:text-emerald-300 font-bold flex items-center justify-center text-xs">
                                        {{ Str::substr($s->nama, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $s->nama }}</div>
                                        <div class="text-xs text-zinc-400">Lahir: {{ $s->tanggal_lahir->translatedFormat('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-zinc-600 dark:text-zinc-400">
                                {{ $s->nis }}
                            </td>
                            <td class="py-3.5 px-4 text-zinc-700 dark:text-zinc-300">
                                {{ $s->kelas?->nama_kelas ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $s->status === 'aktif' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60' : 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300' }}">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <flux:button size="xs" variant="ghost" icon="pencil-square" wire:click="edit({{ $s->id }})">
                                        Edit
                                    </flux:button>
                                    <flux:button size="xs" variant="ghost" icon="trash" wire:click="delete({{ $s->id }})" wire:confirm="Yakin ingin menghapus santri ini?">
                                        Hapus
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-zinc-400">
                                Tidak ada data santri yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
            {{ $santris->links() }}
        </div>
    </div>

    <!-- Modal Form Santri -->
    <flux:modal wire:model="showModal" class="space-y-6 max-w-lg">
        <div>
            <flux:heading size="lg">{{ $editingId ? 'Edit Data Santri' : 'Tambah Santri Baru' }}</flux:heading>
            <flux:text class="text-xs">Isi formulir data pokok santri dan penempatannya di pondok.</flux:text>
        </div>

        <form wire:submit="save" class="space-y-4">
            <flux:field>
                <flux:label>Nama Lengkap Santri</flux:label>
                <flux:input wire:model="nama" placeholder="Contoh: Muhammad Ali..." required />
                <flux:error name="nama" />
            </flux:field>

            <div class="grid grid-cols-2 gap-3">
                <flux:field>
                    <flux:label>NIS (Nomor Induk Santri)</flux:label>
                    <flux:input wire:model="nis" required />
                    <flux:error name="nis" />
                </flux:field>

                <flux:field>
                    <flux:label>Tanggal Lahir</flux:label>
                    <flux:input type="date" wire:model="tanggal_lahir" required />
                    <flux:error name="tanggal_lahir" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Kelas Halaqah</flux:label>
                <flux:select wire:model="kelas_id" placeholder="Pilih Kelas">
                    <option value="">-- Tanpa Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </flux:select>
                <flux:error name="kelas_id" />
            </flux:field>

            <flux:field>
                <flux:label>Status Santri</flux:label>
                <flux:select wire:model="status">
                    <option value="aktif">Aktif</option>
                    <option value="non-aktif">Non-Aktif</option>
                    <option value="lulus">Lulus</option>
                    <option value="pindah">Pindah</option>
                </flux:select>
                <flux:error name="status" />
            </flux:field>

            <flux:field>
                <flux:label>Alamat Asal / Tempat Tinggal</flux:label>
                <flux:textarea wire:model="alamat" rows="2" placeholder="Kota / Kabupaten dan alamat lengkap..." required />
                <flux:error name="alamat" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Data</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

