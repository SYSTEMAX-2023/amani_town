@include('system.header')

<br><br><br><br><br><br>
<div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <div class="card radius-15">
            <div class="card-body">
                <div class="card-title">
                    <h4 class="mb-0">Welcome  {{ @$user->fname }} {{ @$user->lname }}
                        <a href="{{ route('plots') }}" class="btn btn-sm btn-outline-success bx-pull-right text-uppercase">Book Plots</a>
                    </h4>
                </div>
                <hr/>
                <div class="row">
                    <div class="col-3">
                        @php echo userNav('booked') @endphp
                    </div>
                    <div class="col-9">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                 aria-labelledby="v-pills-home-tab">
                                <div class="table-responsive">
                                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Date</th>
                                            <th>Booking Ref</th>
                                            <th>Plot Label</th>
                                            <th>Plot Size (Sq.M)</th>
                                            <th>Price [TZS]</th>
                                            <th>Booking Status</th>
                                            <th>Description</th>
                                            <th>Receipt</th>
                                            <th>Payment Schedules</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if($bookings->count())
                                            @foreach ($bookings as $key => $data)
                                                @php
                                                    $dueAmount = $data->schedules->sum('amount');
                                                    $paidAmount = $data->schedules->sum('amount_paid');
                                                    $balance = $dueAmount - $paidAmount;
                                                @endphp
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ date('F d, Y', strtotime($data->created_at)) }}</td>
                                                    <td>{{ $data->bk_reference }}</td>
                                                    <td>{{ @$data->bookingPlot->plot_code }}</td>
                                                    <td>{{ number_format(@$data->bookingPlot->size_sqm, 2) }}</td>
                                                    <td>{{ number_format($data->total_cost ?? $dueAmount, 2) }}</td>
                                                    <td>
                                                        @if($data->status === 'approved')
                                                            <a href="javascript:;"
                                                               class="btn btn-sm btn-light-success btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                        @endif
                                                        @if($data->status === 'reserved')
                                                            <a href="javascript:;"
                                                               class="btn btn-sm btn-light-primary btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                        @endif
                                                        @if($data->status === 'pending')
                                                            <a href="javascript:;"
                                                               class="btn btn-sm btn-light-warning btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                        @endif
                                                        @if($data->status === 'rejected')
                                                            <a href="javascript:;"
                                                               class="btn btn-sm btn-light-danger btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                        @endif
                                                    </td>
                                                    <td>{{ $data->reject_reason ?: 'N/A' }}</td>
                                                    <td>
                                                        @if($data->appFeePayments->count())
                                                            @foreach($data->appFeePayments as $key => $attachment)
                                                                <a href="{{ asset('storage/'.$attachment->attachment) }}"
                                                                   class="border border-2 rounded p-1"
                                                                   download>Receipt{{ $key + 1 }}</a><br>
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($data->status === 'approved')
                                                            <a href="javascript:;"
                                                               class="btn btn-sm btn-light-success radius-30"
                                                               data-bs-toggle="modal" data-bs-target="#paymentSchedules"
                                                               data-bs-id="{{ $data->id }}">View</a>
                                                            <a href="{{ route('payment.schedule.download', ['bookingId' => $data->id, 'download' => 'pdf']) }}"
                                                               class="btn btn-sm btn-primary radius-30">
                                                                <i class="bx bx-download"></i>
                                                            </a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                        </tbody>
                                        <tfoot>

                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentSchedules" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Payment Schedules</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<br><br><br><br><br><br><br>


@include('website.footer')
<script>
    $('#paymentSchedules').on('show.bs.modal', function (e) {
        let modal = $(this)
        modal.find('.modal-body').html(loadingUI());
        let button = $(e.relatedTarget);
        let id = button.data('bs-id');
        //alert(id); return
        modal.find('.modal-body').load(`/booking/${id}/schedules`);
    })
</script>
