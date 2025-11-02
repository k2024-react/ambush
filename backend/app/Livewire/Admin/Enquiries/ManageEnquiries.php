<?php

namespace App\Livewire\Admin\Enquiries;

use App\Models\Enquiry;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ManageEnquiries extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = 'all';
    public ?string $filterDateFrom = null;
    public ?string $filterDateTo = null;
    public int $perPage = 20;

    public ?Enquiry $viewingEnquiry = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => 'all'],
        'filterDateFrom' => ['except' => null],
        'filterDateTo' => ['except' => null],
    ];

    public function render()
    {
        $enquiries = Enquiry::query()
            ->with('product')
            ->when($this->search, function ($query) {
                $query->where(function ($inner) {
                    $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%')
                        ->orWhere('company', 'like', '%'.$this->search.'%')
                        ->orWhere('phone', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterStatus !== 'all', function ($query) {
                if ($this->filterStatus === 'open') {
                    $query->whereIn('status', [Enquiry::STATUS_NEW, Enquiry::STATUS_IN_PROGRESS]);
                } else {
                    $query->where('status', $this->filterStatus);
                }
            })
            ->when($this->filterDateFrom, function ($query) {
                $query->whereDate('created_at', '>=', $this->filterDateFrom);
            })
            ->when($this->filterDateTo, function ($query) {
                $query->whereDate('created_at', '<=', $this->filterDateTo);
            })
            ->orderByDesc('created_at')
            ->paginate($this->perPage);

        return view('livewire.admin.enquiries.manage-enquiries', [
            'enquiries' => $enquiries,
        ]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedFilterDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedFilterDateTo(): void
    {
        $this->resetPage();
    }

    public function viewEnquiry(int $enquiryId): void
    {
        $this->viewingEnquiry = Enquiry::with('product')->findOrFail($enquiryId);

        if (! $this->viewingEnquiry->first_viewed_at) {
            $this->viewingEnquiry->update(['first_viewed_at' => now()]);
        }
    }

    public function closeModal(): void
    {
        $this->viewingEnquiry = null;
    }

    public function setStatus(int $enquiryId, string $status): void
    {
        if (! in_array($status, [Enquiry::STATUS_NEW, Enquiry::STATUS_IN_PROGRESS, Enquiry::STATUS_CLOSED], true)) {
            return;
        }

        $enquiry = Enquiry::findOrFail($enquiryId);
        $enquiry->status = $status;

        if ($status === Enquiry::STATUS_IN_PROGRESS && ! $enquiry->first_viewed_at) {
            $enquiry->first_viewed_at = now();
        }

        if ($status === Enquiry::STATUS_CLOSED) {
            $enquiry->closed_at = now();
        }

        if ($status !== Enquiry::STATUS_CLOSED) {
            $enquiry->closed_at = null;
        }

        $enquiry->save();

        session()->flash('status', 'Enquiry updated successfully.');

        if ($this->viewingEnquiry && $this->viewingEnquiry->id === $enquiryId) {
            $this->viewingEnquiry->refresh();
        }
    }
}
