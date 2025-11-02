<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEnquiryRequest;
use App\Http\Resources\EnquiryResource;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max($request->integer('per_page', 20), 1), 100);

        $enquiries = Enquiry::query()
            ->with(['product'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('product'), function ($query) use ($request) {
                $product = $request->input('product');
                $query->where(function ($inner) use ($product) {
                    if (is_numeric($product)) {
                        $inner->where('product_id', $product);
                    } else {
                        $inner->whereHas('product', fn ($productQuery) => $productQuery->where('slug', $product));
                    }
                });
            })
            ->when($request->boolean('unassigned'), fn ($query) => $query->whereNull('product_id'))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim();
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return EnquiryResource::collection($enquiries);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(Response::HTTP_METHOD_NOT_ALLOWED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Enquiry $enquiry): EnquiryResource
    {
        if (! $enquiry->first_viewed_at) {
            $enquiry->update(['first_viewed_at' => now()]);
        }

        return EnquiryResource::make($enquiry->fresh(['product']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEnquiryRequest $request, Enquiry $enquiry): EnquiryResource
    {
        $enquiry->update($request->validated());

        return EnquiryResource::make($enquiry->fresh(['product']))->additional([
            'message' => 'Enquiry updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enquiry $enquiry)
    {
        abort(Response::HTTP_METHOD_NOT_ALLOWED);
    }
}
