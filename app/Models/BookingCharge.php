<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class BookingCharge extends Model
{
    use HasFactory,Notifiable;

    protected $fillable = ['booking_id','amount','charge_type','description','created_by','updated_by'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
