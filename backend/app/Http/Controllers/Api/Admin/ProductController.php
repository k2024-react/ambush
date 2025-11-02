<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max($request->integer('per_page', 20), 1), 100);

        $products = Product::query()
            ->with(['category', 'brand', 'primaryImage'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('category'), function ($query) use ($request) {
                $category = $request->input('category');
                $query->whereHas('category', function ($categoryQuery) use ($category) {
                    if (is_numeric($category)) {
                        $categoryQuery->whereKey($category);
                    } else {
                        $categoryQuery->where('slug', $category);
                    }
                });
            })
            ->when($request->filled('brand'), function ($query) use ($request) {
                $brand = $request->input('brand');
                $query->whereHas('brand', function ($brandQuery) use ($brand) {
                    if (is_numeric($brand)) {
                        $brandQuery->whereKey($brand);
                    } else {
                        $brandQuery->where('slug', $brand);
                    }
                });
            })
            ->when($request->boolean('featured'), fn ($query) => $query->where('featured', true))
            ->when($request->has('price_min'), fn ($query) => $query->where('price', '>=', $request->float('price_min')))
            ->when($request->has('price_max'), fn ($query) => $query->where('price', '<=', $request->float('price_max')))
            ->when($request->boolean('with_trashed'), fn ($query) => $query->withTrashed())
            ->when($request->boolean('only_trashed'), fn ($query) => $query->onlyTrashed())
            ->orderByDesc('created_at');

        return ProductResource::collection(
            $products->paginate($perPage)->withQueryString()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $data = $request->validated();
        $newImages = $request->file('images', []);

        unset($data['images'], $data['primary_image_id']);

        $product = Product::create($data);

        $this->syncProductImages($product, $newImages, []);

        return ProductResource::make(
            $product->fresh(['category', 'brand', 'images' => fn ($query) => $query->orderBy('sort_order'), 'primaryImage'])
        )->additional(['message' => 'Product created successfully.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): ProductResource
    {
        return ProductResource::make(
            $product->load(['category', 'brand', 'images' => fn ($query) => $query->orderBy('sort_order')])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $data = $request->validated();
        $newImages = $request->file('images', []);
        $removeImageIds = $data['remove_image_ids'] ?? [];
        $primaryImageId = $data['primary_image_id'] ?? null;

        unset($data['images'], $data['remove_image_ids'], $data['primary_image_id']);

        $product->update($data);

        $this->syncProductImages($product, $newImages, $removeImageIds, $primaryImageId);

        return ProductResource::make(
            $product->fresh(['category', 'brand', 'images' => fn ($query) => $query->orderBy('sort_order'), 'primaryImage'])
        )->additional(['message' => 'Product updated successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $newImages
     * @param  array<int, int>  $removeImageIds
     */
    protected function syncProductImages(Product $product, array $newImages = [], array $removeImageIds = [], ?int $primaryImageId = null): void
    {
        if (! empty($removeImageIds)) {
            $images = $product->images()->whereIn('id', $removeImageIds)->get();

            foreach ($images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        if (! empty($newImages)) {
            $sortOrder = (int) $product->images()->max('sort_order');

            foreach ($newImages as $index => $uploadedFile) {
                $sortOrder++;
                $path = $uploadedFile->store("product-images/{$product->id}", 'public');

                $image = $product->images()->create([
                    'path' => $path,
                    'alt_text' => $product->title.' Image '.($sortOrder),
                    'sort_order' => $sortOrder,
                    'is_primary' => false,
                ]);

                if (! $primaryImageId && ! $product->primaryImage()->exists() && $index === 0) {
                    $primaryImageId = $image->id;
                }
            }
        }

        if ($primaryImageId && $product->images()->whereKey($primaryImageId)->exists()) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->whereKey($primaryImageId)->update(['is_primary' => true]);
        } elseif (! $product->images()->where('is_primary', true)->exists()) {
            $firstImage = $product->images()->orderBy('sort_order')->first();
            if ($firstImage) {
                $firstImage->update(['is_primary' => true]);
            }
        }
    }
}
