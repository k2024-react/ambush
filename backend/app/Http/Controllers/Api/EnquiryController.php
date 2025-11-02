<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\NewEnquiryMail;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $enquiry = Enquiry::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'product_id' => $data['product_id'] ?? null,
            'message' => $data['message'],
        ]);

        $recipients = config('enquiries.notification_recipients');

        if (! empty($recipients)) {
            Mail::to($recipients)->send(new NewEnquiryMail($enquiry));
        }

        return response()->json([
            'message' => 'Thank you! Your enquiry has been received. Our sales team will contact you shortly.',
            'enquiry_id' => $enquiry->id,
        ], 201);
    }
}
