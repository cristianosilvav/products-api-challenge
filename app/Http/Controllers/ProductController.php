<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductSlugService;
use App\Notifications\ProductCreatedNotification;
use App\Notifications\ProductDeletedNotification;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 15);

        $cacheKey = "products.index.page.{$page}.per_page.{$perPage}";

        $payload = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($perPage) {
            $products = Product::with(['category', 'tags'])->paginate($perPage);

            return ProductResource::collection($products)
                ->response()
                ->getData(true);
        });

        return response()->json($payload);
    }

    public function store(StoreProductRequest $request, ProductSlugService $slugService)
    {
        $data = $request->validated();

        $category = Category::where('uuid', $data['category_uuid'])->firstOrFail();

        $slug = $slugService->generate(
            $data['name'],
            $data['slug'] ?? null
        );

        $product = Product::create([
            'name' => $data['name'],
            'slug' => $slug,
            'price' => $data['price'],
            'description' => $data['description'] ?? null,
            'category_id' => $category->id,
        ]);

        if (!empty($data['tag_uuids'])) {
            $tags = Tag::whereIn('uuid', $data['tag_uuids'])->pluck('id');
            $product->tags()->sync($tags);
        }

        $this->clearProductCaches($product->uuid);
        Notification::route('mail', 'jobs@example.com')
            ->notify(new ProductCreatedNotification($product));

        $product->load(['category', 'tags']);

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Product $product)
    {
        $cacheKey = "products.show.{$product->uuid}";

        $payload = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($product) {
            $product = Product::with(['category', 'tags'])
                ->where('uuid', $product->uuid)
                ->firstOrFail();

            return (new ProductResource($product))
                ->response()
                ->getData(true);
        });

        return response()->json($payload);
    }

    public function update(UpdateProductRequest $request, Product $product, ProductSlugService $slugService)
    {
        $data = $request->validated();

        if (isset($data['category_uuid'])) {
            $category = Category::where('uuid', $data['category_uuid'])->firstOrFail();
            $product->category_id = $category->id;
        }

        if (isset($data['name'])) {
            $product->name = $data['name'];
        }

        if (isset($data['slug']) || isset($data['name'])) {
            $product->slug = $slugService->generate(
                $data['name'] ?? $product->name,
                $data['slug'] ?? null,
                $product->uuid
            );
        }

        if (isset($data['price'])) {
            $product->price = $data['price'];
        }

        if (array_key_exists('description', $data)) {
            $product->description = $data['description'];
        }

        $product->save();

        if (array_key_exists('tag_uuids', $data)) {
            $tags = Tag::whereIn('uuid', $data['tag_uuids'] ?? [])->pluck('id');
            $product->tags()->sync($tags);
        }

        $this->clearProductCaches($product->uuid);

        $product->load(['category', 'tags']);

        return new ProductResource($product);
    }

    public function destroy(Product $product)
    {
        $uuid = $product->uuid;

        $product->delete();

        $this->clearProductCaches($uuid);
        Notification::route('mail', 'jobs@example.com')
            ->notify(new ProductDeletedNotification($product));
        
        return response()->json([
            'message' => 'Produto removido com sucesso'
        ]);
    }

    protected function clearProductCaches(?string $uuid = null): void
    {
        Cache::flush();

        if ($uuid) {
            Cache::forget("products.show.{$uuid}");
        }
    }
}