<?php

use App\Models\JenisTagihan;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\Tagihan;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Keuangan & SPP - SIM-Pondok')] class extends Component {
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    // Modal Buat Tagihan
    public bool $showTagihanModal = false;
    public ?int $santri_id = null;
    public ?int $jenis_tagihan_id = null;
    public float $jumlah = 450000;
    public string $tanggal_jatuh_tempo = '';

    // Modal Pembayaran
    public bool $showBayarModal = false;
    public ?int $selectedTagihanId = null;
    public float $jumlah_bayar = 0;
    public string $metode = 'Transfer Bank BSI';
    public string $tanggal_bayar = '';

    public function openCreateTagihan(): void
    {
        $this->santri_id = Santri::first()?->id;
        $this->jenis_tagihan_id = JenisTagihan::first()?->id;
        $this->jumlah = 450000;
        $this->tanggal_jatuh_tempo = date('Y-m-10', strtotime('+1 month'));
        $this->showTagihanModal = true;
    }

    public function saveTagihan(): void
    {
        $this->validate([
            'santri_id' => ['required', 'exists:santri,id'],
            'jenis_tagihan_id' => ['required', 'exists:jenis_tagihan,id'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
            'tanggal_jatuh_tempo' => ['required', 'date'],
        ]);

        Tagihan::create([
            'santri_id' => $this->santri_id,
            'jenis_tagihan_id' => $this->jenis_tagihan_id,
            'jumlah' => $this->jumlah,
            'tanggal_jatuh_tempo' => $this->tanggal_jatuh_tempo,
            'status' => 'belum_lunas',
        ]);

        $this->showTagihanModal = false;
        Flux::toast(variant: 'success', text: 'Tagihan baru berhasil dibuat.');
    }

    public function openBayar(int $tagihanId): void
    {
        $tagihan = Tagihan::findOrFail($tagihanId);
        $this->selectedTagihanId = $tagihan->id;
        $this->jumlah_bayar = (float) $tagihan->jumlah;
        $this->metode = 'Transfer Bank BSI';
        $this->tanggal_bayar = date('Y-m-d H:i:s');
        $this->showBayarModal = true;
    }

    public function savePembayaran(): void
    {
        $this->validate([
            'selectedTagihanId' => ['required', 'exists:tagihan,id'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1000'],
            'metode' => ['required', 'string'],
        ]);

        $tagihan = Tagihan::findOrFail($this->selectedTagihanId);

        Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'verifikator_id' => Auth::id(),
            'jumlah_bayar' => $this->jumlah_bayar,
            'tanggal_bayar' => now(),
            'metode' => $this->metode,
            'status' => 'diverifikasi',
        ]);

        $tagihan->update(['status' => 'lunas']);

        $this->showBayarModal = false;
        Flux::toast(variant: 'success', text: 'Pembayaran syahriyah berhasil diverifikasi.');
    }

    public function deleteTagihan(int $id): void
    {
        Tagihan::findOrFail($id)->delete();
        Flux::toast(variant: 'success', text: 'Tagihan berhasil dihapus.');
    }

    public function with(): array
    {
        $query = Tagihan::with(['santri', 'jenisTagihan', 'pembayaran'])
            ->when($this->search, function ($q) {
                $q->whereHas('santri', fn ($sq) => $sq->where('nama', 'like', "%{$this->search}%"));
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest();

        return [
            'tagihans' => $query->paginate(10),
            'santriList' => Santri::where('status', 'aktif')->orderBy('nama')->get(),
            'jenisList' => JenisTagihan::all(),
            'totalNominal' => Tagihan::sum('jumlah'),
            'totalLunas' => Tagihan::where('status', 'lunas')->sum('jumlah'),
            'totalPending' => Tagihan::where('status', 'belum_lunas')->sum('jumlah'),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                <span>Keuangan & Administrasi</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Keuangan & Syahriyah (SPP) Pondok
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Kelola tagihan bulanan syahriyah, uang konsumsi dapur, dan verifikasi bukti transfer.
            </p>
        </div>
        <div>
            <flux:button variant="primary" icon="plus" wire:click="openCreateTagihan">
                + Buat Tagihan Baru
            </flux:button>
        </div>
    </div>

    <!-- Stats Keuangan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Total Akumulasi Tagihan</div>
            <div class="text-2xl font-bold text-zinc-900 dark:text-zinc-100 mt-1">Rp {{ number_format($totalNominal, 0, ',', '.') }}</div>
        </div>
        <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Penerimaan Terverifikasi (Lunas)</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
        </div>
        <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Tunggakan Belum Lunas</div>
            <div class="text-2xl font-bold text-rose-600 dark:text-rose-400 mt-1">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Table Tagihan -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="p-4 border-b border-zinc-200 dark:border-zinc-800 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama santri..." icon="magnifying-glass" />
            <flux:select wire:model.live="filterStatus" placeholder="Semua Status">
                <option value="">Semua Status</option>
                <option value="lunas">Lunas</option>
                <option value="belum_lunas">Belum Lunas</option>
            </flux:select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Santri</th>
                        <th class="py-3.5 px-4">Jenis Tagihan</th>
                        <th class="py-3.5 px-4">Nominal</th>
                        <th class="py-3.5 px-4">Jatuh Tempo</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Riwayat Pembayaran</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                    @forelse($tagihans as $t)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                            <td class="py-3.5 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                                {{ $t->santri?->nama }}
                            </td>
                            <td class="py-3.5 px-4 text-emerald-700 dark:text-emerald-300">
                                {{ $t->jenisTagihan?->nama }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-zinc-900 dark:text-zinc-100 font-mono">
                                Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-zinc-500">
                                {{ $t->tanggal_jatuh_tempo->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $t->status === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if($t->pembayaran->isNotEmpty())
                                    @php $p = $t->pembayaran->first(); @endphp
                                    <div class="text-[11px] text-zinc-600 dark:text-zinc-400">
                                        <span class="text-emerald-600 font-medium">{{ $p->metode }}</span> • {{ $p->tanggal_bayar->translatedFormat('d M Y') }}
                                    </div>
                                @else
                                    <span class="text-zinc-400 italic">Belum ada bayar</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($t->status !== 'lunas')
                                        <flux:button size="xs" variant="primary" icon="banknotes" wire:click="openBayar({{ $t->id }})">
                                            Bayar
                                        </flux:button>
                                    @endif
                                    <flux:button size="xs" variant="ghost" icon="trash" wire:click="deleteTagihan({{ $t->id }})" wire:confirm="Hapus tagihan ini?">
                                        Hapus
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-zinc-400">
                                Belum ada data tagihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
            {{ $tagihans->links() }}
        </div>
    </div>

    <!-- Modal Tambah Tagihan -->
    <flux:modal wire:model="showTagihanModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Buat Tagihan Santri</flux:heading>
            <flux:text class="text-xs">Terbitkan tagihan baru untuk syahriyah bulanan atau biaya asrama.</flux:text>
        </div>

        <form wire:submit="saveTagihan" class="space-y-4">
            <flux:field>
                <flux:label>Pilih Santri</flux:label>
                <flux:select wire:model="santri_id" required>
                    @foreach($santriList as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Jenis Tagihan</flux:label>
                <flux:select wire:model="jenis_tagihan_id" required>
                    @foreach($jenisList as $jt)
                        <option value="{{ $jt->id }}">{{ $jt->nama }} ({{ $jt->kategori }})</option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Nominal Tagihan (Rp)</flux:label>
                <flux:input type="number" step="1000" wire:model="jumlah" required />
            </flux:field>

            <flux:field>
                <flux:label>Tanggal Jatuh Tempo</flux:label>
                <flux:input type="date" wire:model="tanggal_jatuh_tempo" required />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showTagihanModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Terbitkan Tagihan</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Verifikasi Bayar -->
    <flux:modal wire:model="showBayarModal" class="space-y-6 max-w-md">
        <div>
            <flux:heading size="lg">Verifikasi Pembayaran Syahriyah</flux:heading>
            <flux:text class="text-xs">Konfirmasi pembayaran santri dan pilih metode pembayaran.</flux:text>
        </div>

        <form wire:submit="savePembayaran" class="space-y-4">
            <flux:field>
                <flux:label>Jumlah Dibayar (Rp)</flux:label>
                <flux:input type="number" step="1000" wire:model="jumlah_bayar" required />
            </flux:field>

            <flux:field>
                <flux:label>Metode Pembayaran</flux:label>
                <flux:select wire:model="metode">
                    <option value="Transfer Bank BSI">Transfer Bank BSI</option>
                    <option value="Tunai / Kasir Bendahara">Tunai / Kasir Bendahara</option>
                    <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                </flux:select>
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showBayarModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Verifikasi Lunas</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

