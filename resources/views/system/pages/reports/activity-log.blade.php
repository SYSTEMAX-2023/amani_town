@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Reports</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item active" aria-current="page">Activity Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm" id="data-table">
                            <thead>
                            <tr>
                                <th>SN</th>
                                <th>TimeStamp</th>
                                <th>User</th>
                                <th>Activity</th>
                                <th>Type</th>
                                <th>IP Address</th>
                                {{--            <th>User Agent</th>--}}
                                <th>Platform</th>
                                <th>Channel</th>
                                <th>Path</th>
                                {{--            <th>Browser</th>--}}
                            </tr>
                            </thead>
                            <tbody>
                            @if($activityLogs->count())
                                @foreach($activityLogs as $key => $activity)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ timeAgo($activity->created_at) }}</td>
                                        <td>{{ $activity?->user?->fname.' '.$activity?->user?->lname }}</td>
                                        <td>{{ $activity->activity_name }}</td>
                                        <td>{{ $activity->activity_type }}</td>
                                        <td>{{ $activity->ip }}</td>
                                        {{--                    <td>{{ $activity->user_agent }}</td>--}}
                                        <td>{{ $activity->platform ?: 'Mobile' }}</td>
                                        <td>{{ $activity->channel }}</td>
                                        <td>{{ $activity->channel_uri ?: 'undefined' }}</td>
                                        {{--                    <td>{{ $activity->browser.'-'.$activity->browser_version }}</td>--}}
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                            <tfoot></tfoot>
                        </table>
                    </div>

                </div>
            </div>
            <!--end page-content-wrapper-->
@section('scripts')

@endsection
@include('system.pages.all_footer')
