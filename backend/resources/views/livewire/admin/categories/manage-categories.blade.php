<div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-6 py-6 border-b border-gray-200 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-medium text-gray-900">Manage Categories</h2>
                    <p class="mt-1 text-sm text-gray-600">Organise the catalogue hierarchy used across the storefront mega-menu.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative">
                        <x-input type="text" placeholder="Search categories..." wire:model.debounce.500ms="search" class="w-full sm:w-64" />
                        <span class="absolute inset-y-0 end-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z" />
                            </svg>
                        </span>
                    </div>
                    <x-primary-button wire:click="create">Add Category</x-primary-button>
                </div>
            </div>

            @if (session()->has('status'))
                <div class="px-6 py-4 bg-emerald-50 text-emerald-700 border-b border-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            <div class="px-0 py-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Parent</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Children</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Products</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Updated</th>
                                <th scope="col" class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($categories as $category)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="font-medium text-gray-900">{{ $category->name }}</span>
                                            <span class="text-sm text-gray-500">{{ $category->slug }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $category->parent?->name ?? '?' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-600">
                                        {{ $category->children_count ?? 0 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-600">
                                        {{ $category->products_count ?? 0 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($category->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Active</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ optional($category->updated_at)->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <div class="flex items-center gap-3">
                                            <button wire:click="edit({{ $category->id }})" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</button>
                                            <button wire:click="confirmDelete({{ $category->id }})" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $categories->links() }}
            </div>
        </div>
    </div>

    <x-dialog-modal wire:model="showForm">
        <x-slot name="title">
            {{ $isEditing ? 'Edit Category' : 'Create Category' }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="category-name" value="Name" />
                    <x-input id="category-name" type="text" class="mt-1 block w-full" wire:model.defer="form.name" />
                    <x-input-error for="form.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="category-slug" value="Slug (optional)" />
                    <x-input id="category-slug" type="text" class="mt-1 block w-full" wire:model.defer="form.slug" placeholder="Auto-generated if left blank" />
                    <x-input-error for="form.slug" class="mt-2" />
                </div>

                <div>
                    <x-label for="category-parent" value="Parent" />
                    <select id="category-parent" wire:model.defer="form.parent_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">? None ?</option>
                        @foreach ($parentOptions as $parent)
                            @if($categoryId !== $parent->id)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    <x-input-error for="form.parent_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="category-description" value="Description" />
                    <textarea id="category-description" rows="3" wire:model.defer="form.description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    <x-input-error for="form.description" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-label for="category-menu-order" value="Menu Order" />
                        <x-input id="category-menu-order" type="number" min="0" class="mt-1 block w-full" wire:model.defer="form.menu_order" />
                        <x-input-error for="form.menu_order" class="mt-2" />
                    </div>

                    <div class="flex items-center mt-6">
                        <input id="category-active" type="checkbox" wire:model.defer="form.is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <label for="category-active" class="ms-2 text-sm text-gray-600">Display in storefront</label>
                    </div>
                    <x-input-error for="form.is_active" class="sm:col-span-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="cancel" wire:loading.attr="disabled">Cancel</x-secondary-button>
            <x-primary-button class="ms-3" wire:click="save" wire:loading.attr="disabled">Save</x-primary-button>
        </x-slot>
    </x-dialog-modal>

    <x-confirmation-modal wire:model="confirmingDelete">
        <x-slot name="title">Delete Category</x-slot>
        <x-slot name="content">
            Are you sure you want to delete this category? Child categories will be moved to the root level and associated products will inherit their parent hierarchy.
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$set('confirmingDelete', null)">Cancel</x-secondary-button>
            <x-danger-button class="ms-3" wire:click="delete" wire:loading.attr="disabled">Delete</x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
