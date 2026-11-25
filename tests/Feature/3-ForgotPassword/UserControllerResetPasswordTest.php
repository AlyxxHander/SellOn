<?php

namespace Tests\Feature;

use App\Http\Controllers\ForgotPasswordController;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Mockery;
use Tests\TestCase;

class UserControllerResetPasswordTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi alur reset kata sandi berhasil ketika token, email terdaftar, dan
   * konfirmasi password valid, sehingga password diperbarui, event PasswordReset
   * dipicu, dan pengguna diarahkan ke halaman login dengan pesan sukses.
   *
   * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
   * 1. Fake (Event::fake) -> Menggantikan event dispatcher produksi dengan penyimpanan
   *    in-memory agar pemantauan event PasswordReset berjalan cepat dan terisolasi
   *    tanpa mengeksekusi listener eksternal.
   * 2. Mock (Password::shouldReceive) -> Mensimulasikan respons broker reset password
   *    sekaligus memverifikasi interaksi bahwa Password::reset() dipanggil tepat 1 kali
   *    dengan kredensial yang sesuai dan mengeksekusi callback pembaruan user.
   *
   * HOW TO RUN:
   * php artisan test --filter=UserControllerResetPasswordTest
   */
  public function test_reset_updates_password_dispatches_event_and_redirects_to_login(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan data user, Test Double (Fake & Mock), dan payload
    // =====================================================================
    // Membuat record user terdaftar di database agar lolos aturan validasi 'exists:users'
    $user = User::factory()->create([
      'email'          => 'budi@webmail.umm.ac.id',
      'password'       => Hash::make('oldpass123'),
      'remember_token' => null,
    ]);
    // Data payload permintaan reset password yang valid
    $payload = [
      'token'                 => 'valid-reset-token-123',
      'email'                 => 'budi@webmail.umm.ac.id',
      'password'              => 'newpass123',
      'password_confirmation' => 'newpass123',
    ];
    // Test Double 1 (Fake): Menangkap event PasswordReset di memori tanpa menjalankan listener asli
    Event::fake([PasswordReset::class]);
    // Test Double 2 (Mock): Memverifikasi pemanggilan Password::reset() dan menjalankan closure callback
    Password::shouldReceive('reset')
      ->once()
      ->with(
        $payload,
        Mockery::on(function (callable $callback) use ($user) {
          $callback($user, 'newpass123');
          return true;
        })
      )
      ->andReturn(Password::PASSWORD_RESET);

    // =====================================================================
    // Act: Mengirimkan HTTP POST request ke endpoint reset password
    // =====================================================================
    $response = $this->post(action([ForgotPasswordController::class, 'reset']), $payload);

    // =====================================================================
    // Assert: Memverifikasi redirect, pembaruan data user di DB, dan Fake
    // =====================================================================
    // Memastikan respons redirect ke halaman login beserta flash message sukses
    $response->assertStatus(302);
    $response->assertRedirect(route('login'));
    $response->assertSessionHas('toast_success', __(Password::PASSWORD_RESET));
    // Memastikan password baru ter-hash dan remember_token diperbarui di database
    $user->refresh();
    $this->assertTrue(Hash::check('newpass123', $user->password));
    $this->assertNotNull($user->remember_token);
    // Verifikasi Fake: Memastikan event PasswordReset dipicu untuk user terkait
    Event::assertDispatched(PasswordReset::class, function (PasswordReset $event) use ($user) {
      return $event->user->getAuthIdentifier() === $user->getAuthIdentifier();
    });
  }
}