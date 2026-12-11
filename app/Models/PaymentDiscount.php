<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class PaymentDiscount extends Model
{
    protected static function booted(): void
    {
        static::deleting(static function ($discount) {
            if ($discount->booking?->settled) {
                throw new RuntimeException(
                    'Cannot delete discount after booking settlement.'
                );
            }
        });
    }

    protected $fillable  = ['amount', 'reason', 'approved_at', 'booking_id', 'approved_by'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
