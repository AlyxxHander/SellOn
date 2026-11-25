<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductControllerUpdateTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi alur pembaruan data produk oleh pemilik sah mencakup validasi input,
   * penghapusan gambar lama, pengunggahan gambar baru, pembaruan sampul utama produk,
   * dan redirect ke halaman daftar produk pengguna.
   *
   * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
   * 1. Stub ($authUserStub) -> Menyediakan respons tetap (predefined response) pada
   *    getAuthIdentifier() untuk memenuhi pengecekan otorisasi Auth::id() === $product->user_id.
   * 2. Fake (Storage::fake) -> Menggantikan filesystem disk 'public' produksi dengan
   *    implementasi direktori sementara yang ringan agar operasi hapus dan simpan file terisolasi.
   *
   * HOW TO RUN:
   * php artisan test --filter=ProductControllerUpdateTest   
   */
  public function test_update_modifies_product_and_replaces_images_successfully(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan data awal, Test Double (Stub & Fake), dan payload
    // =====================================================================
    // Membuat user pemilik produk dan produk awal di database
    $owner = User::factory()->create();
    $product = Product::factory()->create([
      'user_id'     => $owner->id,
      'name'        => 'Jaket Denim Lama',
      'description' => 'Deskripsi awal produk',
      'category'    => 'Preloved',
      'price'       => 150000,
      'stock'       => 2,
      'condition'   => 'Used - Good',
      'image_url'   => 'products/old_photo.jpg',
    ]);
    // Menyimpan record gambar lama pada relasi product_images
    $oldImage = $product->images()->create([
        'image_url' => 'products/old_photo.jpg',
    ]);
    // Test Double 1 (Stub): Objek Authenticatable minimal dengan respons ID pemilik sah
    $authUserStub = new class ($owner->id) implements Authenticatable {
      public function __construct(private int $id) {}
      public function getAuthIdentifierName(): string { return 'id'; }
      public function getAuthIdentifier(): mixed { return $this->id; }
      public function getAuthPassword(): string { return ''; }
      public function getAuthPasswordName(): string { return 'password'; }
      public function getRememberToken(): ?string { return null; }
      public function setRememberToken($value): void {}
      public function getRememberTokenName(): string { return ''; }
    };
    // Test Double 2 (Fake): Mengganti disk storage 'public' asli dengan tiruan di memori/temp
    Storage::fake('public');
    Storage::disk('public')->put('products/old_photo.jpg', 'dummy-old-content');
    // Menyiapkan file gambar baru yang valid dan payload pembaruan produk
    $newImageFile = UploadedFile::fake()->image('new_photo.jpg');
    $payload = [
      'name'           => 'Jaket Denim Updated',
      'description'    => 'Deskripsi baru kondisi mulus',
      'category'       => 'Preloved',
      'price'          => 175000,
      'stock'          => 3,
      'condition'      => 'Used - Like New',
      'deleted_images' => [$oldImage->id],
      'new_image_urls' => [$newImageFile],
    ];

    // =====================================================================
    // Act: Mengirimkan HTTP PUT request ke endpoint update produk
    // =====================================================================
    $response = $this->actingAs($authUserStub)
        ->put(route('product.update', $product->id), $payload);

    // =====================================================================
    // Assert: Memverifikasi redirect, pembaruan database, dan Fake storage
    // =====================================================================
    // Memastikan respons redirect ke halaman daftar produk saya beserta pesan sukses
    $response->assertStatus(302);
    $response->assertRedirect(route('users.my-products'));
    $response->assertSessionHas('toast_success', 'Product updated successfully!');
    // Menentukan path file baru hasil penyimpanan pada folder 'products'
    $expectedNewPath = 'products/' . $newImageFile->hashName();
    // Memastikan atribut produk dan sampul utama (image_url) diperbarui di database
    $this->assertDatabaseHas('products', [
      'id'          => $product->id,
      'user_id'     => $owner->id,
      'name'        => 'Jaket Denim Updated',
      'description' => 'Deskripsi baru kondisi mulus',
      'category'    => 'Preloved',
      'price'       => 175000,
      'stock'       => 3,
      'condition'   => 'Used - Like New',
      'image_url'   => $expectedNewPath,
    ]);
    // Memastikan record gambar lama terhapus dan record gambar baru tersimpan di database
    $this->assertDatabaseMissing('product_images', ['id' => $oldImage->id]);
    $this->assertDatabaseHas('product_images', [
        'product_id' => $product->id,
        'image_url'  => $expectedNewPath,
    ]);
    // Verifikasi Fake: Memastikan file lama terhapus dan file baru tersimpan di disk 'public'
    Storage::disk('public')->assertMissing('products/old_photo.jpg');
    Storage::disk('public')->assertExists($expectedNewPath);
  }
}