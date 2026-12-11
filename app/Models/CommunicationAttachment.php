<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationAttachment extends Model
{
    protected $fillable = ['communication_id','original_name','stored_path','size','mime'];

    public function communication(){ return $this->belongsTo(Communication::class); }
}
