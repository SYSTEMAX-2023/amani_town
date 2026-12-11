<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
class PlotCategory extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'cat_code',
        'sqm_price',
        'status',
        'created_by',
        'updated_by',
    ];

    public function plot()
    {
        return $this->hasMany(Plot::class, 'category_id')->with('booking');
    }
}
