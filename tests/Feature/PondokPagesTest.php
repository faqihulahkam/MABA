<?php

use App\Models\User;

beforeEach(function () {
    $this->seed();
    $this->user = User::where('email', 'admin@pondok.id')->first();
});

test('guest is redirected to login for all pondok pages', function (string $route) {
    $response = $this->get(route($route));
    $response->assertRedirect(route('login'));
})->with([
    'santri.index',
    'pendaftaran.index',
    'tahfidz.index',
    'akademik.index',
    'absensi.index',
    'keuangan.index',
    'kedisiplinan.index',
    'informasi.index',
]);

test('authenticated admin can access all pondok pages', function (string $route) {
    $this->actingAs($this->user);

    $response = $this->get(route($route));
    $response->assertOk();
})->with([
    'santri.index',
    'pendaftaran.index',
    'tahfidz.index',
    'akademik.index',
    'absensi.index',
    'keuangan.index',
    'kedisiplinan.index',
    'informasi.index',
]);
