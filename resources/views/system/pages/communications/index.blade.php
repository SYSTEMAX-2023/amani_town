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
                            <li class="breadcrumb-item active" aria-current="page"> list </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Communications</h4>
                    <a href="{{ route('communications.create') }}" class="btn btn-primary btn-sm">New Communication</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>ID</th><th>Subject</th><th>Status</th><th>Sent/Total</th><th>Failed</th><th>Created</th><th></th></tr></thead>
                        <tbody>
                        @foreach($comms as $c)
                            <tr>
                                <td>#{{ $c->id }}</td>
                                <td>{{ $c->subject }}</td>
                                <td><span class="badge text-bg-{{ $c->status==='sent'?'success':($c->status==='failed'?'danger':($c->status==='sending'?'info':'secondary')) }}">{{ $c->status }}</span></td>
                                <td>{{ $c->sent }} / {{ $c->total_count }}</td>
                                <td>{{ $c->failed }}</td>
                                <td>{{ $c->created_at->format('Y-m-d H:i') }}</td>
                                <td><a class="btn btn-light btn-sm" href="{{ route('communications.show',$c) }}">View</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $comms->links() }}
            </div>
            <!--end page-content-wrapper-->

            @section('scripts')

            @endsection
            @include('system.pages.all_footer')
