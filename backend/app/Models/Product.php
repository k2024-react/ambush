<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'brand_id',
        'description',
        'specs',
        'price',
        'mrp',
        'stock',
        'featured',
        'status',
        'published_at',
    ];

    protected $casts = [
        'specs' => 'array',
        'price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'stock' => 'integer',
        'featured' => 'boolean',
        'published_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if ($product->isDirty('title') && ! $product->isDirty('slug')) {
                $product->slug = $product->title;
            }

            if ($product->isDirty('slug')) {
                $product->slug = static::generateUniqueSlug($product->slug, $product->getKey());
            }

            if ($product->status === self::STATUS_PUBLISHED && empty($product->published_at)) {
                $product->published_at = now();
            }

            if ($product->status !== self::STATUS_PUBLISHED && $product->isDirty('status')) {
                $product->published_at = null;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->published()->where('featured', true);
    }

    public function scopeForFrontend(Builder $query): Builder
    {
        return $query->published()->with(['category', 'brand', 'images']);
    }

    protected static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        if ($base === '') {
            $base = 'product-'.Str::random(6);
        }
        $slug = $base;
        $iteration = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$iteration++;
        }

        return $slug;
    }
}
