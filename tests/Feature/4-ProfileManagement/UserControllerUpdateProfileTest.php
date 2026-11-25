<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UserControllerUpdateProfileTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi pembaruan profil oleh pemilik akun ketika alamat email diubah,
   * sehingga data diperbarui, status verifikasi email direset ke null, notifikasi
   * verifikasi dikirim ke email baru, dan pengguna dialihkan ke verification.notice.
   *
   * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
   * 1. Stub ($authUserStub) -> Menyediakan respons tetap pada getAuthIdentifier() agar
   *    pengecekan otorisasi kepemilikan profil (auth()->id() === $user->id) terpenuhi.
   * 2. Fake (Notification::fake) -> Menggantikan sistem pengiriman email produksi dengan
   *    penyimpanan in-memory yang ringan untuk memverifikasi pengiriman VerifyEmail.
   *
   * HOW TO RUN:
   * php artisan test --filter=UserControllerUpdateProfileTest
   */
  public function test_update_profile_resets_verification_and_sends_notification_when_email_changed(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan data user di DB, Test Double (Stub & Fake), dan payload
    // =====================================================================
    // Membuat data user awal di database dengan status email sudah terverifikasi
    $user = User::factory()->create([
        'name'              => 'Budi Santoso',
        'nim'               => '202210370311001',
        'major'             => 'Informatika',
        'email'             => 'budi@webmail.umm.ac.id',
        'whatsapp_no'       => '081234567890',
        'email_verified_at' => now(),
    ]);
    // Test Double 1 (Stub): Objek Authenticatable minimal dengan respons ID tetap milik pemilik profil
    $authUserStub = new class ($user->id) implements Authenticatable {
        public function __construct(private int $id) {}
        public function getAuthIdentifierName(): string { return 'id'; }
        public function getAuthIdentifier(): mixed { return $this->id; }
        public function getAuthPassword(): string { return ''; }
        public function getAuthPasswordName(): string { return 'password'; }
        public function getRememberToken(): ?string { return null; }
        public function setRememberToken($value): void {}
        public function getRememberTokenName(): string { return ''; }
    };
    // Test Double 2 (Fake): Mengganti channel notifikasi asli dengan tiruan di memori
    Notification::fake();
    // Data pembaruan profil dengan email baru yang valid dan belum terdaftar
    $payload = [
        'name'        => 'Budi Santoso Updated',
        'nim'         => '202210370311001',
        'major'       => 'Informatika',
        'email'       => 'budibaru@webmail.umm.ac.id',
        'whatsapp_no' => '081298765432',
    ];
    // Menangkap output echo("Email Changed? 1") dari controller agar tidak dianggap risky output
    $this->expectOutputString('Email Changed? 1');

    // =====================================================================
    // Act: Mengirimkan HTTP PUT request sebagai user yang terautentikasi
    // =====================================================================
    $response = $this->actingAs($authUserStub)
        ->put(route('users.update_profile', $user->id), $payload);

    // =====================================================================
    // Assert: Memverifikasi redirect, database, dan pengiriman Fake notification
    // =====================================================================
    // Memastikan respons redirect ke halaman instruksi verifikasi beserta flash message info
    $response->assertStatus(302);
    $response->assertRedirect(route('verification.notice'));
    $response->assertSessionHas('toast_info');
    // Memastikan perubahan data profil tersimpan dan email_verified_at direset menjadi null
    $this->assertDatabaseHas('users', [
        'id'                => $user->id,
        'name'              => 'Budi Santoso Updated',
        'nim'               => '202210370311001',
        'major'             => 'Informatika',
        'email'             => 'budibaru@webmail.umm.ac.id',
        'whatsapp_no'       => '081298765432',
        'email_verified_at' => null,
    ]);
    // Verifikasi Fake: Memastikan notifikasi VerifyEmail dikirimkan ke user terkait
    Notification::assertSentTo($user, VerifyEmail::class);
  }
}