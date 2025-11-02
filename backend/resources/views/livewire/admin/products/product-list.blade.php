@php use Illuminate\Support\Facades\Storage; @endphp

<div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-6 py-6 border-b border-gray-200 space-y-4">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Manage Products</h2>
                        <p class="mt-1 text-sm text-gray-600">Browse, filter, and maintain catalogue items shown on the storefront.</p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="relative">
                            <x-input type="text" placeholder="Search products..." wire:model.debounce.500ms="search" class="w-full sm:w-72" />
                            <span class="absolute inset-y-0 end-3 flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z" />
                                </svg>
                            </span>
                        </div>
                        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Add Product</a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
                    <div>
                        <x-label value="Category" />
                        <select wire:model="filterCategory" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-label value="Brand" />
                        <select wire:model="filterBrand" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All brands</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-label value="Status" />
                        <select wire:model="filterStatus" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="all">All statuses</option>
                            <option value="{{ \App\Models\Product::STATUS_PUBLISHED }}">Published</option>
                            <option value="{{ \App\Models\Product::STATUS_DRAFT }}">Draft</option>
                            <option value="{{ \App\Models\Product::STATUS_ARCHIVED }}">Archived</option>
                            <option value="trash">Trash</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center text-sm text-gray-600">
                            <input type="checkbox" wire:model="showTrashed" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <span class="ms-2">Include trashed</span>
                        </label>
                    </div>
                </div>

                @if (session()->has('status'))
                    <div class="rounded-md bg-emerald-50 border border-emerald-100 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Brand</th>
                            <th class="px-6 py-3 text-end text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Featured</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Updated</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($products as $product)
                            <tr class="{{ $product->trashed() ? 'bg-gray-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @if ($product->primaryImage)
                                            <img src="{{ Storage::disk('public')->url($product->primaryImage->path) }}" class="h-12 w-12 object-cover rounded border border-gray-200" alt="{{ $product->title }}" />
                                        @else
                                            <span class="h-12 w-12 flex items-center justify-center rounded border border-dashed border-gray-300 text-xs text-gray-400">No image</span>
                                        @endif
                                        <div class="flex flex-col">
                                            <span class="font-medium text-gray-900">{{ $product->title }}</span>
                                            <span class="text-sm text-gray-500">{{ $product->slug }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $product->category?->name ?? '?' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $product->brand?->name ?? '?' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-end">
                                    @if (! is_null($product->price))
                                        ?{{ number_format($product->price, 2) }}
                                    @else
                                        ?
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-600">{{ $product->stock }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->status === \App\Models\Product::STATUS_PUBLISHED ? 'bg-emerald-100 text-emerald-800' : ($product->status === \App\Models\Product::STATUS_DRAFT ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-200 text-gray-700') }}">{{ ucfirst(str_replace('_', ' ', $product->status)) }}</span>
                                        <button wire:click="setStatus({{ $product->id }}, '{{ $product->status === \App\Models\Product::STATUS_PUBLISHED ? \App\Models\Product::STATUS_DRAFT : \App\Models\Product::STATUS_PUBLISHED }}')" class="text-xs px-2.5 py-1 rounded-md border border-gray-300 text-gray-600 hover:bg-gray-100">
                                            {{ $product->status === \App\Models\Product::STATUS_PUBLISHED ? 'Move to draft' : 'Publish' }}
                                        </button>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <button wire:click="toggleFeatured({{ $product->id }})" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->featured ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $product->featured ? 'Featured' : 'Standard' }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ optional($product->updated_at)->diffForHumans() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                        @if ($product->trashed())
                                            <button wire:click="restore({{ $product->id }})" class="text-emerald-600 hover:text-emerald-800 font-medium">Restore</button>
                                            <button wire:click="forceDelete({{ $product->id }})" class="text-red-600 hover:text-red-800 font-medium">Delete forever</button>
                                        @else
                                            <button wire:click="delete({{ $product->id }})" class="text-red-600 hover:text-red-800 font-medium">Trash</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-6 text-center text-sm text-gray-500">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
