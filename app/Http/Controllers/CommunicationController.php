<?php

namespace App\Http\Controllers;

use App\Jobs\DispatchCommunication;
use App\Models\Communication;
use App\Models\CommunicationAttachment;
use App\Models\CommunicationRecipient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CommunicationController extends Controller
{
    public function index()
    {
        $comms = Communication::withCount([
            'recipients as pending' => fn($q) => $q->where('status','pending'),
            'recipients as sent'    => fn($q) => $q->where('status','sent'),
            'recipients as failed'  => fn($q) => $q->where('status','failed'),
        ])->latest()->paginate(20);

        return view('system.pages.communications.index', compact('comms'));
    }

    public function create()
    {
        return view('system.pages.communications.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'subject'           => ['required','string','max:200'],
            'body_html'         => ['required','string'],
            'all_customers'     => ['nullable','boolean'],
            'recipient_ids'     => ['array'],
            'recipient_ids.*'   => ['integer','exists:users,id'],
            'scheduled_at'      => ['nullable','date'],
            'attachments'       => ['nullable','array','max:10'],
            'attachments.*'     => ['file','max:10240'], // 10MB
        ]);

        // Enforce either all_customers OR at least one recipient
        $all = (bool)($data['all_customers'] ?? false);
        if (!$all && empty($data['recipient_ids'])) {
            return back()->withErrors(['recipient_ids' => 'Select at least one recipient or choose All Customers.'])
                ->withInput();
        }

        $body = function_exists('clean') ? clean($data['body_html'], 'default') : $data['body_html'];

        $comm = DB::transaction(function () use ($r, $data, $body, $all) {
            $comm = Communication::create([
                'sender_id'    => $r->user()->id,
                'subject'      => $data['subject'],
                'body_html'    => $body,
                'status'       => 'draft',
                'scheduled_at' => $data['scheduled_at'] ?? null,
            ]);

            // 1) Build recipients
            if ($all) {
                // Chunk to avoid memory spikes on large user tables
                User::where('user_type','customer')
                    ->whereNotNull('email')
                    ->where('email','<>','')
                    ->select('id','fname','email')
                    ->chunkById(1000, function ($chunk) use ($comm) {
                        $rows = [];
                        foreach ($chunk as $u) {
                            $rows[] = [
                                'communication_id' => $comm->id,
                                'user_id' => $u->id,
                                'email'   => $u->email,
                                'name'    => $u->fname,
                                'status'  => 'pending',
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                        if ($rows) CommunicationRecipient::insert($rows);
                    });
            } else {
                $users = User::whereIn('id', $data['recipient_ids'] ?? [])
                    ->where('user_type','customer')
                    ->whereNotNull('email')
                    ->where('email','<>','')
                    ->select('id','fname','email')
                    ->get();

                if ($users->isEmpty()) {
                    abort(422, 'Selected users are not customers or missing emails.');
                }

                $rows = $users->map(fn($u) => [
                    'communication_id' => $comm->id,
                    'user_id' => $u->id,
                    'email'   => $u->email,
                    'name'    => $u->fname,
                    'status'  => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->all();
                CommunicationRecipient::insert($rows);
            }

            $comm->recomputeCounters();

            // 2) Save attachments
            if ($files = request()->file('attachments')) {
                foreach ($files as $file) {
                    $path = $file->store("communications/{$comm->id}", ['disk' => 'local']);
                    CommunicationAttachment::create([
                        'communication_id' => $comm->id,
                        'original_name'    => $file->getClientOriginalName(),
                        'stored_path'      => $path,
                        'size'             => $file->getSize(),
                        'mime'             => $file->getMimeType(),
                    ]);
                }
            }

            return $comm;
        });

        // 3) Dispatch now or later
        if (empty($data['scheduled_at']) || now()->greaterThanOrEqualTo($data['scheduled_at'])) {
            $comm->markQueued();
            DispatchCommunication::dispatch($comm->id);
        } else {
            $comm->update(['status' => 'queued']);
        }

        return redirect()->route('communications.show', $comm)->with('ok', 'Message queued.');
    }

    public function show(Communication $communication)
    {
        $communication->load([
            'recipients' => fn($q) => $q->latest()->limit(50),
            'attachments'
        ]);
        return view('system.pages.communications.show', compact('communication'));
    }

    public function status(Communication $communication)
    {
        $communication->recomputeCounters();
        return response()->json([
            'status'  => $communication->status,
            'total'   => $communication->total_count,
            'sent'    => $communication->sent_count,
            'failed'  => $communication->fail_count,
            'pending' => $communication->total_count - $communication->sent_count - $communication->fail_count,
        ]);
    }
}
