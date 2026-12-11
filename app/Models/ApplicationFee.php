<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class ApplicationFee extends Model
{
    use Notifiable, SoftDeletes, HasFactory;

    protected $fillable = [
        'amount','currency','created_by','updated_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2'
    ];
}
