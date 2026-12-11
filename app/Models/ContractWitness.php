<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractWitness extends Model
{
    use HasFactory;

     protected $fillable = [
         'name','address','title','category','phone','ward','district','region','show_on_contract','area_id'
     ];

     public function area()
     {
         return $this->belongsTo(PlotArea::class, 'area_id');
     }
}
