@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Communication</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> details </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="container">
                <a href="{{ route('communications.index') }}" class="btn btn-light btn-sm mb-3">← Back</a>

                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="mb-2">{{ $communication->subject }}</h5>
                        <div class="text-muted small mb-2">
                            Status: <span id="status">{{ $communication->status }}</span>
                        </div>
                        <div class="progress mb-2" style="height: 10px;">
                            @php
                                $total = max(1,$communication->total_count);
                                $pct = intval(($communication->sent_count/$total)*100);
                            @endphp
                            <div id="bar" class="progress-bar" role="progressbar" style="width: {{ $pct }}%;"></div>
                        </div>
                        <div class="small">
                            Sent: <span id="sent">{{ $communication->sent_count }}</span> /
                            Total: <span id="total">{{ $communication->total_count }}</span> |
                            Failed: <span id="failed">{{ $communication->fail_count }}</span>
                        </div>
                    </div>
                </div>

                @if($communication->attachments->count())
                    <div class="card mb-3">
                        <div class="card-header">Attachments</div>
                        <ul class="list-group list-group-flush">
                            @foreach($communication->attachments as $a)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $a->original_name }} <small class="text-muted">({{ number_format($a->size/1024, 0) }} KB)</small></span>
                                    <span class="text-muted">{{ $a->mime }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">Recent recipients</div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Email</th><th>Name</th><th>Status</th><th>Sent At</th></tr></thead>
                            <tbody>
                            @foreach($communication->recipients as $r)
                                <tr>
                                    <td>{{ $r->email }}</td>
                                    <td>{{ $r->name }}</td>
                                    <td>
                                        @if($r->status==='sent') <span class="badge bg-success">sent</span>
                                        @elseif($r->status==='failed') <span class="badge bg-danger">failed</span>
                                        @else <span class="badge bg-secondary">pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $r->sent_at?->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->

@section('scripts')
    <script>
        setInterval(async () => {
            try {
                const res = await fetch('{{ route('communications.status', $communication) }}');
                const data = await res.json();
                document.getElementById('status').textContent = data.status;
                document.getElementById('sent').textContent = data.sent;
                document.getElementById('failed').textContent = data.failed;
                document.getElementById('total').textContent = data.total;
                const pct = Math.round((data.sent / Math.max(1, data.total)) * 100);
                document.getElementById('bar').style.width = pct + '%';
            } catch(e) { /* ignore */ }
        }, 2000);
    </script>
@endsection
@include('system.pages.all_footer')
