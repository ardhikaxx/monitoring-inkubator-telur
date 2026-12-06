<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard page renders all required monitoring sections for authenticated users', function () {
    $user = User::factory()->create(['nama_lengkap' => 'Operator Uji']);

    $response = $this->actingAs($user)
        ->withSession(['authenticated_user_id' => $user->id])
        ->get(route('dashboard'));

    expect($response->headers->get('Cache-Control'))
        ->toContain('no-store')
        ->toContain('no-cache')
        ->toContain('must-revalidate');

    $response->assertSuccessful()
        ->assertSee('Operator Uji')
        ->assertSee('Sistem Monitoring Inkubator Telur Bebek Berbasis IoT')
        ->assertDontSee('Selamat Datang di')
        ->assertDontSee('DuckySense')
        ->assertDontSee('ESP32 Connected')
        ->assertDontSee('js-hero-conn-badge')
        ->assertDontSee('Sedang Beroperasi')
        ->assertDontSee('Data Simulasi')
        ->assertDontSee('Perangkat Aktif')
        ->assertDontSee('Node ESP32-DevKit')
        ->assertSee('37.5°C')
        ->assertSee('65%')
        ->assertSee('12 ppm')
        ->assertSee('NORMAL')
        ->assertSee('Monitoring Suhu &amp; Kelembapan', false)
        ->assertSee('Monitoring Gas Amonia')
        ->assertDontSee('Sensor Iklim')
        ->assertDontSee('<span>MQ-135</span>', false)
        ->assertDontSee('memerlukan proses kalibrasi')
        ->assertSee('Grafik Riwayat Sensor')
        ->assertSee('1 Jam')
        ->assertSee('24 Jam')
        ->assertSee('Status Perangkat IoT')
        ->assertSee('DS-INC01-ESP32')
        ->assertSee('Aktivitas Monitoring Terbaru')
        ->assertSee('Lihat Semua Riwayat')
        ->assertDontSee('Kondisi Inkubator')
        ->assertDontSee('Notifikasi &amp; Peringatan Sensor', false)
        ->assertDontSee('#monitoring-sensor')
        ->assertDontSee('#grafik-sensor')
        ->assertDontSee('mobileSidebarOffcanvas')
        ->assertSee('ds-mobile-capsule-nav')
        ->assertDontSee('Jeda Simulasi Live')
        ->assertDontSee('Versi 1.0.0')
        ->assertDontSee('ds-footer-version')
        ->assertSee('&copy; 2026 Sistem Monitoring Inkubator Telur Bebek Berbasis IoT', false);
});

test('remaining supporting frontend routes render successfully for authenticated users', function (string $routeName, string $expectedTitle) {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->withSession(['authenticated_user_id' => $user->id])
        ->get(route($routeName));

    $response->assertSuccessful()
        ->assertSee($expectedTitle)
        ->assertSee('Sistem Monitoring')
        ->assertDontSee('DuckySense')
        ->assertDontSee('Kontrol Simulasi Preview');
})->with([
    'riwayat monitoring' => ['monitoring.riwayat', 'Riwayat Monitoring'],
    'pengaturan' => ['pengaturan', 'Pengaturan'],
]);

test('history page includes numeric pagination container', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['authenticated_user_id' => $user->id])
        ->get(route('monitoring.riwayat'))
        ->assertSuccessful()
        ->assertDontSee('Data Simulasi')
        ->assertSee('historyPaginationList')
        ->assertSee('historyPaginationInfo');
});

test('removed sensor and grafik pages are not accessible', function (string $uri) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['authenticated_user_id' => $user->id])
        ->get($uri)
        ->assertNotFound();
})->with([
    '/monitoring-sensor',
    '/grafik-sensor',
]);

test('frontend css uses solid palette colors with zero gradients', function () {
    $cssPath = public_path('css/dashboard.css');
    $authCssPath = public_path('css/auth.css');
    $jsPath = public_path('js/dashboard.js');
    $authJsPath = public_path('js/auth.js');

    expect(file_exists($cssPath))->toBeTrue()
        ->and(file_exists($authCssPath))->toBeTrue()
        ->and(file_exists($jsPath))->toBeTrue()
        ->and(file_exists($authJsPath))->toBeTrue();

    $css = file_get_contents($cssPath);
    $authCss = file_get_contents($authCssPath);

    foreach ([$css, $authCss] as $stylesheet) {
        expect($stylesheet)
            ->toContain('#BF7C52')
            ->toContain('#D15102')
            ->toContain('#C4835A')
            ->toContain('#F07529')
            ->toContain('#B35419')
            ->toContain('#F5F5F5')
            ->toContain('#252525')
            ->not->toContain('linear-gradient')
            ->not->toContain('radial-gradient')
            ->not->toContain('conic-gradient');
    }
});
