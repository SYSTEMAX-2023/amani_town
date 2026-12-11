<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapLayer extends Model
{
   // protected $table = 'map_layers';

    protected $fillable = [
        'area_id','name','layer_type','geojson','style','z_index','interactive','created_by'
    ];

    protected $casts = [
        'geojson' => 'array',
        'style'   => 'array',
        'interactive' => 'boolean',
    ];
}
