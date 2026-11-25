<?php

namespace Tests\Feature;

use App\Http\Controllers\UserController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerMyProductsTest extends TestCase
{
  use RefreshDatabase;

  /**
   * Tujuan Testing:
   * Memverifikasi pengambilan daftar produk milik pengguna yang sedang login beserta
   * penyaringan berdasarkan parameter query 'filter' dan pengiriman data ke view.
   *
   * Alasan Tanpa Test Double (Ketentuan Override):
   * Fungsi hanya bergantung pada satu komponen eksternal (Auth::id()) di luar Eloquent
   * sehingga tidak memungkinkan menerapkan tepat 2 jenis Test Double berbeda secara natural.
   * 
   * HOW TO RUN:
   * php artisan test --filter=UserControllerMyProductsTest
   */
  public function test_my_products_filters_authenticated_users_products_by_category(): void
  {
    // =====================================================================
    // Arrange: Menyiapkan user login, user lain, serta variasi produk di DB
    // =====================================================================
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    // Produk milik user login yang sesuai filter 'Preloved'
    $matchingProduct = Product::factory()->create([
      'user_id'  => $user->id,
      'name'     => 'Jaket Denim Vintage',
      'category' => 'Preloved',
    ]);
    // Produk milik user login dengan kategori berbeda (harus tersaring keluar)
    Product::factory()->create([
      'user_id'  => $user->id,
      'name'     => 'Nasi Goreng Spesial',
      'category' => 'Food',
    ]);
    // Produk milik user lain dengan kategori sama (tidak boleh muncul)
    Product::factory()->create([
      'user_id'  => $otherUser->id,
      'name'     => 'Sepatu Sneakers Bekas',
      'category' => 'Preloved',
    ]);

    // =====================================================================
    // Act: Mengirimkan HTTP GET request dengan query filter=Preloved
    // =====================================================================
    $response = $this->actingAs($user)
      ->get(route('users.my-products', ['filter' => 'Preloved']));

    // =====================================================================
    // Assert: Memverifikasi status HTTP, view tujuan, dan hasil filter data
    // =====================================================================
    $response->assertStatus(200);
    $response->assertViewIs('users.show_my-products');
    $response->assertViewHasAll(['products', 'categoryCounts']);

    $products = $response->viewData('products');
    $this->assertCount(1, $products);
    $this->assertTrue($products->first()->is($matchingProduct));
  }
}