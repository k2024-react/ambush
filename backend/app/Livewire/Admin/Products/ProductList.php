<?php

namespace App\Livewire\Admin\Products;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $filterCategory = null;
    public ?int $filterBrand = null;
    public string $filterStatus = 'all';
    public bool $showTrashed = false;
    public int $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCategory' => ['except' => null],
        'filterBrand' => ['except' => null],
        'filterStatus' => ['except' => 'all'],
        'showTrashed' => ['except' => false],
    ];

    public function render()
    {
        $products = Product::query()
            ->with(['category', 'brand', 'primaryImage'])
            ->when($this->search, function ($query) {
                $search = $this->search;
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%');
                });
            })
            ->when($this->filterCategory, fn ($query) => $query->where('category_id', $this->filterCategory))
            ->when($this->filterBrand, fn ($query) => $query->where('brand_id', $this->filterBrand))
            ->when($this->filterStatus !== 'all' && $this->filterStatus !== 'trash', fn ($query) => $query->where('status', $this->filterStatus))
            ->when($this->filterStatus === 'trash' || $this->showTrashed, function ($query) {
                $query->withTrashed();
                if ($this->filterStatus === 'trash') {
                    $query->onlyTrashed();
                }
            })
            ->orderByDesc('created_at')
            ->paginate($this->perPage);

        $categories = Category::query()->orderBy('name')->get(['id', 'name']);
        $brands = Brand::query()->orderBy('name')->get(['id', 'name']);

        return view('livewire.admin.products.product-list', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterCategory(): void
    {
        $this->resetPage();
    }

    public function updatedFilterBrand(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedShowTrashed(): void
    {
        $this->resetPage();
    }

    public function setStatus(int $productId, string $status): void
    {
        if (! in_array($status, [Product::STATUS_DRAFT, Product::STATUS_PUBLISHED, Product::STATUS_ARCHIVED], true)) {
            return;
        }

        $product = Product::withTrashed()->findOrFail($productId);
        $product->status = $status;
        $product->save();

        session()->flash('status', 'Product status updated.');
    }

    public function toggleFeatured(int $productId): void
    {
        $product = Product::withTrashed()->findOrFail($productId);
        $product->featured = ! $product->featured;
        $product->save();

        session()->flash('status', 'Product feature flag updated.');
    }

    public function delete(int $productId): void
    {
        $product = Product::findOrFail($productId);
        $product->delete();

        session()->flash('status', 'Product moved to trash.');
    }

    public function restore(int $productId): void
    {
        $product = Product::withTrashed()->findOrFail($productId);

        if ($product->trashed()) {
            $product->restore();
            session()->flash('status', 'Product restored successfully.');
        }
    }

    public function forceDelete(int $productId): void
    {
        $product = Product::withTrashed()->findOrFail($productId);

        if ($product->trashed()) {
            $product->images()->each(function ($image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            });

            $product->forceDelete();
            session()->flash('status', 'Product permanently deleted.');
        }
    }
}
