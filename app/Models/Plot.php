<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
class Plot extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'plot_code','plot_no','name','geometry','centroid_lat','centroid_lng','category_id','created_by','updated_by',
        'style_hex','status','size_sqm','land_use','use_code','area_id','boundary_east','boundary_west',
        'boundary_north','boundary_south','size_east','size_west','size_south','size_north','for_sale','show_on_map'
    ];

    protected $casts = [
        'geometry' => 'array',
        'size_sqm' => 'decimal:2',
    ];

    public function plotArea(): BelongsTo
    {
        return $this->belongsTo(PlotArea::class,'area_id');
    }

    public  function booking(): HasOne
    {
        return $this->hasOne(Booking::class, 'plot_id');
    }

    public  function category(): BelongsTo
    {
        return $this->belongsTo(PlotCategory::class, 'category_id');
    }
}
