<?php

namespace Tests\Feature;

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Tests\TestCase;

class UserControllerLoginTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi alur login berhasil bagi pengguna terdaftar dengan kredensial valid
   * dan status email terverifikasi hingga redirect ke halaman beranda produk.
   *
   * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
   * 1. Stub ($verifiedUserStub) -> Menyediakan respons tetap (true) pada pemanggilan
   *    hasVerifiedEmail() tanpa bergantung pada pengecekan timestamp autentikasi asli.
   * 2. Mock ($guardMock) -> Mensimulasikan perilaku guard 'web' sekaligus memverifikasi
   *    interaksi bahwa attempt() dipanggil tepat 1 kali dengan kredensial tervalidasi.
   * 
   * HOW TO RUN:
   * php artisan test --filter=UserControllerLoginTest
   */
  public function test_login_redirects_to_home_when_credentials_valid_and_email_verified(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan data user di database, Stub, Mock, dan payload
    // =====================================================================
    // Membuat record user terdaftar di database agar lolos pengecekan User::where('email', ...)
    User::factory()->create([
      'name'  => 'Budi Santoso',
      'email' => 'budi@webmail.umm.ac.id',
    ]);

    // Test Double 1 (Stub): Objek user minimal dengan respons tetap hasVerifiedEmail() = true
    $verifiedUserStub = new class implements Authenticatable {
      public function hasVerifiedEmail(): bool { return true; }
      public function getAuthIdentifierName(): string { return 'id'; }
      public function getAuthIdentifier(): mixed { return 1; }
      public function getAuthPassword(): string { return ''; }
      public function getAuthPasswordName(): string { return 'password'; }
      public function getRememberToken(): ?string { return null; }
      public function setRememberToken($value): void {}
      public function getRememberTokenName(): string { return ''; }
    };

    // Kredensial masukan yang akan dikirimkan dan diverifikasi pada guard
    $credentials = [
      'email'    => 'budi@webmail.umm.ac.id',
      'password' => 'password123',
    ];

    // Test Double 2 (Mock): Memverifikasi interaksi attempt() & user() pada guard 'web'
    $guardMock = Mockery::mock(StatefulGuard::class);
    $guardMock->shouldReceive('check')
        ->zeroOrMoreTimes()
        ->andReturn(false);
    $guardMock->shouldReceive('guest')
        ->zeroOrMoreTimes()
        ->andReturn(true);
    $guardMock->shouldReceive('attempt')
        ->once()
        ->with($credentials)
        ->andReturn(true);
    $guardMock->shouldReceive('user')
        ->once()
        ->andReturn($verifiedUserStub);

    // Driver guard 'web' via Auth::extend() agar AuthManager asli
    // tetap berjalan normal tanpa merusak array internal $guards pada AuthManager
    Auth::extend('session', fn () => $guardMock);
    Auth::forgetGuards();

    // =====================================================================
    // Act: Mengirimkan HTTP POST request ke endpoint login
    // =====================================================================
    $response = $this->post(action([UserController::class, 'login']), $credentials);

    // =====================================================================
    // Assert: Memverifikasi redirect halaman tujuan dan flash message sukses
    // =====================================================================
    $response->assertStatus(302);
    $response->assertRedirect(route('product.index', ['view_type' => 'home']));
    $response->assertSessionHas('toast_success', 'Welcome back! Budi Santoso!');
  }
}