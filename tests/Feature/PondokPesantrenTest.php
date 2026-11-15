<?php

use App\Models\Kamar;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pendaftaran;
use App\Models\Role;
use App\Models\Santri;
use App\Models\Surah;
use App\Models\Tagihan;
use App\Models\Tahfidz;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\Ustaz;
use App\Models\WaliSantri;

test('seeder populates users, roles, and core pondok master data', function () {
    $this->seed();

    expect(User::where('email', 'admin@pondok.id')->exists())->toBeTrue();
    expect(Role::where('name', 'Admin Pondok')->exists())->toBeTrue();
    expect(TahunAjaran::where('is_active', true)->exists())->toBeTrue();
    expect(Surah::count())->toBeGreaterThanOrEqual(37);
    expect(Kamar::count())->toBeGreaterThanOrEqual(3);
    expect(Kelas::count())->toBeGreaterThanOrEqual(3);
    expect(Santri::count())->toBeGreaterThanOrEqual(2);
    expect(Ustaz::count())->toBeGreaterThanOrEqual(2);
    expect(WaliSantri::count())->toBeGreaterThanOrEqual(1);
    expect(Tahfidz::count())->toBeGreaterThanOrEqual(2);
    expect(Tagihan::count())->toBeGreaterThanOrEqual(2);
    expect(Pendaftaran::count())->toBeGreaterThanOrEqual(1);
    expect(Pelanggaran::count())->toBeGreaterThanOrEqual(1);
});

test('santri relationships with wali, and tahfidz work correctly', function () {
    $this->seed();

    $santri = Santri::with(['wali', 'tahfidz', 'kelas', 'tagihan'])->first();

    expect($santri)->not->toBeNull();
    expect($santri->wali)->not->toBeEmpty();
    expect($santri->tahfidz)->not->toBeEmpty();
    expect($santri->kelas)->not->toBeNull();
    expect($santri->tagihan)->not->toBeEmpty();
});

test('tahfidz belongs to santri, ustaz, and surah', function () {
    $this->seed();

    $tahfidz = Tahfidz::with(['santri', 'ustaz', 'surah'])->first();

    expect($tahfidz)->not->toBeNull();
    expect($tahfidz->santri)->toBeInstanceOf(Santri::class);
    expect($tahfidz->ustaz)->toBeInstanceOf(Ustaz::class);
    expect($tahfidz->surah)->toBeInstanceOf(Surah::class);
});

test('tagihan and pembayaran relationship works', function () {
    $this->seed();

    $tagihan = Tagihan::where('status', 'lunas')->with('pembayaran')->first();

    expect($tagihan)->not->toBeNull();
    expect($tagihan->pembayaran)->not->toBeEmpty();
    expect($tagihan->pembayaran->first()->verifikator)->toBeInstanceOf(User::class);
});
