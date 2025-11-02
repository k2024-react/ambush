<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max($request->integer('per_page', 12), 1), 60);

        $products = Product::query()
            ->published()
            ->with(['category', 'brand', 'primaryImage'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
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
            ->when($request->has('price_min'), fn ($query) => $query->where('price', '>=', $request->float('price_min')))
            ->when($request->has('price_max'), fn ($query) => $query->where('price', '<=', $request->float('price_max')))
            ->when($request->boolean('featured'), fn ($query) => $query->where('featured', true));

        $sort = $request->string('sort')->toString();

        $products->when($sort === 'price_asc', fn ($query) => $query->orderBy('price', 'asc'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderBy('price', 'desc'))
            ->when($sort === 'title', fn ($query) => $query->orderBy('title'))
            ->when(! in_array($sort, ['price_asc', 'price_desc', 'title'], true), fn ($query) => $query->orderByDesc('published_at'));

        return ProductResource::collection(
            $products->paginate($perPage)->withQueryString()
        );
    }

    public function show(Product $product): ProductResource
    {
        if ($product->status !== Product::STATUS_PUBLISHED) {
            abort(404);
        }

        $product->load(['category', 'brand', 'images' => fn ($query) => $query->orderBy('sort_order')]);

        return ProductResource::make($product);
    }
}
