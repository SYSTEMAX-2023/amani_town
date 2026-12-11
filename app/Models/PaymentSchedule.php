<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    protected $fillable = [
        'booking_id','plot_id','user_id','period_number','start_date','due_date','amount','amount_paid','fully_paid_at','status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date'   => 'date',
    ];

    public function plot() {
        return $this->belongsTo(Plot::class, 'plot_id');
    }

    public function booking() {
        return $this->belongsTo(Booking::class, 'booking_id');
    }


}
