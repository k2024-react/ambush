<?php

namespace App\Livewire\Admin\Brands;

use App\Models\Brand;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ManageBrands extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;
    public bool $showForm = false;
    public bool $isEditing = false;
    public ?int $brandId = null;
    public ?int $confirmingDelete = null;

    public ?string $existingLogo = null;
    public $logo = null;
    public bool $removeLogo = false;

    public array $form = [
        'name' => '',
        'slug' => '',
        'website_url' => '',
        'is_active' => true,
    ];

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function render()
    {
        $brands = Brand::query()
            ->withCount('products')
            ->when($this->search, function ($query) {
                $query->where(function ($inner) {
                    $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.admin.brands.manage-brands', [
            'brands' => $brands,
        ]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
        $this->isEditing = false;
    }

    public function edit(int $brandId): void
    {
        $brand = Brand::findOrFail($brandId);

        $this->form = [
            'name' => $brand->name,
            'slug' => $brand->slug,
            'website_url' => $brand->website_url,
            'is_active' => (bool) $brand->is_active,
        ];

        $this->brandId = $brand->id;
        $this->existingLogo = $brand->logo_path;
        $this->logo = null;
        $this->removeLogo = false;
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate($this->rules());
        $data = $validated['form'];
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $brand = $this->isEditing ? Brand::findOrFail($this->brandId) : new Brand();

        if ($this->removeLogo && $brand->exists && $brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
            $brand->logo_path = null;
        }

        if ($this->logo) {
            if ($brand->exists && $brand->logo_path) {
                Storage::disk('public')->delete($brand->logo_path);
            }

            $brand->logo_path = $this->logo->store('brand-logos', 'public');
        }

        $brand->fill($data);
        $brand->save();

        $message = $this->isEditing ? 'Brand updated successfully.' : 'Brand created successfully.';
        session()->flash('status', $message);

        $this->resetForm();
        $this->showForm = false;
    }

    public function confirmDelete(int $brandId): void
    {
        $this->confirmingDelete = $brandId;
    }

    public function delete(): void
    {
        if (! $this->confirmingDelete) {
            return;
        }

        $brand = Brand::find($this->confirmingDelete);

        if ($brand) {
            if ($brand->logo_path) {
                Storage::disk('public')->delete($brand->logo_path);
            }

            $brand->delete();
            session()->flash('status', 'Brand deleted successfully.');
        }

        $this->confirmingDelete = null;
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    protected function rules(): array
    {
        $ignoreId = $this->isEditing ? $this->brandId : null;

        $rules = [
            'form.name' => ['required', 'string', 'max:255'],
            'form.slug' => ['nullable', 'string', 'max:255', Rule::unique('brands', 'slug')->ignore($ignoreId)],
            'form.website_url' => ['nullable', 'url', 'max:255'],
            'form.is_active' => ['boolean'],
        ];

        $rules['logo'] = ['nullable', 'image', 'max:4096'];

        return $rules;
    }

    protected function resetForm(): void
    {
        $this->form = [
            'name' => '',
            'slug' => '',
            'website_url' => '',
            'is_active' => true,
        ];

        $this->brandId = null;
        $this->existingLogo = null;
        $this->logo = null;
        $this->removeLogo = false;
        $this->confirmingDelete = null;
        $this->isEditing = false;
    }
}
