<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationFeePayment extends Model
{
    protected $fillable = [
        'amount','attachment','booking_id','user_id','pay_account','status'
    ];

    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payAccount(){
        return $this->belongsTo(PaymentAccount::class, 'pay_account');
    }
}
