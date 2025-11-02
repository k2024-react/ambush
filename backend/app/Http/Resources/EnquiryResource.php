<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnquiryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'message' => $this->message,
            'status' => $this->status,
            'product' => $this->when($this->relationLoaded('product') && $this->product, function () {
                return [
                    'id' => $this->product->id,
                    'title' => $this->product->title,
                    'slug' => $this->product->slug,
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
            'first_viewed_at' => $this->first_viewed_at?->toIso8601String(),
            'closed_at' => $this->closed_at?->toIso8601String(),
            'last_reminder_sent_at' => $this->last_reminder_sent_at?->toIso8601String(),
        ];
    }
}
