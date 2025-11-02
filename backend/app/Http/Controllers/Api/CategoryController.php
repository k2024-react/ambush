<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->roots()
            ->active()
            ->orderBy('menu_order')
            ->with([
                'children' => function ($query) {
                    $query->active()->orderBy('menu_order')->with([
                        'children' => function ($childQuery) {
                            $childQuery->active()->orderBy('menu_order')->with([
                                'children' => fn ($deepQuery) => $deepQuery->active()->orderBy('menu_order'),
                            ]);
                        },
                    ]);
                },
            ])
            ->get();

        return CategoryResource::collection($categories);
    }
}
