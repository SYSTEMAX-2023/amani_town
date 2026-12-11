<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'plot_id', 'user_id', 'amount', 'paid_at', 'pay_account', 'reference',
        'currency', 'attachment', 'status', 'description', 'created_by', 'updated_by'
    ];

    protected $casts = ['paid_at'=>'date'];

    public function allocations(){ return $this->hasMany(PaymentAllocation::class, 'payment_id'); }

    public function booking(){ return $this->belongsTo(Booking::class, 'booking_id'); }

    public function payAccount(){ return $this->belongsTo(PaymentAccount::class, 'pay_account'); }

    public function customer(){ return $this->belongsTo(User::class, 'user_id'); }

    public function plot(){ return $this->belongsTo(Plot::class, 'plot_id'); }

    public function schedules(){ return $this->hasMany(PaymentSchedule::class, 'booking_id'); }
}
