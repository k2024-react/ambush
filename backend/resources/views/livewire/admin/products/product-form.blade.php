@php use Illuminate\Support\Facades\Storage; @endphp

<div class="py-10">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="px-6 py-6 space-y-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-lg font-medium text-gray-900">{{ $isEditing ? 'Edit Product' : 'Create Product' }}</h2>
                            <p class="mt-1 text-sm text-gray-600">Complete the required information to publish the product on the storefront.</p>
                        </div>
                        <a href="{{ route('admin.products') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Back to products</a>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <x-label for="product-title" value="Title" />
                            <x-input id="product-title" type="text" wire:model.defer="form.title" class="mt-1 block w-full" />
                            <x-input-error for="form.title" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-slug" value="Slug (optional)" />
                            <x-input id="product-slug" type="text" wire:model.defer="form.slug" class="mt-1 block w-full" placeholder="Auto-generated if left blank" />
                            <x-input-error for="form.slug" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-category" value="Category" />
                            <select id="product-category" wire:model.defer="form.category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="form.category_id" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-brand" value="Brand" />
                            <select id="product-brand" wire:model.defer="form.brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">No brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand['id'] }}">{{ $brand['name'] }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="form.brand_id" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-price" value="Selling Price" />
                            <x-input id="product-price" type="number" step="0.01" min="0" wire:model.defer="form.price" class="mt-1 block w-full" placeholder="0.00" />
                            <x-input-error for="form.price" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-mrp" value="MRP" />
                            <x-input id="product-mrp" type="number" step="0.01" min="0" wire:model.defer="form.mrp" class="mt-1 block w-full" placeholder="0.00" />
                            <x-input-error for="form.mrp" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-stock" value="Stock" />
                            <x-input id="product-stock" type="number" min="0" wire:model.defer="form.stock" class="mt-1 block w-full" />
                            <x-input-error for="form.stock" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="product-status" value="Status" />
                            <select id="product-status" wire:model.defer="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="{{ \App\Models\Product::STATUS_DRAFT }}">Draft</option>
                                <option value="{{ \App\Models\Product::STATUS_PUBLISHED }}">Published</option>
                                <option value="{{ \App\Models\Product::STATUS_ARCHIVED }}">Archived</option>
                            </select>
                            <x-input-error for="form.status" class="mt-2" />
                        </div>

                        <div class="md:col-span-2 flex items-center">
                            <input id="product-featured" type="checkbox" wire:model.defer="form.featured" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <label for="product-featured" class="ms-2 text-sm text-gray-600">Highlight product on landing and category pages</label>
                        </div>
                    </div>

                    <div>
                        <x-label for="product-description" value="Description" />
                        <textarea id="product-description" rows="5" wire:model.defer="form.description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        <x-input-error for="form.description" class="mt-2" />
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-medium text-gray-900">Specifications</h3>
                            <button type="button" wire:click="addSpecRow" class="text-sm text-indigo-600 hover:text-indigo-800">Add row</button>
                        </div>
                        <div class="space-y-2">
                            @foreach ($specRows as $index => $row)
                                <div class="grid grid-cols-1 gap-2 md:grid-cols-12">
                                    <div class="md:col-span-5">
                                        <x-input type="text" placeholder="Key" wire:model.defer="specRows.{{ $index }}.key" />
                                        <x-input-error for="specRows.{{ $index }}.key" class="mt-1" />
                                    </div>
                                    <div class="md:col-span-6">
                                        <x-input type="text" placeholder="Value" wire:model.defer="specRows.{{ $index }}.value" />
                                        <x-input-error for="specRows.{{ $index }}.value" class="mt-1" />
                                    </div>
                                    <div class="md:col-span-1 flex items-center justify-end">
                                        <button type="button" wire:click="removeSpecRow({{ $index }})" class="text-sm text-red-600 hover:text-red-800">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-sm font-medium text-gray-900">Media</h3>

                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                            <div class="space-y-3">
                                <p class="text-sm text-gray-600">Existing images</p>
                                @if (empty($existingImages))
                                    <p class="text-sm text-gray-500">No images uploaded yet.</p>
                                @else
                                    <div class="space-y-3">
                                        @foreach ($existingImages as $image)
                                            <div class="flex items-center gap-3 p-3 border rounded-md">
                                                <img src="{{ $image['url'] }}" class="h-16 w-16 object-cover rounded" alt="Product image" />
                                                <div class="flex-1 space-y-2">
                                                    <label class="flex items-center text-sm text-gray-600">
                                                        <input type="radio" name="primary_image" wire:click="selectPrimaryImage({{ $image['id'] }})" {{ $image['is_primary'] ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:border-indigo-500 focus:ring-indigo-500" />
                                                        <span class="ms-2">Primary image</span>
                                                    </label>
                                                    <label class="flex items-center text-sm text-gray-600">
                                                        <input type="checkbox" wire:click="toggleRemoveImage({{ $image['id'] }})" {{ in_array($image['id'], $removeImageIds, true) ? 'checked' : '' }} class="rounded border-gray-300 text-red-600 focus:border-red-500 focus:ring-red-500" />
                                                        <span class="ms-2">Remove</span>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-3">
                                <p class="text-sm text-gray-600">Upload new images</p>
                                <input type="file" wire:model="images" multiple accept="image/*" class="w-full text-sm" />
                                <x-input-error for="images" class="mt-1" />
                                @foreach ($errors->get('images.*') as $error)
                                    <p class="text-sm text-red-600">{{ $error[0] }}</p>
                                @endforeach

                                <div class="grid grid-cols-2 gap-3" wire:loading.flex wire:target="images">
                                    <div class="col-span-2 text-sm text-gray-500">Uploading...</div>
                                </div>

                                @if (!empty($images))
                                    <div class="grid grid-cols-2 gap-3">
                                        @foreach ($images as $uploaded)
                                            <div class="border rounded-md p-2">
                                                <img src="{{ $uploaded->temporaryUrl() }}" class="h-20 w-full object-cover rounded" alt="Preview" />
                                                <p class="mt-2 text-xs text-gray-500 truncate">{{ $uploaded->getClientOriginalName() }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 text-right border-t border-gray-200">
                    <a href="{{ route('admin.products') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                    <x-primary-button type="submit" class="ms-3">Save Product</x-primary-button>
                </div>
            </div>
        </form>
    </div>
</div>
