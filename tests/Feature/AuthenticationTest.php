<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('users table contains only required columns', function () {
    $columns = Schema::getColumnListing('users');

    expect($columns)->toEqualCanonicalizing([
        'id',
        'nama_lengkap',
        'pin',
        'created_at',
        'updated_at',
    ]);
});

test('database seeder creates initial administrator with hashed pin without duplicating records', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe(1);

    $admin = User::query()->first();

    expect($admin)->not->toBeNull()
        ->and($admin->nama_lengkap)->toBe('admin')
        ->and($admin->pin)->not->toBe('4444')
        ->and(Hash::check('4444', $admin->pin))->toBeTrue();
});

test('guests are redirected to login when accessing protected routes', function (string $routeName) {
    $this->get(route($routeName))
        ->assertRedirect(route('login'));
})->with([
    'dashboard' => 'dashboard',
    'riwayat' => 'monitoring.riwayat',
    'pengaturan' => 'pengaturan',
]);

test('login page renders expected system identity and four pin inputs', function () {
    $this->get(route('login'))
        ->assertSuccessful()
        ->assertSee('Sistem Monitoring')
        ->assertSee('Inkubator Telur Bebek Berbasis IoT')
        ->assertDontSee('DuckySense')
        ->assertDontSee('Pemantauan Suhu, Kelembapan')
        ->assertDontSee('Akses Dashboard Terlindungi PIN 4 Digit')
        ->assertSee('Selamat Datang Kembali')
        ->assertSee('Nama Lengkap')
        ->assertSee('Masukkan nama lengkap Anda')
        ->assertSee('PIN Keamanan')
        ->assertSee('id="pinDigit1"', false)
        ->assertSee('id="pinDigit2"', false)
        ->assertSee('id="pinDigit3"', false)
        ->assertSee('id="pinDigit4"', false)
        ->assertSee('Masuk ke Dashboard');
});

test('authenticated users visiting login are redirected to dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withSession(['authenticated_user_id' => $user->id])
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

test('user can login with valid full name and 4-digit pin and session is regenerated', function () {
    $user = User::factory()->create([
        'nama_lengkap' => 'admin',
        'pin' => Hash::make('4444'),
    ]);

    $this->startSession();
    $initialSessionId = session()->getId();

    $response = $this->post(route('login.process'), [
        'nama_lengkap' => '  ADMIN  ',
        'pin' => '4444',
    ]);

    $response->assertRedirect(route('dashboard'))
        ->assertSessionHas('login_success');

    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($initialSessionId)
        ->and(session('authenticated_user_id'))->toBe($user->id);
});

test('leading zero pin such as 0123 is preserved and authenticated accurately', function () {
    $user = User::factory()->create([
        'nama_lengkap' => 'Operator Malam',
        'pin' => Hash::make('0123'),
    ]);

    $response = $this->post(route('login.process'), [
        'nama_lengkap' => 'Operator Malam',
        'pin' => '0123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('login rejects invalid pin or unknown user with generic message and never flashes pin', function (string $nama, string $pin) {
    User::factory()->create([
        'nama_lengkap' => 'admin',
        'pin' => Hash::make('4444'),
    ]);

    $response = $this->from(route('login'))->post(route('login.process'), [
        'nama_lengkap' => $nama,
        'pin' => $pin,
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('auth')
        ->assertSessionMissing('_old_input.pin');

    $errors = session('errors');
    expect($errors->first('auth'))->toBe('Nama lengkap atau PIN yang Anda masukkan tidak sesuai.');

    $this->assertGuest();
})->with([
    'wrong pin for valid user' => ['admin', '9999'],
    'unregistered user' => ['Pengguna Tidak Terdaftar', '4444'],
]);

test('login validation rejects malformed full name and non-4-digit pin without flashing pin', function (array $payload, string $expectedErrorField) {
    $response = $this->from(route('login'))->post(route('login.process'), $payload);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors($expectedErrorField)
        ->assertSessionMissing('_old_input.pin');

    $this->assertGuest();
})->with([
    'empty name' => [['nama_lengkap' => '   ', 'pin' => '4444'], 'nama_lengkap'],
    'short pin' => [['nama_lengkap' => 'admin', 'pin' => '123'], 'pin'],
    'non numeric pin' => [['nama_lengkap' => 'admin', 'pin' => '12ab'], 'pin'],
]);

test('login attempts are rate limited per full name and ip address', function () {
    User::factory()->create([
        'nama_lengkap' => 'admin',
        'pin' => Hash::make('4444'),
    ]);

    $throttleKey = 'admin|127.0.0.1';
    RateLimiter::clear($throttleKey);

    for ($i = 0; $i < 5; $i++) {
        $this->from(route('login'))->post(route('login.process'), [
            'nama_lengkap' => 'admin',
            'pin' => '0000',
        ])->assertRedirect(route('login'));
    }

    $blockedResponse = $this->from(route('login'))->post(route('login.process'), [
        'nama_lengkap' => 'admin',
        'pin' => '4444',
    ]);

    $blockedResponse->assertRedirect(route('login'))
        ->assertSessionHasErrors('auth');

    expect(session('errors')->first('auth'))->toContain('Terlalu banyak percobaan login.');
    $this->assertGuest();

    RateLimiter::clear($throttleKey);
});

test('logout requires post method and invalidates session completely', function () {
    $user = User::factory()->create();

    $this->get('/logout')->assertMethodNotAllowed();

    $this->actingAs($user)
        ->withSession(['authenticated_user_id' => $user->id])
        ->post(route('logout'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Anda berhasil keluar dari sistem.');

    $this->assertGuest();

    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});
