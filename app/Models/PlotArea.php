<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
class PlotArea extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'size',
        'longitude',
        'latitude',
        'ward',
        'district',
        'region',
    ];

    public function plot(){
        return $this->hasMany(Plot::class, 'area_id');
    }
}
