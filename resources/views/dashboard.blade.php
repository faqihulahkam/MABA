<x-layouts::app :title="__('Dashboard Mahad Abdurrahman bin Auf')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <!-- Banner Sambutan & Status Tahun Ajaran -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-800 via-teal-800 to-emerald-950 p-6 text-white shadow-lg">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-200">
                        <span class="inline-block size-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Tahun Ajaran: {{ $tahunAktif?->nama ?? 'Belum Aktif' }}
                    </div>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight">
                        Assalamu'alaikum, {{ auth()->user()->name }}
                    </h1>
                    <p class="mt-1 text-sm text-emerald-100 max-w-2xl">
                        Selamat datang di Sistem Informasi Mahad Abdurrahman bin Auf. Pantau perkembangan hafalan santri, kegiatan akademik, kedisiplinan, dan administrasi pesantren dengan mudah.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo-mahad.png') }}"
                        alt="Logo Ma'had"
                        class="size-12 rounded-xl object-contain bg-white/95 p-1 shadow-md border border-white/20 hidden sm:block"
                    />
                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-3.5 py-2 text-xs font-medium backdrop-blur-sm border border-white/15">
                        <svg class="size-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>
            <!-- Islamic Geometric Pattern Overlay -->
            <div class="absolute -right-8 -bottom-10 opacity-10 pointer-events-none">
                <svg width="240" height="240" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L15 8L22 9L17 14L18 21L12 17.5L6 21L7 14L2 9L9 8L12 2Z"/>
                </svg>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
                <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                    <span class="text-xs font-medium">Santri Aktif</span>
                    <div class="p-1.5 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $stats['total_santri'] }}</span>
                    <span class="text-xs text-zinc-500">santri</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
                <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                    <span class="text-xs font-medium">Asatidz / Guru</span>
                    <div class="p-1.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $stats['total_ustaz'] }}</span>
                    <span class="text-xs text-zinc-500">asatidz</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
                <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                    <span class="text-xs font-medium">Kelas Halaqah</span>
                    <div class="p-1.5 rounded-md bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $stats['total_kelas'] }}</span>
                    <span class="text-xs text-zinc-500">ruang</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
                <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                    <span class="text-xs font-medium">Setoran Tahfidz</span>
                    <div class="p-1.5 rounded-md bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">{{ $stats['total_tahfidz'] }}</span>
                    <span class="text-xs text-zinc-500">riwayat</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs">
                <div class="flex items-center justify-between text-zinc-500 dark:text-zinc-400">
                    <span class="text-xs font-medium">Tagihan Belum Lunas</span>
                    <div class="p-1.5 rounded-md bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl font-bold tracking-tight text-rose-600 dark:text-rose-400">{{ $stats['tagihan_pending'] }}</span>
                    <span class="text-xs text-zinc-500">santri</span>
                </div>
            </div>
        </div>

        <!-- Grid 2 Kolom: Tahfidz & Data Santri -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Setoran Tahfidz Terbaru -->
            <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-zinc-100 dark:border-zinc-800">
                        <div class="flex items-center gap-2">
                            <span class="p-1 rounded-md bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </span>
                            <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-sm">Setoran Tahfidz Al-Qur'an Terbaru</h2>
                        </div>
                        <span class="text-xs text-zinc-400">Juz 30</span>
                    </div>

                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80 mt-2">
                        @forelse($setoranTahfidzTerbaru as $setoran)
                            <div class="py-3 flex items-center justify-between">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100 truncate">
                                        {{ $setoran->santri?->nama }}
                                    </div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400 flex items-center gap-2 mt-0.5">
                                        <span class="font-semibold text-emerald-600 dark:text-emerald-400">Surah {{ $setoran->surah?->nama }}</span>
                                        <span>• Ayat {{ $setoran->ayat_mulai }} - {{ $setoran->ayat_selesai }}</span>
                                        <span>• Ust. {{ $setoran->ustaz?->nama }}</span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50">
                                        {{ $setoran->status }}
                                    </span>
                                    <div class="text-[11px] text-zinc-400 mt-1">
                                        {{ $setoran->tanggal->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-zinc-400">
                                Belum ada riwayat setoran tahfidz.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Santri Terbaru -->
            <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-zinc-100 dark:border-zinc-800">
                        <div class="flex items-center gap-2">
                            <span class="p-1 rounded-md bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </span>
                            <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-sm">Daftar Santri Aktif</h2>
                        </div>
                        <span class="text-xs text-zinc-400">Terdaftar</span>
                    </div>

                    <div class="divide-y divide-zinc-100 dark:divide-zinc-800/80 mt-2">
                        @forelse($santriTerbaru as $s)
                            <div class="py-3 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="size-9 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 font-bold flex items-center justify-center text-xs">
                                        {{ Str::substr($s->nama, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $s->nama }}</div>
                                        <div class="text-xs text-zinc-500">NIS: {{ $s->nis }} • {{ $s->kelas?->nama_kelas ?? 'Belum ada kelas' }}</div>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-zinc-400">
                                Belum ada santri terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid 2 Kolom: Pengumuman & Berita Pondok -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Pengumuman Pondok -->
            <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 shadow-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <div class="flex items-center gap-2">
                        <span class="p-1 rounded-md bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300">
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        </span>
                        <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-sm">Pengumuman & Agenda</h2>
                    </div>
                    <span class="text-xs text-zinc-400">Warta</span>
                </div>

                <div class="space-y-3 mt-3">
                    @forelse($pengumumanList as $p)
                        <div class="p-3 rounded-xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800">
                            <div class="flex items-center justify-between text-xs text-zinc-400 mb-1">
                                <span>Oleh: {{ $p->user?->name }}</span>
                                <span>{{ $p->tanggal_publikasi->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $p->judul }}</h3>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1 line-clamp-2">{{ $p->isi }}</p>
                        </div>
                    @empty
                        <div class="py-8 text-center text-sm text-zinc-400">
                            Belum ada pengumuman.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Berita & Kabar Mahad -->
            <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-5 shadow-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <div class="flex items-center gap-2">
                        <span class="p-1 rounded-md bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300">
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </span>
                        <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-sm">Berita & Prestasi Mahad</h2>
                    </div>
                    <span class="text-xs text-zinc-400">Kabar</span>
                </div>

                <div class="space-y-3 mt-3">
                    @forelse($beritaList as $b)
                        <div class="p-3 rounded-xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800">
                            <div class="flex items-center justify-between text-xs text-zinc-400 mb-1">
                                <span>Oleh: {{ $b->user?->name }}</span>
                                <span>{{ $b->tanggal_publikasi->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $b->judul }}</h3>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1 line-clamp-2">{{ $b->isi }}</p>
                        </div>
                    @empty
                        <div class="py-8 text-center text-sm text-zinc-400">
                            Belum ada berita.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
