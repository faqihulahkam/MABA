<?php

use App\Models\Berita;
use App\Models\Pengumuman;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Pengumuman & Berita - SIM-Pondok')] class extends Component {
    public string $tab = 'pengumuman';

    // Form Pengumuman
    public bool $showPengumumanModal = false;
    public string $judul_pengumuman = '';
    public string $isi_pengumuman = '';

    // Form Berita
    public bool $showBeritaModal = false;
    public string $judul_berita = '';
    public string $isi_berita = '';

    public function openCreatePengumuman(): void
    {
        $this->reset(['judul_pengumuman', 'isi_pengumuman']);
        $this->showPengumumanModal = true;
    }

    public function savePengumuman(): void
    {
        $this->validate([
            'judul_pengumuman' => ['required', 'string', 'max:255'],
            'isi_pengumuman' => ['required', 'string'],
        ]);

        Pengumuman::create([
            'user_id' => Auth::id(),
            'judul' => $this->judul_pengumuman,
            'isi' => $this->isi_pengumuman,
            'status' => 'published',
            'tanggal_publikasi' => now(),
        ]);

        $this->showPengumumanModal = false;
        Flux::toast(variant: 'success', text: 'Pengumuman pondok berhasil diterbitkan.');
    }

    public function deletePengumuman(int $id): void
    {
        Pengumuman::findOrFail($id)->delete();
        Flux::toast(variant: 'success', text: 'Pengumuman dihapus.');
    }

    public function openCreateBerita(): void
    {
        $this->reset(['judul_berita', 'isi_berita']);
        $this->showBeritaModal = true;
    }

    public function saveBerita(): void
    {
        $this->validate([
            'judul_berita' => ['required', 'string', 'max:255'],
            'isi_berita' => ['required', 'string'],
        ]);

        Berita::create([
            'user_id' => Auth::id(),
            'judul' => $this->judul_berita,
            'isi' => $this->isi_berita,
            'status' => 'published',
            'tanggal_publikasi' => now(),
        ]);

        $this->showBeritaModal = false;
        Flux::toast(variant: 'success', text: 'Berita pondok berhasil dipublikasikan.');
    }

    public function deleteBerita(int $id): void
    {
        Berita::findOrFail($id)->delete();
        Flux::toast(variant: 'success', text: 'Berita dihapus.');
    }

    public function with(): array
    {
        return [
            'pengumumans' => Pengumuman::with('user')->latest('tanggal_publikasi')->get(),
            'beritas' => Berita::with(['user', 'galeri'])->latest('tanggal_publikasi')->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-purple-600 dark:text-purple-400">
                <span>Warta & Informasi</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Pengumuman & Berita Pondok
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Publikasikan maklumat penting untuk wali santri serta kabar kegiatan pondok pesantren.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <flux:button variant="ghost" icon="megaphone" wire:click="openCreatePengumuman">
                + Pengumuman
            </flux:button>
            <flux:button variant="primary" icon="newspaper" wire:click="openCreateBerita">
                + Berita Baru
            </flux:button>
        </div>
    </div>

    <!-- Tabs Nav -->
    <div class="flex border-b border-zinc-200 dark:border-zinc-800 gap-6 text-sm font-medium">
        <button wire:click="$set('tab', 'pengumuman')" class="pb-3 border-b-2 {{ $tab === 'pengumuman' ? 'border-emerald-500 text-emerald-600 font-bold' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}">
            Daftar Pengumuman ({{ $pengumumans->count() }})
        </button>
        <button wire:click="$set('tab', 'berita')" class="pb-3 border-b-2 {{ $tab === 'berita' ? 'border-emerald-500 text-emerald-600 font-bold' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}">
            Warta & Berita Kegiatan ({{ $beritas->count() }})
        </button>
    </div>

    @if($tab === 'pengumuman')
        <div class="space-y-4">
            @forelse($pengumumans as $p)
                <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs text-zinc-400 mb-1">
                            <span>Diterbitkan oleh: <strong class="text-zinc-700 dark:text-zinc-300">{{ $p->user?->name }}</strong></span>
                            <span>{{ $p->tanggal_publikasi->translatedFormat('l, d F Y - H:i') }} WIB</span>
                        </div>
                        <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-100 mt-1">{{ $p->judul }}</h2>
                        <p class="text-sm text-zinc-600 dark:text-zinc-300 mt-2 whitespace-pre-line leading-relaxed">{{ $p->isi }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ ucfirst($p->status) }}
                        </span>
                        <flux:button size="xs" variant="ghost" icon="trash" wire:click="deletePengumuman({{ $p->id }})" wire:confirm="Hapus pengumuman ini?">
                            Hapus
                        </flux:button>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-zinc-400">
                    Belum ada pengumuman yang diterbitkan.
                </div>
            @endforelse
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($beritas as $b)
                <div class="p-5 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="text-xs text-zinc-400 mb-1">
                            {{ $b->tanggal_publikasi->translatedFormat('d F Y') }} • Penulis: {{ $b->user?->name }}
                        </div>
                        <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-100 mt-1">{{ $b->judul }}</h2>
                        <p class="text-xs text-zinc-600 dark:text-zinc-300 mt-2 line-clamp-3 leading-relaxed">{{ $b->isi }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
                        <span class="text-xs text-emerald-600 font-medium">Warta Pondok</span>
                        <flux:button size="xs" variant="ghost" icon="trash" wire:click="deleteBerita({{ $b->id }})" wire:confirm="Hapus berita ini?">
                            Hapus
                        </flux:button>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-zinc-400">
                    Belum ada berita kegiatan pondok.
                </div>
            @endforelse
        </div>
    @endif

    <!-- Modal Buat Pengumuman -->
    <flux:modal wire:model="showPengumumanModal" class="space-y-6 max-w-lg">
        <div>
            <flux:heading size="lg">Buat Pengumuman Baru</flux:heading>
            <flux:text class="text-xs">Terbitkan pengumuman resmi dari pesantren.</flux:text>
        </div>

        <form wire:submit="savePengumuman" class="space-y-4">
            <flux:field>
                <flux:label>Judul Pengumuman</flux:label>
                <flux:input wire:model="judul_pengumuman" placeholder="Contoh: Jadwal Libur Maulid Nabi..." required />
            </flux:field>

            <flux:field>
                <flux:label>Isi Lengkap Pengumuman</flux:label>
                <flux:textarea wire:model="isi_pengumuman" rows="4" placeholder="Tuliskan isi maklumat lengkap..." required />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showPengumumanModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Terbitkan</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Modal Buat Berita -->
    <flux:modal wire:model="showBeritaModal" class="space-y-6 max-w-lg">
        <div>
            <flux:heading size="lg">Tulis Berita Kegiatan Baru</flux:heading>
            <flux:text class="text-xs">Publikasikan warta dokumentasi prestasi atau agenda pondok.</flux:text>
        </div>

        <form wire:submit="saveBerita" class="space-y-4">
            <flux:field>
                <flux:label>Judul Berita</flux:label>
                <flux:input wire:model="judul_berita" placeholder="Contoh: Santri Pondok Raih Juara 1 MQK..." required />
            </flux:field>

            <flux:field>
                <flux:label>Ulasan / Isi Berita</flux:label>
                <flux:textarea wire:model="isi_berita" rows="4" placeholder="Tuliskan kronologi dan ulasan kegiatan..." required />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showBeritaModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Publikasikan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

