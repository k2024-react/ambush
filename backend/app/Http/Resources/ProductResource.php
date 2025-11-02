<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->when($this->description, fn () => $this->description),
            'specs' => $this->specs ?? [],
            'price' => $this->price,
            'mrp' => $this->mrp,
            'stock' => $this->stock,
            'featured' => (bool) $this->featured,
            'status' => $this->status,
            'published_at' => $this->published_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'brand' => BrandResource::make($this->whenLoaded('brand')),
            'primary_image' => ProductImageResource::make($this->whenLoaded('primaryImage')),
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
