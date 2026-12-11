<?php

namespace App\Jobs;

use App\Mail\BulkMail;
use App\Models\Communication;
use App\Models\CommunicationRecipient;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\RateLimitedWithRedis;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SendCommunicationToRecipient implements ShouldQueue
{
    use Queueable;

    public $communicationId;
    public $recipientId;

    /**
     * Create a new job instance.
     * @param $communicationId
     * @param $recipientId
     */
    public function __construct($communicationId, $recipientId)
    {
        $this->communicationId = $communicationId;
        $this->recipientId = $recipientId;
    }

    public function middleware()
    {
        return [new RateLimitedWithRedis('bulk-emails')];
    }

    public function backoff() { return [10, 60, 300]; }
    public function retryUntil() { return now()->addHours(3); }

    public function handle()
    {
        $comm = Communication::with('attachments:id,communication_id,original_name,stored_path,mime')->find($this->communicationId);
        $rcpt = CommunicationRecipient::find($this->recipientId);
        if ($rcpt->status === 'sent') return;

        $mailable = new BulkMail(optional($comm)->subject, optional($comm)->body_html);
        foreach (optional($comm)->attachments as $att) {
            $path = Storage::disk('local')->path($att->stored_path);
            $mailable->attach($path, ['as' => $att->original_name, 'mime' => $att->mime ?: null]);
        }

        Mail::to([$rcpt->email => $rcpt->name ?: $rcpt->email])->send($mailable);

        $rcpt->update(['status' => 'sent','sent_at' => now(),'error' => null]);
        optional($comm)->increment('sent_count');
    }

    public function failed(Exception $e)
    {
        if ($rcpt = CommunicationRecipient::find($this->recipientId)) {
            $rcpt->update(['status' => 'failed','error' => $e->getMessage()]);
        }
        if ($comm = Communication::find($this->communicationId)) {
            $comm->increment('fail_count');
        }
    }
}
