<?php

namespace Tests\Feature;

use App\Http\Controllers\UserController;
use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UserControllerRegisterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tujuan Testing:
     * Memverifikasi alur registrasi pengguna baru hingga penyimpanan data dengan role default 'admin',
     * autentikasi otomatis pada guard 'web', pengiriman email verifikasi, dan redirect ke halaman notice.
     *
     * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
     * 1. Fake (Notification::fake) -> Menggantikan sistem pengiriman email produksi dengan penyimpanan
     *    in-memory yang ringan agar verifikasi pengiriman notifikasi tetap berjalan cepat dan terisolasi.
     * 2. Spy (Hash::spy) -> Mengamati pemanggilan dan parameter Hash::make() tanpa mengubah perilaku
     *    enkripsi aslinya sehingga password tetap ter-hash dengan valid saat disimpan ke database.
     * 
     * HOW TO RUN:
     * php artisan test --filter=UserControllerRegisterTest
     */
    public function test_register_creates_admin_user_and_sends_verification_email(): void
    {
      // =====================================================================
      // Arrange: Menyiapkan Test Double dan data masukan registrasi yang valid
      // =====================================================================
      // Test Double 1 (Fake): Mengganti channel notifikasi asli dengan tiruan di memori
      Notification::fake();
      // Test Double 2 (Spy): Merekam interaksi pemanggilan Hash::make() sekaligus
      // mengembalikan string hash valid agar kolom NOT NULL users.password terpenuhi
      $hashSpy = Hash::spy();
      // Mencegah Hash::make() mengembalikan null saat di-spy
      $hashSpy->shouldReceive('make')
          ->andReturnUsing(fn (string $value) => password_hash($value, PASSWORD_BCRYPT));
      // Menyiapkan payload data registrasi sesuai seluruh aturan validasi
      $registrationData = [
          'name'                  => 'Budi Santoso',
          'nim'                   => '202210370311001',
          'major'                 => 'Informatika',
          'email'                 => 'budi@webmail.umm.ac.id',
          'whatsapp_no'           => '081234567890',
          'role'                  => 'user',
          'password'              => 'password123',
          'password_confirmation' => 'password123',
      ];

      // =====================================================================
      // Act: Mengirimkan HTTP POST request ke endpoint register
      // =====================================================================
      $response = $this->post(action([UserController::class, 'register']), $registrationData);

      // =====================================================================
      // Assert: Memverifikasi redirect, database, autentikasi, Fake, dan Spy
      // =====================================================================
      // Memastikan respons redirect ke halaman instruksi verifikasi beserta flash message sukses
      $response->assertStatus(302);
      $response->assertRedirect(route('verification.notice'));
      $response->assertSessionHas(
          'toast_success',
          'Akun berhasil dibuat! Cek inbox email kampus Anda untuk verifikasi.'
      );
      // Memastikan data user tersimpan di database dengan role yang di-override menjadi 'admin'
      $this->assertDatabaseHas('users', [
          'name'        => 'Budi Santoso',
          'nim'         => '202210370311001',
          'email'       => 'budi@webmail.umm.ac.id',
          'role'        => 'admin',
      ]);
      // Mengambil instance user yang baru dibuat dan memastikan statusnya sudah login di guard 'web'
      $createdUser = User::where('email', 'budi@webmail.umm.ac.id')->firstOrFail();
      $this->assertAuthenticatedAs($createdUser, 'web');
      // Verifikasi Fake: Memastikan notifikasi VerifyEmail dikirimkan ke user baru
      Notification::assertSentTo($createdUser, VerifyEmailNotification::class);
      // Verifikasi Spy: Memastikan Hash::make() dipanggil 1 kali dengan password asli
      $hashSpy->shouldHaveReceived('make', ['password123']);
    }
}