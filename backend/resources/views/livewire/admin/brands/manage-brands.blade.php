@php use Illuminate\Support\Facades\Storage; @endphp

<div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-6 py-6 border-b border-gray-200 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-medium text-gray-900">Manage Brands</h2>
                    <p class="mt-1 text-sm text-gray-600">Upload brand logos and control their visibility across the catalogue.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative">
                        <x-input type="text" placeholder="Search brands..." wire:model.debounce.500ms="search" class="w-full sm:w-64" />
                        <span class="absolute inset-y-0 end-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z" />
                            </svg>
                        </span>
                    </div>
                    <x-primary-button wire:click="create">Add Brand</x-primary-button>
                </div>
            </div>

            @if (session()->has('status'))
                <div class="px-6 py-4 bg-emerald-50 text-emerald-700 border-b border-emerald-100">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Logo</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Website</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Products</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Updated</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($brands as $brand)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($brand->logo_path)
                                        <img src="{{ Storage::disk('public')->url($brand->logo_path) }}" alt="{{ $brand->name }} logo" class="h-12 w-12 object-contain rounded border border-gray-200" />
                                    @else
                                        <span class="text-sm text-gray-400">No logo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-900">{{ $brand->name }}</span>
                                        <span class="text-sm text-gray-500">{{ $brand->slug }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600">
                                    @if ($brand->website_url)
                                        <a href="{{ $brand->website_url }}" target="_blank" rel="noopener" class="hover:underline">{{ $brand->website_url }}</a>
                                    @else
                                        <span class="text-gray-400">?</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-600">
                                    {{ $brand->products_count ?? 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($brand->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Active</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">Hidden</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ optional($brand->updated_at)->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center gap-3">
                                        <button wire:click="edit({{ $brand->id }})" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</button>
                                        <button wire:click="confirmDelete({{ $brand->id }})" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">No brands found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $brands->links() }}
            </div>
        </div>
    </div>

    <x-dialog-modal wire:model="showForm">
        <x-slot name="title">{{ $isEditing ? 'Edit Brand' : 'Create Brand' }}</x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="brand-name" value="Name" />
                    <x-input id="brand-name" type="text" class="mt-1 block w-full" wire:model.defer="form.name" />
                    <x-input-error for="form.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="brand-slug" value="Slug (optional)" />
                    <x-input id="brand-slug" type="text" class="mt-1 block w-full" wire:model.defer="form.slug" placeholder="Auto-generated if left blank" />
                    <x-input-error for="form.slug" class="mt-2" />
                </div>

                <div>
                    <x-label for="brand-website" value="Website URL" />
                    <x-input id="brand-website" type="url" class="mt-1 block w-full" wire:model.defer="form.website_url" placeholder="https://example.com" />
                    <x-input-error for="form.website_url" class="mt-2" />
                </div>

                <div>
                    <x-label value="Logo" />
                    <div class="mt-2 flex items-center gap-4">
                        @if ($logo)
                            <img src="{{ $logo->temporaryUrl() }}" class="h-16 w-16 object-contain border border-gray-200 rounded" alt="Temporary preview" />
                        @elseif ($existingLogo)
                            <img src="{{ Storage::disk('public')->url($existingLogo) }}" class="h-16 w-16 object-contain border border-gray-200 rounded" alt="Existing logo" />
                        @else
                            <span class="text-sm text-gray-400">No logo selected</span>
                        @endif
                        <div class="flex-1">
                            <input type="file" wire:model="logo" accept="image/*" class="w-full text-sm" />
                            <x-input-error for="logo" class="mt-2" />
                        </div>
                    </div>
                    @if ($existingLogo && ! $logo)
                        <label class="mt-3 flex items-center text-sm text-gray-600">
                            <input type="checkbox" wire:model="removeLogo" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <span class="ms-2">Remove current logo</span>
                        </label>
                    @endif
                </div>

                <div class="flex items-center">
                    <input id="brand-active" type="checkbox" wire:model.defer="form.is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <label for="brand-active" class="ms-2 text-sm text-gray-600">Show brand in storefront filters</label>
                </div>
                <x-input-error for="form.is_active" />
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="cancel" wire:loading.attr="disabled">Cancel</x-secondary-button>
            <x-primary-button class="ms-3" wire:click="save" wire:loading.attr="disabled">Save</x-primary-button>
        </x-slot>
    </x-dialog-modal>

    <x-confirmation-modal wire:model="confirmingDelete">
        <x-slot name="title">Delete Brand</x-slot>
        <x-slot name="content">
            Deleting a brand removes its association from products but keeps the products published.
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$set('confirmingDelete', null)">Cancel</x-secondary-button>
            <x-danger-button class="ms-3" wire:click="delete" wire:loading.attr="disabled">Delete</x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
