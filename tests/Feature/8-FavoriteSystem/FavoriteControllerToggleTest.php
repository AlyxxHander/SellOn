<?php

namespace Tests\Feature;

use App\Http\Controllers\FavoriteController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteControllerToggleTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi penambahan produk ke daftar favorit pengguna saat produk belum
   * difavoritkan melalui request non-AJAX hingga data tersimpan dan redirect back.
   *
   * Alasan Tanpa Test Double (Ketentuan Override):
   * Fungsi hanya bergantung pada satu komponen eksternal (Auth::id()) di luar Eloquent
   * sehingga tidak memungkinkan menerapkan tepat 2 jenis Test Double berbeda secara natural.
   * 
   * HOW TO RUN:
   * php artisan test --filter=FavoriteControllerToggleTest
   */
  public function test_toggle_adds_product_to_favorites_and_redirects_back(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan user login, produk di database, dan URL asal
    // =====================================================================
    $user = User::factory()->create();
    $product = Product::factory()->create([
      'user_id' => $user->id,
    ]);
    $previousUrl = route('product.index', ['view_type' => 'home']);

    // =====================================================================
    // Act: Mengirimkan HTTP POST request ke endpoint toggle favorit
    // =====================================================================
    $response = $this->actingAs($user)
      ->from($previousUrl)
      ->post(action([FavoriteController::class, 'toggle'], $product->id));

    // =====================================================================
    // Assert: Memverifikasi redirect, flash message, dan record di tabel favorites
    // =====================================================================
    $response->assertStatus(302);
    $response->assertRedirect($previousUrl);
    $response->assertSessionHas('toast_success', 'Added to Favorites');

    $this->assertDatabaseHas('favorites', [
      'user_id'    => $user->id,
      'product_id' => $product->id,
    ]);
  }
}