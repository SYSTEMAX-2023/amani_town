<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DueExtension extends Model
{
    protected $fillable = ['from_date', 'to_date','booking_id'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function isActive(): bool
    {
        return today()->between($this->from_date, $this->to_date);
    }

    public function isExpired(): bool
    {
        return today()->greaterThan($this->to_date);
    }


}
