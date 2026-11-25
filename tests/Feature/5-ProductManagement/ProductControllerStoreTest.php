<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductControllerStoreTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi alur penyimpanan produk baru beserta unggahan multi-gambar hingga
   * data produk, relasi product_images, file storage, dan redirect sukses terpenuhi.
   *
   * Tujuan Pemilihan Test Double (2 Jenis Berbeda):
   * 1. Stub ($authUserStub) -> Menyediakan nilai kembalian tetap (predefined response)
   *    pada getAuthIdentifier() untuk memenuhi Auth::id() tanpa memuat penuh model sesi.
   * 2. Fake (Storage::fake) -> Menggantikan filesystem disk 'public' produksi dengan
   *    implementasi direktori sementara yang ringan agar operasi penyimpanan file terisolasi.
   *
   * HOW TO RUN:
   * php artisan test --filter=ProductControllerStoreTest
   */
  public function test_store_creates_product_and_saves_uploaded_images_successfully(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan data user, Test Double (Stub & Fake), dan payload
    // =====================================================================
    // Membuat record user di database agar lolos aturan validasi 'exists:users,id'
    $user = User::factory()->create();
    // Test Double 1 (Stub): Objek Authenticatable minimal dengan respons ID tetap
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
    // Test Double 2 (Fake): Mengganti disk storage 'public' asli dengan tiruan terisolasi
    Storage::fake('public');
    // Menyiapkan 2 file gambar uji yang valid untuk memverifikasi penyimpanan multi-gambar
    $firstImage = UploadedFile::fake()->image('foto1.jpg');
    $secondImage = UploadedFile::fake()->image('foto2.png');
    // Menyusun payload data produk sesuai seluruh aturan validasi
    $payload = [
      'name'        => 'Jaket Denim Preloved',
      'description' => 'Jaket denim kondisi sangat terawat ukuran L',
      'price'       => 150000,
      'stock'       => 2,
      'category'    => 'Preloved',
      'condition'   => 'Used - Good',
      'image_urls'  => [$firstImage, $secondImage],
    ];

    // =====================================================================
    // Act: Mengirimkan HTTP POST request ke endpoint store produk
    // =====================================================================
    $response = $this->actingAs($authUserStub)
        ->post(route('product.post'), $payload);

    // =====================================================================
    // Assert: Memverifikasi redirect, database, relasi gambar, dan Fake storage
    // =====================================================================
    // Memastikan respons redirect ke halaman beranda produk beserta pesan sukses
    $response->assertStatus(302);
    $response->assertRedirect(route('product.index', ['view_type' => 'home']));
    $response->assertSessionHas('toast_success', 'Product has been successfully saved!');
    // Menentukan ekspektasi path hasil penyimpanan pada folder 'products'
    $expectedFirstPath = 'products/' . $firstImage->hashName();
    $expectedSecondPath = 'products/' . $secondImage->hashName();
    // Memastikan data utama produk tersimpan dengan sampul (image_url) dari gambar pertama
    $this->assertDatabaseHas('products', [
      'user_id'     => $user->id,
      'name'        => 'Jaket Denim Preloved',
      'description' => 'Jaket denim kondisi sangat terawat ukuran L',
      'price'       => 150000,
      'stock'       => 2,
      'category'    => 'Preloved',
      'condition'   => 'Used - Good',
      'image_url'   => $expectedFirstPath,
    ]);
    // Memastikan kedua relasi gambar tersimpan pada tabel product_images
    $createdProduct = Product::where('name', 'Jaket Denim Preloved')->firstOrFail();
    $this->assertDatabaseHas('product_images', [
      'product_id' => $createdProduct->id,
      'image_url'  => $expectedFirstPath,
    ]);
    $this->assertDatabaseHas('product_images', [
      'product_id' => $createdProduct->id,
      'image_url'  => $expectedSecondPath,
    ]);
    // Verifikasi Fake: Memastikan kedua file fisik tercatat tersimpan di disk 'public'
    Storage::disk('public')->assertExists($expectedFirstPath);
    Storage::disk('public')->assertExists($expectedSecondPath);
  }
}