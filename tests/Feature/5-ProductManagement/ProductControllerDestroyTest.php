<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductControllerDestroyTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi alur penghapusan produk mencakup penghapusan file gambar utama dan
   * gambar relasi pada disk 'public', penghapusan record di tabel product_images dan
   * products, serta redirect ke halaman daftar produk pengguna dengan pesan sukses.
   *
   * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
   * 1. Dummy ($dummyUser) -> Objek Authenticatable kosong tanpa data bermakna yang dibuat
   *    hanya untuk memenuhi syarat middleware autentikasi rute, karena method destroy($id)
   *    sama sekali tidak menggunakan data user selama eksekusinya.
   * 2. Fake (Storage::fake) -> Menggantikan filesystem disk 'public' produksi dengan
   *    direktori tiruan terisolasi agar verifikasi penghapusan file gambar berjalan cepat
   *    tanpa menyentuh penyimpanan asli.
   *
   * HOW TO RUN:
   * php artisan test --filter=ProductControllerDestroyTest        
   */
  public function test_destroy_deletes_product_and_all_associated_images_successfully(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan data produk di DB, Test Double (Dummy & Fake), dan file uji
    // =====================================================================
    // Membuat pemilik produk dan produk beserta gambar utama serta gambar relasi di database
    $owner = User::factory()->create();
    $product = Product::factory()->create([
      'user_id'   => $owner->id,
      'image_url' => 'products/main.jpg',
    ]);
    $productImage = $product->images()->create([
      'image_url' => 'products/sub1.jpg',
    ]);
    // Test Double 1 (Dummy): Objek kosong hanya untuk melewati middleware auth rute (tidak dipakai di destroy)
    $dummyUser = new class implements Authenticatable {
      public function getAuthIdentifierName(): string { return ''; }
      public function getAuthIdentifier(): mixed { return null; }
      public function getAuthPassword(): string { return ''; }
      public function getAuthPasswordName(): string { return ''; }
      public function getRememberToken(): ?string { return null; }
      public function setRememberToken($value): void {}
      public function getRememberTokenName(): string { return ''; }
    };
    // Test Double 2 (Fake): Mengganti disk storage 'public' asli dengan tiruan terisolasi
    Storage::fake('public');
    Storage::disk('public')->put('products/main.jpg', 'dummy-main-image');
    Storage::disk('public')->put('products/sub1.jpg', 'dummy-sub-image');

    // =====================================================================
    // Act: Mengirimkan HTTP DELETE request ke endpoint destroy produk
    // =====================================================================
    $response = $this->actingAs($dummyUser)
      ->delete(route('product.destroy', $product->id));

    // =====================================================================
    // Assert: Memverifikasi redirect, penghapusan record DB, dan Fake storage
    // =====================================================================
    // Memastikan respons redirect ke halaman daftar produk saya beserta pesan sukses
    $response->assertStatus(302);
    $response->assertRedirect(route('users.my-products'));
    $response->assertSessionHas('toast_success', 'Product deleted successfully!');
    // Memastikan record produk dan relasi product_images telah terhapus dari database
    $this->assertDatabaseMissing('products', ['id' => $product->id]);
    $this->assertDatabaseMissing('product_images', ['id' => $productImage->id]);
    // Verifikasi Fake: Memastikan file gambar utama dan relasi terhapus dari disk 'public'
    Storage::disk('public')->assertMissing('products/main.jpg');
    Storage::disk('public')->assertMissing('products/sub1.jpg');
  }
}