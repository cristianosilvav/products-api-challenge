<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_products(): void
    {
        $this->seed();

        $category = Category::first();

        Product::create([
            'name' => 'Produto Teste',
            'slug' => 'produto-teste',
            'price' => 100.00,
            'description' => 'Descrição teste',
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'uuid',
                        'name',
                        'slug',
                        'price',
                        'description',
                        'category' => [
                            'uuid',
                            'name',
                        ],
                        'tags',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);
    }

    public function test_it_creates_a_product(): void
    {
        $this->seed();

        $category = Category::first();

        $payload = [
            'name' => 'Mouse Teste',
            'price' => 199.90,
            'description' => 'Mouse criado no teste',
            'category_uuid' => $category->uuid,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Mouse Teste')
            ->assertJsonPath('data.slug', 'mouse-teste');

        $this->assertDatabaseHas('products', [
            'name' => 'Mouse Teste',
            'slug' => 'mouse-teste',
        ]);
    }

    public function test_it_shows_a_product_by_uuid(): void
    {
        $this->seed();

        $category = Category::first();

        $product = Product::create([
            'name' => 'Produto UUID',
            'slug' => 'produto-uuid',
            'price' => 150.00,
            'description' => 'Produto específico',
            'category_id' => $category->id,
        ]);

        $response = $this->getJson("/api/products/{$product->uuid}");

        $response->assertStatus(200)
            ->assertJsonPath('data.uuid', $product->uuid)
            ->assertJsonPath('data.name', 'Produto UUID');
    }

    public function test_it_soft_deletes_a_product(): void
    {
        $this->seed();

        $category = Category::first();

        $product = Product::create([
            'name' => 'Produto Delete',
            'slug' => 'produto-delete',
            'price' => 120.00,
            'description' => 'Será removido',
            'category_id' => $category->id,
        ]);

        $response = $this->deleteJson("/api/products/{$product->uuid}");

        $response->assertStatus(200);

        $this->assertSoftDeleted('products', [
            'uuid' => $product->uuid,
        ]);
    }
}