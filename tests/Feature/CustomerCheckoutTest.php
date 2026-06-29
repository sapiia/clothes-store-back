<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function createProduct(array $overrides = []): Product
    {
        $category = Category::factory()->create();
        return Product::factory()->create(array_merge(['category_id' => $category->id], $overrides));
    }

    public function test_customer_can_place_order_via_api(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct(['stock' => 10]);

        $response = $this->actingAs($user, 'web')->postJson('/api/checkout', [
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@test.com',
            'cart' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'size' => 'M',
                    'color' => 'Black',
                ],
            ],
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'message',
            'order_id',
            'order_number',
            'total',
            'status',
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@test.com',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $product->refresh();
        $this->assertEquals(8, $product->stock);
    }

    public function test_checkout_fails_when_product_out_of_stock(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $product = $this->createProduct(['stock' => 1]);

        $response = $this->actingAs($user, 'web')->postJson('/api/checkout', [
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@test.com',
            'cart' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 5,
                    'size' => 'L',
                    'color' => 'White',
                ],
            ],
        ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Insufficient stock for product: ' . $product->name]);

        $product->refresh();
        $this->assertEquals(1, $product->stock);
    }

    public function test_guest_cannot_checkout(): void
    {
        $product = $this->createProduct();

        $response = $this->postJson('/api/checkout', [
            'customer_name' => 'Guest',
            'customer_email' => 'guest@test.com',
            'cart' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'size' => 'S',
                    'color' => 'Red',
                ],
            ],
        ]);

        $response->assertStatus(401);
    }
}
