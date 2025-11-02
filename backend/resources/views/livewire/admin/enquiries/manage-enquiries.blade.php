<div class="py-10">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
            <div class="px-6 py-6 space-y-4 border-b border-gray-200">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Customer Enquiries</h2>
                        <p class="mt-1 text-sm text-gray-600">Track leads captured via the ?Enquire Now? button and follow up within SLA.</p>
                    </div>
                    <div class="relative">
                        <x-input type="text" placeholder="Search name, email, phone, company" wire:model.debounce.500ms="search" class="w-full sm:w-96" />
                        <span class="absolute inset-y-0 end-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z" />
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
                    <div>
                        <x-label value="Status" />
                        <select wire:model="filterStatus" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="all">All</option>
                            <option value="open">Open</option>
                            <option value="{{ \App\Models\Enquiry::STATUS_NEW }}">New</option>
                            <option value="{{ \App\Models\Enquiry::STATUS_IN_PROGRESS }}">In progress</option>
                            <option value="{{ \App\Models\Enquiry::STATUS_CLOSED }}">Closed</option>
                        </select>
                    </div>
                    <div>
                        <x-label value="From" />
                        <x-input type="date" wire:model="filterDateFrom" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-label value="To" />
                        <x-input type="date" wire:model="filterDateTo" class="mt-1 block w-full" />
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
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">Aging</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($enquiries as $enquiry)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex flex-col">
                                        <span>{{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                                        <span class="text-xs text-gray-500">{{ $enquiry->created_at->diffForHumans() }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-900">{{ $enquiry->name }}</span>
                                        <a href="mailto:{{ $enquiry->email }}" class="text-xs text-indigo-600 hover:text-indigo-800">{{ $enquiry->email }}</a>
                                        @if ($enquiry->phone)
                                            <a href="tel:{{ $enquiry->phone }}" class="text-xs text-indigo-600 hover:text-indigo-800">{{ $enquiry->phone }}</a>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $enquiry->company ?? '?' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $enquiry->product?->title ?? 'General enquiry' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $enquiry->status === \App\Models\Enquiry::STATUS_NEW ? 'bg-yellow-100 text-yellow-800' : ($enquiry->status === \App\Models\Enquiry::STATUS_IN_PROGRESS ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700') }}">
                                            {{ ucfirst(str_replace('_', ' ', $enquiry->status)) }}
                                        </span>
                                        <button wire:click="setStatus({{ $enquiry->id }}, '{{ \App\Models\Enquiry::STATUS_IN_PROGRESS }}')" class="text-xs text-indigo-600 hover:text-indigo-800">Mark in-progress</button>
                                        <button wire:click="setStatus({{ $enquiry->id }}, '{{ \App\Models\Enquiry::STATUS_CLOSED }}')" class="text-xs text-emerald-600 hover:text-emerald-800">Close</button>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    @php
                                        $aging = $enquiry->created_at->diffInDays(now());
                                    @endphp
                                    <span class="font-medium {{ $enquiry->status !== \App\Models\Enquiry::STATUS_CLOSED && $aging >= config('enquiries.sla_days_threshold', 3) ? 'text-red-600' : 'text-gray-600' }}">{{ $aging }} day(s)</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center gap-3">
                                        <button wire:click="viewEnquiry({{ $enquiry->id }})" class="text-indigo-600 hover:text-indigo-900 font-medium">View</button>
                                        @if ($enquiry->status !== \App\Models\Enquiry::STATUS_NEW)
                                            <button wire:click="setStatus({{ $enquiry->id }}, '{{ \App\Models\Enquiry::STATUS_NEW }}')" class="text-sm text-gray-600 hover:text-gray-800">Mark new</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">No enquiries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $enquiries->links() }}
            </div>
        </div>
    </div>

    <x-dialog-modal wire:model="viewingEnquiry">
        <x-slot name="title">
            Enquiry #{{ $viewingEnquiry?->id }}
        </x-slot>

        <x-slot name="content">
            @if ($viewingEnquiry)
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-900">Customer details</h3>
                        <dl class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Name</dt>
                                <dd class="text-sm text-gray-800">{{ $viewingEnquiry->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Email</dt>
                                <dd class="text-sm text-indigo-600"><a href="mailto:{{ $viewingEnquiry->email }}">{{ $viewingEnquiry->email }}</a></dd>
                            </div>
                            @if ($viewingEnquiry->phone)
                                <div>
                                    <dt class="text-xs uppercase text-gray-500">Phone</dt>
                                    <dd class="text-sm text-indigo-600"><a href="tel:{{ $viewingEnquiry->phone }}">{{ $viewingEnquiry->phone }}</a></dd>
                                </div>
                            @endif
                            @if ($viewingEnquiry->company)
                                <div>
                                    <dt class="text-xs uppercase text-gray-500">Company</dt>
                                    <dd class="text-sm text-gray-800">{{ $viewingEnquiry->company }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-900">Product</h3>
                        <p class="mt-2 text-sm text-gray-700">{{ $viewingEnquiry->product?->title ?? 'General catalogue enquiry' }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-900">Message</h3>
                        <p class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ $viewingEnquiry->message }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs uppercase text-gray-500">Submitted</dt>
                            <dd class="text-sm text-gray-700">{{ $viewingEnquiry->created_at->format('d M Y, h:i A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase text-gray-500">First viewed</dt>
                            <dd class="text-sm text-gray-700">{{ optional($viewingEnquiry->first_viewed_at)->diffForHumans() ?? 'Not yet' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase text-gray-500">Status</dt>
                            <dd class="text-sm text-gray-700 capitalize">{{ str_replace('_', ' ', $viewingEnquiry->status) }}</dd>
                        </div>
                    </div>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="closeModal">Close</x-secondary-button>
            @if ($viewingEnquiry)
                <x-primary-button class="ms-3" wire:click="setStatus({{ $viewingEnquiry->id }}, '{{ \App\Models\Enquiry::STATUS_IN_PROGRESS }}')">Mark in-progress</x-primary-button>
                <x-danger-button class="ms-3" wire:click="setStatus({{ $viewingEnquiry->id }}, '{{ \App\Models\Enquiry::STATUS_CLOSED }}')">Mark closed</x-danger-button>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
