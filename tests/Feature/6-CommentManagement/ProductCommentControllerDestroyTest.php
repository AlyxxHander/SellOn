<?php

namespace Tests\Feature;

use App\Http\Controllers\ProductCommentController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCommentControllerDestroyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tujuan Testing:
     * Memverifikasi penghapusan komentar produk oleh pemilik komentar yang sah
     * hingga data terhapus dari database dan pengguna diarahkan kembali dengan pesan sukses.
     *
     * Alasan Tanpa Test Double (Aturan Override):
     * Fungsi hanya bergantung pada satu subjek eksternal (konteks pengguna Auth) di luar
     * Eloquent sehingga tidak memungkinkan menggunakan tepat 2 jenis Test Double berbeda.
     * 
     * HOW TO RUN:
     * php artisan test --filter=ProductCommentControllerDestroyTest
     */
    public function test_destroy_deletes_comment_when_requested_by_comment_owner(): void
    {
      // =====================================================================
      // Arrange: Menyiapkan pemilik produk, pemilik komentar, produk, dan komentar
      // =====================================================================
      $productOwner = User::factory()->create(['role' => 'user']);
      $commentOwner = User::factory()->create(['role' => 'user']);

      $product = Product::factory()->create([
        'user_id' => $productOwner->id,
      ]);

      $comment = ProductComment::create([
        'product_id' => $product->id,
        'user_id'    => $commentOwner->id,
        'rating'     => 4,
        'comment'    => 'Produk sesuai deskripsi.',
      ]);

      // =====================================================================
      // Act: Mengirimkan HTTP DELETE request sebagai pemilik komentar
      // =====================================================================
      $response = $this->actingAs($commentOwner)
        ->from(action([ProductController::class, 'index']))
        ->delete(action([ProductCommentController::class, 'destroy'], $comment->id));

      // =====================================================================
      // Assert: Memverifikasi redirect, flash message, dan penghapusan di DB
      // =====================================================================
      $response->assertStatus(302);
      $response->assertRedirect(action([ProductController::class, 'index']));
      $response->assertSessionHas('toast_success', 'Komentar berhasil dihapus.');

      $this->assertDatabaseMissing('product_comments', [
        'id' => $comment->id,
      ]);
    }
}