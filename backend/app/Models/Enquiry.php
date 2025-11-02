<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'product_id',
        'message',
        'status',
        'first_viewed_at',
        'closed_at',
        'last_reminder_sent_at',
    ];

    protected $casts = [
        'first_viewed_at' => 'datetime',
        'closed_at' => 'datetime',
        'last_reminder_sent_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => self::STATUS_NEW,
    ];

    protected static function booted(): void
    {
        static::saving(function (Enquiry $enquiry) {
            if ($enquiry->status === self::STATUS_IN_PROGRESS && empty($enquiry->first_viewed_at)) {
                $enquiry->first_viewed_at = now();
            }

            if ($enquiry->status === self::STATUS_CLOSED && empty($enquiry->closed_at)) {
                $enquiry->closed_at = now();
            }

            if ($enquiry->status !== self::STATUS_CLOSED && $enquiry->isDirty('status')) {
                $enquiry->closed_at = null;
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (! $status) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_NEW, self::STATUS_IN_PROGRESS]);
    }
}
