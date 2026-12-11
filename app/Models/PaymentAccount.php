<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class PaymentAccount extends Model
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'account_name','account_number','merchant_name','swift_code','status','created_by','updated_by'
    ];
}
