<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class ManageCategories extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;
    public bool $showForm = false;
    public bool $isEditing = false;
    public ?int $categoryId = null;
    public ?int $confirmingDelete = null;

    public array $form = [
        'parent_id' => null,
        'name' => '',
        'slug' => '',
        'description' => '',
        'menu_order' => 0,
        'is_active' => true,
    ];

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    protected $listeners = ['refreshCategories' => '$refresh'];

    public function render()
    {
        $categories = Category::query()
            ->with(['parent'])
            ->withCount(['children', 'products'])
            ->when($this->search, function ($query) {
                $query->where(function ($inner) {
                    $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('menu_order')
            ->orderBy('name')
            ->paginate($this->perPage);

        $parentOptions = Category::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('livewire.admin.categories.manage-categories', [
            'categories' => $categories,
            'parentOptions' => $parentOptions,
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

    public function edit(int $categoryId): void
    {
        $category = Category::findOrFail($categoryId);

        $this->form = [
            'parent_id' => $category->parent_id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'menu_order' => $category->menu_order,
            'is_active' => (bool) $category->is_active,
        ];

        $this->categoryId = $category->id;
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate($this->rules());

        $data = $validated['form'];
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if ($this->isEditing && $this->categoryId) {
            $category = Category::findOrFail($this->categoryId);
            $category->update($data);
            session()->flash('status', 'Category updated successfully.');
        } else {
            $category = Category::create($data);
            $this->categoryId = $category->id;
            session()->flash('status', 'Category created successfully.');
        }

        $this->showForm = false;
        $this->dispatch('refreshCategories');
        $this->resetForm();
    }

    public function confirmDelete(int $categoryId): void
    {
        $this->confirmingDelete = $categoryId;
    }

    public function delete(): void
    {
        if (! $this->confirmingDelete) {
            return;
        }

        $category = Category::find($this->confirmingDelete);

        if ($category) {
            $category->delete();
            session()->flash('status', 'Category deleted successfully.');
        }

        $this->confirmingDelete = null;
        $this->dispatch('refreshCategories');
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    protected function rules(): array
    {
        $ignoreId = $this->isEditing ? $this->categoryId : null;

        $parentRules = ['nullable', 'exists:categories,id'];

        if ($ignoreId) {
            $parentRules[] = Rule::notIn([$ignoreId]);
        }

        return [
            'form.parent_id' => $parentRules,
            'form.name' => ['required', 'string', 'max:255'],
            'form.slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($ignoreId)],
            'form.description' => ['nullable', 'string'],
            'form.menu_order' => ['nullable', 'integer', 'min:0'],
            'form.is_active' => ['boolean'],
        ];
    }

    protected function resetForm(): void
    {
        $this->form = [
            'parent_id' => null,
            'name' => '',
            'slug' => '',
            'description' => '',
            'menu_order' => 0,
            'is_active' => true,
        ];

        $this->categoryId = null;
        $this->isEditing = false;
        $this->confirmingDelete = null;
    }
}
