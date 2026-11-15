<?php

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\Santri;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Kedisiplinan & BK - SIM-Pondok')] class extends Component {
    use WithPagination;

    public string $search = '';

    // Modal Catat Pelanggaran
    public bool $showPelanggaranModal = false;
    public ?int $santri_id = null;
    public ?int $jenis_pelanggaran_id = null;
    public string $tanggal = '';
    public string $keterangan = '';

    // Modal Pembinaan
    public bool $showPembinaanModal = false;
    public ?int $selectedPelanggaranId = null;
    public string $tindakan = '';
    public string $hasil = '';

    public function openCreatePelanggaran(): void
    {
        $this->santri_id = Santri::first()?->id;
        $this->jenis_pelanggaran_id = JenisPelanggaran::first()?->id;
        $this->tanggal = date('Y-m-d');
        $this->keterangan = '';
        $this->showPelanggaranModal = true;
    }

    public function savePelanggaran(): void
    {
        $this->validate([
            'santri_id' => ['required', 'exists:santri,id'],
            'jenis_pelanggaran_id' => ['required', 'exists:jenis_pelanggaran,id'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string'],
        ]);

        Pelanggaran::create([
            'santri_id' => $this->santri_id,
            'jenis_pelanggaran_id' => $this->jenis_pelanggaran_id,
            'pencatat_id' => Auth::id(),
            'tanggal' => $this->tanggal,
            'keterangan' => $this->keterangan,
        ]);

        $this->showPelanggaranModal = false;
        Flux::toast(variant: 'success', text: 'Catatan pelanggaran santri berhasil disimpan.');
    }

    public function openPembinaan(int $pelanggaranId): void
    {
        $this->selectedPelanggaranId = $pelanggaranId;
        $this->tindakan = 'Nasihat dan pembinaan adab santri.';
        $this->hasil = 'Santri berjanji tidak mengulangi perbuatannya.';
        $this->showPembinaanModal = true;
    }

    public function savePembinaan(): void
    {
        $this->validate([
            'selectedPelanggaranId' => ['required', 'exists:pelanggaran,id'],
            'tindakan' => ['required', 'string'],
            'hasil' => ['required', 'string'],
        ]);

        Pembinaan::updateOrCreate(
            ['pelanggaran_id' => $this->selectedPelanggaranId],
            [
                'pembina_id' => Auth::id(),
                'tanggal' => now(),
                'tindakan' => $this->tindakan,
                'hasil' => $this->hasil,
            ]
        );

        $this->showPembinaanModal = false;
        Flux::toast(variant: 'success', text: 'Tindakan pembinaan berhasil dicatat.');
    }

    public function deletePelanggaran(int $id): void
    {
        Pelanggaran::findOrFail($id)->delete();
        Flux::toast(variant: 'success', text: 'Catatan pelanggaran dihapus.');
    }

    public function with(): array
    {
        $query = Pelanggaran::with(['santri', 'jenisPelanggaran', 'pencatat', 'pembinaan.pembina'])
            ->when($this->search, function ($q) {
                $q->whereHas('santri', fn ($sq) => $sq->where('nama', 'like', "%{$this->search}%"));
            })
            ->latest('tanggal');

        return [
            'pelanggarans' => $query->paginate(10),
            'santriList' => Santri::where('status', 'aktif')->orderBy('nama')->get(),
            'jenisList' => JenisPelanggaran::all(),
            'totalRingan' => Pelanggaran::whereHas('jenisPelanggaran', fn ($q) => $q->where('tingkat', 'Ringan'))->count(),
            'totalSedang' => Pelanggaran::whereHas('jenisPelanggaran', fn ($q) => $q->where('tingkat', 'Sedang'))->count(),
            'totalBerat' => Pelanggaran::whereHas('jenisPelanggaran', fn ($q) => $q->where('tingkat', 'Berat'))->count(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-rose-600 dark:text-rose-400">
                <span>Tata Tertib & Keamanan</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Kedisiplinan & Bimbingan Konseling (BK)
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Catatan pelanggaran tata tertib pondok dan tindak lanjut pembinaan santri secara mendidik.
            </p>
        </div>
        <div>
            <flux:button variant="primary" icon="shield-exclamation" wire:click="openCreatePelanggaran">
                + Catat Pelanggaran
            </flux:button>
        </div>
    </div>

    <!-- Stats Pelanggaran -->
    <div class="grid grid-cols-3 gap-4">
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Tingkat Ringan</div>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $totalRingan }} kasus</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Tingkat Sedang</div>
            <div class="text-2xl font-bold text-orange-600 dark:text-orange-400 mt-1">{{ $totalSedang }} kasus</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Tingkat Berat</div>
            <div class="text-2xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $totalBerat }} kasus</div>
        </div>
    </div>

    <!-- Table Pelanggaran -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama santri..." icon="magnifying-glass" />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Santri</th>
                        <th class="py-3.5 px-4">Jenis Pelanggaran</th>
                        <th class="py-3.5 px-4">Tingkat</th>
                        <th class="py-3.5 px-4">Tanggal & Keterangan</th>
                        <th class="py-3.5 px-4">Tindakan Pembinaan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                    @forelse($pelanggarans as $pl)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                            <td class="py-3.5 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                                {{ $pl->santri?->nama }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-zinc-800 dark:text-zinc-200">{{ $pl->jenisPelanggaran?->nama }}</span>
                                <span class="text-xs text-zinc-400 block">{{ $pl->jenisPelanggaran?->kategori }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @php $tingkat = $pl->jenisPelanggaran?->tingkat; @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $tingkat === 'Berat' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($tingkat === 'Sedang' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                                    {{ $tingkat }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-zinc-600 dark:text-zinc-400">
                                <div>{{ $pl->tanggal->translatedFormat('d M Y') }}</div>
                                <div class="text-zinc-500 mt-0.5">{{ $pl->keterangan }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if($pl->pembinaan)
                                    <div class="text-emerald-700 dark:text-emerald-300 font-medium">
                                        ✓ {{ $pl->pembinaan->tindakan }}
                                    </div>
                                    <div class="text-[11px] text-zinc-400">Hasil: {{ $pl->pembinaan->hasil }}</div>
                                @else
                                    <span class="text-amber-600 font-medium italic">Belum dibina</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <flux:button size="xs" variant="ghost" icon="hand-thumb-up" wire:click="openPembinaan({{ $pl->id }})">
                                        + Pembinaan
                                    </flux:button>
                                    <flux:button size="xs" variant="ghost" icon="trash" wire:click="deletePelanggaran({{ $pl->id }})" wire:confirm="Hapus catatan pelanggaran ini?">
                                        Hapus
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-zinc-400">
                                Alhamdulillah, tidak ada catatan pelanggaran santri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
            {{ $pelanggarans->links() }}
        </div>
    </div>

    <!-- Modal Catat Pelanggaran -->
    <flux:modal wire:model="showPelanggaranModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Catat Pelanggaran Santri</flux:heading>
            <flux:text class="text-xs">Dokumentasikan insiden pelanggaran tata tertib pondok.</flux:text>
        </div>

        <form wire:submit="savePelanggaran" class="space-y-4">
            <flux:field>
                <flux:label>Pilih Santri</flux:label>
                <flux:select wire:model="santri_id" required>
                    @foreach($santriList as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Bentuk Pelanggaran</flux:label>
                <flux:select wire:model="jenis_pelanggaran_id" required>
                    @foreach($jenisList as $jp)
                        <option value="{{ $jp->id }}">{{ $jp->nama }} [{{ $jp->tingkat }} - {{ $jp->kategori }}]</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Tanggal Kejadian</flux:label>
                <flux:input type="date" wire:model="tanggal" required />
            </flux:field>

            <flux:field>
                <flux:label>Kronologi / Keterangan</flux:label>
                <flux:textarea wire:model="keterangan" rows="2" placeholder="Jelaskan detail kejadian pelanggaran..." required />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showPelanggaranModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Catatan</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Tindak Lanjut Pembinaan -->
    <flux:modal wire:model="showPembinaanModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Tindak Lanjut Pembinaan (BK)</flux:heading>
            <flux:text class="text-xs">Catat bimbingan, nasehat, dan evaluasi hasil pembinaan santri.</flux:text>
        </div>

        <form wire:submit="savePembinaan" class="space-y-4">
            <flux:field>
                <flux:label>Tindakan Pembinaan / Sanksi Edukatif</flux:label>
                <flux:textarea wire:model="tindakan" rows="2" placeholder="Contoh: Nasihat dari asatidz, membaca istighfar, piket masjid..." required />
            </flux:field>

            <flux:field>
                <flux:label>Hasil Evaluasi Santri</flux:label>
                <flux:textarea wire:model="hasil" rows="2" placeholder="Contoh: Santri kooperatif, berjanji tidak mengulangi..." required />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showPembinaanModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Pembinaan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

