<?php

namespace App\Livewire\Admin\Products;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductForm extends Component
{
    use WithFileUploads;

    public bool $isEditing = false;
    public ?Product $product = null;

    public array $form = [
        'title' => '',
        'slug' => '',
        'category_id' => null,
        'brand_id' => null,
        'description' => '',
        'price' => null,
        'mrp' => null,
        'stock' => 0,
        'featured' => false,
        'status' => Product::STATUS_DRAFT,
    ];

    public array $specRows = [];
    public array $images = [];
    public array $existingImages = [];
    public array $removeImageIds = [];
    public ?int $primaryImageId = null;

    public array $categories = [];
    public array $brands = [];

    public function mount(?Product $product = null): void
    {
        $this->categories = Category::orderBy('name')->get(['id', 'name'])->toArray();
        $this->brands = Brand::orderBy('name')->get(['id', 'name'])->toArray();

        if ($product) {
            $this->product = $product;
            $this->isEditing = true;
            $this->loadFromModel($product);
        } else {
            $this->specRows = [['key' => '', 'value' => '']];
        }
    }

    public function render()
    {
        return view('livewire.admin.products.product-form');
    }

    public function addSpecRow(): void
    {
        $this->specRows[] = ['key' => '', 'value' => ''];
    }

    public function removeSpecRow(int $index): void
    {
        unset($this->specRows[$index]);
        $this->specRows = array_values($this->specRows);
    }

    public function toggleRemoveImage(int $imageId): void
    {
        if (in_array($imageId, $this->removeImageIds, true)) {
            $this->removeImageIds = array_values(array_diff($this->removeImageIds, [$imageId]));
        } else {
            $this->removeImageIds[] = $imageId;
        }
    }

    public function selectPrimaryImage(?int $imageId): void
    {
        $this->primaryImageId = $imageId;
    }

    public function save(): 
    \Illuminate\Http\RedirectResponse
    {
        $validated = $this->validate($this->rules());

        $data = $validated['form'];
        $data['featured'] = (bool) ($data['featured'] ?? false);
        $data['specs'] = $this->compileSpecs($validated['specRows']);
        $data['price'] = $data['price'] !== null ? (float) $data['price'] : null;
        $data['mrp'] = $data['mrp'] !== null ? (float) $data['mrp'] : null;
        $data['stock'] = (int) ($data['stock'] ?? 0);

        if ($this->isEditing && $this->product) {
            $this->product->update($data);
            $product = $this->product;
        } else {
            $product = Product::create($data);
            $this->product = $product;
            $this->isEditing = true;
        }

        $this->syncImages(
            $product,
            $validated['images'] ?? [],
            $validated['removeImageIds'] ?? [],
            $validated['primaryImageId'] ?? null
        );

        session()->flash('status', 'Product saved successfully.');

        return redirect()->route('admin.products');
    }

    protected function rules(): array
    {
        $ignoreId = $this->isEditing && $this->product ? $this->product->id : null;

        return [
            'form.title' => ['required', 'string', 'max:255'],
            'form.slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($ignoreId)],
            'form.category_id' => ['required', 'exists:categories,id'],
            'form.brand_id' => ['nullable', 'exists:brands,id'],
            'form.description' => ['nullable', 'string'],
            'form.price' => ['nullable', 'numeric', 'min:0'],
            'form.mrp' => ['nullable', 'numeric', 'min:0'],
            'form.stock' => ['nullable', 'integer', 'min:0'],
            'form.featured' => ['boolean'],
            'form.status' => ['required', Rule::in([Product::STATUS_DRAFT, Product::STATUS_PUBLISHED, Product::STATUS_ARCHIVED])],
            'specRows' => ['array'],
            'specRows.*.key' => ['nullable', 'string', 'max:255'],
            'specRows.*.value' => ['nullable', 'string', 'max:1000'],
            'images' => ['array'],
            'images.*' => ['image', 'max:5120'],
            'removeImageIds' => ['array'],
            'removeImageIds.*' => ['integer'],
            'primaryImageId' => ['nullable', 'integer'],
        ];
    }

    protected function compileSpecs(array $rows): array
    {
        $specs = [];

        foreach ($rows as $row) {
            $key = trim($row['key'] ?? '');
            $value = trim($row['value'] ?? '');

            if ($key !== '' && $value !== '') {
                $specs[$key] = $value;
            }
        }

        return $specs;
    }

    protected function syncImages(Product $product, array $newImages, array $removeImageIds, ?int $primaryImageId): void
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
            $product->images()->orderBy('sort_order')->limit(1)->update(['is_primary' => true]);
        }

        $this->refreshExistingImages($product);
    }

    protected function loadFromModel(Product $product): void
    {
        $this->form = [
            'title' => $product->title,
            'slug' => $product->slug,
            'category_id' => $product->category_id,
            'brand_id' => $product->brand_id,
            'description' => $product->description,
            'price' => $product->price,
            'mrp' => $product->mrp,
            'stock' => $product->stock,
            'featured' => (bool) $product->featured,
            'status' => $product->status,
        ];

        $this->specRows = collect($product->specs ?? [])
            ->map(fn ($value, $key) => ['key' => $key, 'value' => $value])
            ->values()
            ->all();

        if (empty($this->specRows)) {
            $this->specRows = [['key' => '', 'value' => '']];
        }

        $this->refreshExistingImages($product);
        $this->primaryImageId = optional($product->primaryImage)->id;
    }

    protected function refreshExistingImages(Product $product): void
    {
        $this->existingImages = $product->images()
            ->orderBy('sort_order')
            ->get()
            ->map(fn (ProductImage $image) => [
                'id' => $image->id,
                'url' => Storage::disk('public')->url($image->path),
                'is_primary' => (bool) $image->is_primary,
                'sort_order' => $image->sort_order,
            ])->toArray();

        $this->removeImageIds = [];
    }
}
