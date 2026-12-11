<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class PaymentMethod extends Model
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'name','created_by','updated_by'
    ];
}
