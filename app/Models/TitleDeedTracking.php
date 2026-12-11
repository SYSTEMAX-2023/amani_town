<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class TitleDeedTracking extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'user_id','booking_id','progress_note','created_by','updated_by'
    ];

    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
