<?php

namespace Tests\Feature;

use App\Http\Controllers\ProductCommentController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCommentControllerStoreTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi penyimpanan ulasan dan rating produk yang valid, pembersihan tag HTML
   * pada teks komentar, serta redirect kembali dengan pesan sukses.
   *
   * Alasan Tanpa Test Double (Aturan Override):
   * Fungsi hanya bergantung pada satu komponen eksternal (Auth::id()) di luar Eloquent
   * sehingga tidak memungkinkan menggunakan tepat 2 jenis Test Double berbeda secara natural.
   * 
   * HOW TO RUN:
   * php artisan test --filter=ProductCommentControllerStoreTest
   */
  public function test_store_saves_comment_and_redirects_back_to_home(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan user asli, produk di database, dan payload ulasan
    // =====================================================================
    $user = User::factory()->create();
    $product = Product::factory()->create([
      'user_id' => $user->id,
    ]);

    $payload = [
      'rating'  => 5,
      'comment' => '  <b>Barang bagus</b> dan pengiriman cepat!  ',
    ];

    // =====================================================================
    // Act: Mengirimkan HTTP POST request sebagai user terautentikasi
    // =====================================================================
    $response = $this->actingAs($user)
      ->from(action([ProductController::class, 'index']))
      ->post(action([ProductCommentController::class, 'store'], $product->id), $payload);

    // =====================================================================
    // Assert: Memverifikasi redirect, flash message, dan data komentar di DB
    // =====================================================================
    $response->assertStatus(302);
    $response->assertRedirect(action([ProductController::class, 'index']));
    $response->assertSessionHas('toast_success', 'Ulasan dan rating berhasil ditambahkan!');
    $this->assertDatabaseHas('product_comments', [
      'product_id' => $product->id,
      'user_id'    => $user->id,
      'rating'     => 5,
      'comment'    => 'Barang bagus dan pengiriman cepat!',
    ]);
  }
}