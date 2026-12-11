<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Communication extends Model
{
    protected $fillable = [
        'sender_id','subject','body_html','status','scheduled_at',
        'total_count','sent_count','fail_count'
    ];
    protected $casts = ['scheduled_at' => 'datetime'];

    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
    public function recipients() { return $this->hasMany(CommunicationRecipient::class); }
    public function attachments() { return $this->hasMany(CommunicationAttachment::class); }

    public function markSending(): void { $this->update(['status' => 'sending']); }
    public function markQueued(): void { $this->update(['status' => 'queued']); }

    public function recomputeCounters(): void {
        $this->update([
            'total_count' => $this->recipients()->count(),
            'sent_count'  => $this->recipients()->where('status','sent')->count(),
            'fail_count'  => $this->recipients()->where('status','failed')->count(),
        ]);
    }
}
