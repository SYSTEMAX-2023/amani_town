<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class PricingStructure extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'sqm_price','currency','area_id','category_id','created_by','updated_by'
    ];

    protected $casts = ['sqm_price' => 'decimal:2'];
}
