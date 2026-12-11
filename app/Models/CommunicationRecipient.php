<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationRecipient extends Model
{
    protected $fillable = [
        'communication_id','user_id','email','name','status','error','sent_at'
    ];
    protected $casts = ['sent_at' => 'datetime'];

    public function communication(){ return $this->belongsTo(Communication::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
