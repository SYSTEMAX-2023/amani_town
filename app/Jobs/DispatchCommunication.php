<?php

namespace App\Jobs;

use App\Models\Communication;
use Illuminate\Bus\Batch;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;

class DispatchCommunication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    public $communicationId;

    public function __construct($communicationId) {
        $this->communicationId = $communicationId;
    }

    public function handle()
    {
        $comm = Communication::with('recipients:id,communication_id')->find($this->communicationId);

        $jobs = $comm->recipients()->select('id')->get()
            ->map(fn($r) => new SendCommunicationToRecipient($comm->id, $r->id))
            ->all();

        $comm->markSending();

        Bus::batch($jobs)
            ->name("Communication #{$comm->id}")
            ->allowFailures()
            ->finally(function (Batch $batch) use ($comm) {
                $comm->recomputeCounters();
                $comm->update([
                    'status' => $comm->fail_count > 0
                        ? ($comm->sent_count > 0 ? 'sent' : 'failed')
                        : 'sent'
                ]);
            })
            ->dispatch();
    }
}
