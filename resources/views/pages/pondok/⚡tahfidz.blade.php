<?php

use App\Models\Santri;
use App\Models\Surah;
use App\Models\Tahfidz;
use App\Models\Ustaz;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Tahfidz Al-Qur\'an - SIM-Pondok')] class extends Component {
    use WithPagination;

    public string $search = '';
    public string $filterSurah = '';

    // Modal state
    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $santri_id = null;
    public ?int $ustaz_id = null;
    public ?int $surah_id = null;
    public int $ayat_mulai = 1;
    public int $ayat_selesai = 10;
    public string $tanggal = '';
    public string $status = 'Mumtaz (Sangat Baik)';
    public string $catatan = '';

    public function rules(): array
    {
        return [
            'santri_id' => ['required', 'exists:santri,id'],
            'ustaz_id' => ['required', 'exists:ustaz,id'],
            'surah_id' => ['required', 'exists:surah,id'],
            'ayat_mulai' => ['required', 'integer', 'min:1'],
            'ayat_selesai' => ['required', 'integer', 'min:1', 'gte:ayat_mulai'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    public function openCreateModal(): void
    {
        $this->reset(['editingId', 'santri_id', 'surah_id', 'catatan']);
        $this->ustaz_id = Ustaz::first()?->id;
        $this->surah_id = Surah::first()?->id;
        $this->ayat_mulai = 1;
        $this->ayat_selesai = 10;
        $this->tanggal = date('Y-m-d');
        $this->status = 'Mumtaz (Sangat Baik)';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        Tahfidz::updateOrCreate(
            ['id' => $this->editingId],
            [
                'santri_id' => $this->santri_id,
                'ustaz_id' => $this->ustaz_id,
                'surah_id' => $this->surah_id,
                'ayat_mulai' => $this->ayat_mulai,
                'ayat_selesai' => $this->ayat_selesai,
                'tanggal' => $this->tanggal,
                'status' => $this->status,
                'catatan' => $this->catatan,
            ]
        );

        $this->showModal = false;
        Flux::toast(variant: 'success', text: 'Setoran tahfidz berhasil dicatat.');
    }

    public function delete(int $id): void
    {
        Tahfidz::findOrFail($id)->delete();
        Flux::toast(variant: 'success', text: 'Data setoran berhasil dihapus.');
    }

    public function with(): array
    {
        $query = Tahfidz::with(['santri', 'ustaz', 'surah'])
            ->when($this->search, function ($q) {
                $q->whereHas('santri', fn ($sq) => $sq->where('nama', 'like', "%{$this->search}%"));
            })
            ->when($this->filterSurah, fn ($q) => $q->where('surah_id', $this->filterSurah))
            ->latest('tanggal');

        return [
            'setoranList' => $query->paginate(10),
            'santriList' => Santri::where('status', 'aktif')->orderBy('nama')->get(),
            'ustazList' => Ustaz::orderBy('nama')->get(),
            'surahList' => Surah::orderBy('id')->get(),
            'totalSetoran' => Tahfidz::count(),
            'setoranHariIni' => Tahfidz::whereDate('tanggal', today())->count(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-teal-600 dark:text-teal-400">
                <span>Al-Qur'an & Tahfidz</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                Mutaba'ah & Setoran Tahfidz Al-Qur'an
            </h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                Catat dan pantau capaian hafalan juziyah, kelancaran tajwid, dan mutaba'ah santri harian.
            </p>
        </div>
        <div>
            <flux:button variant="primary" icon="plus" wire:click="openCreateModal">
                Catat Setoran Baru
            </flux:button>
        </div>
    </div>

    <!-- Quick Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Total Riwayat Setoran</div>
            <div class="text-2xl font-bold text-zinc-900 dark:text-zinc-100 mt-1">{{ $totalSetoran }} kali</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Setoran Hari Ini</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $setoranHariIni }} setoran</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Asatidz Pembimbing</div>
            <div class="text-2xl font-bold text-zinc-900 dark:text-zinc-100 mt-1">{{ $ustazList->count() }} Asatidz</div>
        </div>
        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-xs">
            <div class="text-xs text-zinc-400">Daftar Surah Terdata</div>
            <div class="text-2xl font-bold text-zinc-900 dark:text-zinc-100 mt-1">{{ $surahList->count() }} Surah</div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama santri..." icon="magnifying-glass" />
            </div>
            <div>
                <flux:select wire:model.live="filterSurah" placeholder="Semua Surah">
                    <option value="">Semua Surah</option>
                    @foreach($surahList as $sr)
                        <option value="{{ $sr->id }}">Surah {{ $sr->nama }} ({{ $sr->referensi }})</option>
                    @endforeach
                </flux:select>
            </div>
        </div>
    </div>

    <!-- Table Setoran -->
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Santri</th>
                        <th class="py-3.5 px-4">Surah & Ayat</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Asatidz Penguji</th>
                        <th class="py-3.5 px-4">Predikat / Nilai</th>
                        <th class="py-3.5 px-4">Catatan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/80">
                    @forelse($setoranList as $st)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 transition">
                            <td class="py-3.5 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                                {{ $st->santri?->nama }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-emerald-700 dark:text-emerald-300">Surah {{ $st->surah?->nama }}</span>
                                <span class="text-xs text-zinc-400 block">Ayat {{ $st->ayat_mulai }} s/d {{ $st->ayat_selesai }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-zinc-600 dark:text-zinc-400 text-xs">
                                {{ $st->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-zinc-700 dark:text-zinc-300 text-xs">
                                Ust. {{ $st->ustaz?->nama }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
                                    {{ $st->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-zinc-500 max-w-xs truncate">
                                {{ $st->catatan ?: '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <flux:button size="xs" variant="ghost" icon="trash" wire:click="delete({{ $st->id }})" wire:confirm="Hapus catatan setoran ini?">
                                    Hapus
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-zinc-400">
                                Belum ada riwayat setoran tahfidz.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
            {{ $setoranList->links() }}
        </div>
    </div>

    <!-- Modal Input Setoran -->
    <flux:modal wire:model="showModal" class="space-y-6 max-w-lg">
        <div>
            <flux:heading size="lg">Catat Setoran Tahfidz Santri</flux:heading>
            <flux:text class="text-xs">Masukkan rincian ayat yang disetorkan beserta penilaian kelancaran tajwid.</flux:text>
        </div>

        <form wire:submit="save" class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <flux:field>
                    <flux:label>Santri Penyetor</flux:label>
                    <flux:select wire:model="santri_id" placeholder="Pilih Santri" required>
                        <option value="">-- Pilih Santri --</option>
                        @foreach($santriList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                        @endforeach
                    </flux:select>
                    <flux:error name="santri_id" />
                </flux:field>

                <flux:field>
                    <flux:label>Asatidz Pembimbing</flux:label>
                    <flux:select wire:model="ustaz_id" placeholder="Pilih Ustaz" required>
                        <option value="">-- Pilih Ustaz --</option>
                        @foreach($ustazList as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }}</option>
                        @endforeach
                    </flux:select>
                    <flux:error name="ustaz_id" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Surah Al-Qur'an</flux:label>
                <flux:select wire:model="surah_id" placeholder="Pilih Surah" required>
                    <option value="">-- Pilih Surah --</option>
                    @foreach($surahList as $sr)
                        <option value="{{ $sr->id }}">Surah {{ $sr->nama }} ({{ $sr->referensi }}) - {{ $sr->jumlah_ayat }} Ayat</option>
                    @endforeach
                </flux:select>
                <flux:error name="surah_id" />
            </flux:field>

            <div class="grid grid-cols-3 gap-3">
                <flux:field>
                    <flux:label>Ayat Mulai</flux:label>
                    <flux:input type="number" wire:model="ayat_mulai" min="1" required />
                    <flux:error name="ayat_mulai" />
                </flux:field>

                <flux:field>
                    <flux:label>Ayat Selesai</flux:label>
                    <flux:input type="number" wire:model="ayat_selesai" min="1" required />
                    <flux:error name="ayat_selesai" />
                </flux:field>

                <flux:field>
                    <flux:label>Tanggal Setoran</flux:label>
                    <flux:input type="date" wire:model="tanggal" required />
                    <flux:error name="tanggal" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Predikat Kelancaran / Mutaba'ah</flux:label>
                <flux:select wire:model="status">
                    <option value="Mumtaz (Sangat Baik)">Mumtaz (Sangat Baik / Lancar)</option>
                    <option value="Jayyid Jiddan (Baik Sekali)">Jayyid Jiddan (Baik Sekali)</option>
                    <option value="Jayyid (Baik)">Jayyid (Baik)</option>
                    <option value="Maqbul (Cukup)">Maqbul (Cukup)</option>
                    <option value="Perlu Mengulang">Perlu Mengulang (Muroja'ah)</option>
                </flux:select>
                <flux:error name="status" />
            </flux:field>

            <flux:field>
                <flux:label>Catatan Asatidz (Tajwid, Makharijul Huruf, dll)</flux:label>
                <flux:textarea wire:model="catatan" rows="2" placeholder="Catatan perbaikan atau evaluasi tajwid santri..." />
                <flux:error name="catatan" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button variant="ghost" wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" type="submit">Simpan Setoran</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

