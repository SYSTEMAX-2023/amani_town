@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Profiles</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page"> Customer Profile </li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="history.back()"><i class="bx bx-arrow-back me-2"></i>Back</button>
{{--                        <button type="button" class="btn btn-primary bg-split-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span></button>--}}
{{--                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-left">	<a class="dropdown-item" href="javascript:;">Action</a>--}}
{{--                            <a class="dropdown-item" href="javascript:;">Another action</a>--}}
{{--                            <a class="dropdown-item" href="javascript:;">Something else here</a>--}}
{{--                            <div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
            <!--end breadcrumb-->

{{--            <div class="row">--}}
{{--                <div class="col-12">--}}
{{--                    <div class="card">--}}
{{--                        <div class="card-body">--}}

{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="card">--}}
{{--                <div class="card-body filtered_content">--}}

{{--                </div>--}}
{{--            </div>--}}

            <div class="user-profile-page">
                <div class="card radius-15">
                    <div class="card-body">
                        <div class="row border border-1 shadow-sm radius-15 p-2 mb-2">
                            <div class="col-12 col-lg-7 border-right mb-2">
                                <div class="d-md-flex align-items-center">
                                    <div class="mb-md-0 mb-3">
                                        <img src="{{ asset('assets2/images/icons/user.png') }}" class="rounded-circle shadow-sm" width="130" height="130" alt="" />
                                    </div>
                                    <div class="ms-md-4 flex-grow-1">
                                        <div class="d-flex align-items-center mb-1">
                                            <h4 class="mb-0 text-uppercase">{{ $customer->fname.' '.$customer->lname }} - Profile</h4>
{{--                                            <p class="mb-0 ms-auto">$44/hr</p>--}}
                                        </div>
                                        <p class="mb-0 text-muted"><i class="bx bx-envelope"></i> Email : {{ $customer->email }}</p>
                                        <p class="mb-0 text-muted"><i class="bx bx-phone-call"></i> Phone : {{ $customer->phone }}</p>
                                        <p class="text-muted"><i class="bx bx-edit"></i> Registered At : {{ date('d-M-Y', strtotime($customer->created_at)) }}</p>
{{--                                        <p class="text-primary"><i class='bx bx-buildings'></i> Epic Coders</p>--}}
                                        @canPerm('users.delete')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteCustomer({{ $customer->id }})">Delete Customer Account</button>
                                        @endcanPerm
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-5">
                                <table class="table table-sm table-bordered mt-md-0 mt-3">
                                    <tbody>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            @if($customer->status === 'active')
                                                <span class="badge bg-success text-uppercase">{{ $customer->status }}</span>
                                            @endif
                                            @if($customer->status === 'suspended')
                                                <span class="badge bg-danger text-uppercase">{{ $customer->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td>{{ ucwords($customer->address) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Ward:</th>
                                        <td>{{ ucwords($customer->ward) }}</td>
                                    </tr>
                                    <tr>
                                        <th>District:</th>
                                        <td>{{ ucwords($customer->district) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Region:</th>
                                        <td>{{ ucwords($customer->region) }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!--end row-->
                        <ul class="nav nav-pills">
                            <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#Bookings"><span class="p-tab-name">Bookings</span><i class='bx bx-buildings font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#Payments"><span class="p-tab-name">Payments</span><i class='bx bx-money font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#Contracts"><span class="p-tab-name">Contracts</span><i class='bx bx-file font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#Edit-Profile"><span class="p-tab-name">Edit Profile</span><i class='bx bx-edit font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#nextOfKins"><span class="p-tab-name">Next of kins</span><i class='bx bx-user font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#documents"><span class="p-tab-name">Documents</span><i class='bx bx-file font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#titleDeedTracking"><span class="p-tab-name">Title Deed Tracking</span><i class='bx bx-file font-24 d-sm-none'></i></a></li>
                            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#Export-Profile"><span class="p-tab-name">Export Profile</span><i class='bx bx-file font-24 d-sm-none'></i></a></li>
                        </ul>
                        <div class="tab-content mt-3">
                            <div class="tab-pane fade show active" id="Bookings">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <div class="card-body">
                                        <div class="alert alert-light border d-flex gap-4">
                                            <div>Bookings : <strong>{{ $customer->booking->count() }}</strong></div>
                                            <div>Pending : <strong>{{ $customer->booking->where('status','pending')->count() }}</strong></div>
                                            <div>Approved : <strong>{{ $customer->booking->where('status','approved')->count() }}</strong></div>
                                            <div>Rejected : <strong>{{ $customer->booking->where('status','rejected')->count() }}</strong></div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="example" class="table table-striped table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Date</th>
                                                    <th>Booking Ref</th>
                                                    <th>Plot Label</th>
                                                    <th>Plot Size (m<sup>2</sup>)</th>
                                                    <th>Price [TZS]</th>
                                                    <th>Booking Status</th>
                                                    <th>Description</th>
                                                    <th>Application Fee</th>
                                                    <th>Payment Schedules</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($customer->booking->count())
                                                    @foreach ($customer->booking as $key => $data)
                                                        @php
                                                            $dueAmount = $data->schedules->sum('amount');
                                                            $paidAmount = $data->schedules->sum('amount_paid');
                                                            $balance = $dueAmount - $paidAmount;
                                                            //$discountedPayable = round($data->discountedPayable(), 2);
                                                            $finalPayable = round($data->finalPayable(), 2);
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ date('M d, Y', strtotime($data->created_at)) }}</td>
                                                            <td>{{ $data->bk_reference }}</td>
                                                            <td>{{ @$data->bookingPlot->plot_code }}</td>
                                                            <td>{{ number_format(@$data->bookingPlot->size_sqm, 2) }}</td>
                                                            <td>{{ number_format((@$data->total_cost), 2) }}</td>
                                                            <td>
                                                                @if($data->status === 'approved')
                                                                    <a href="javascript:;" class="btn btn-sm btn-light-success btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                                @endif
                                                                @if($data->status === 'reserved')
                                                                    <a href="javascript:;" class="btn btn-sm btn-light-primary btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                                @endif
                                                                @if($data->status === 'pending')
                                                                    <a href="javascript:;" class="btn btn-sm btn-light-warning btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                                @endif
                                                                @if($data->status === 'rejected')
                                                                    <a href="javascript:;" class="btn btn-sm btn-light-danger btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                                                @endif
                                                            </td>
                                                            <td>{{ $data->reject_reason ?: 'N/A' }}</td>
                                                            <td>
                                                                @if($data->appFeePayments->count())
                                                                    @foreach($data->appFeePayments as $key => $attachment)
                                                                        <a href="{{ asset('storage/'.$attachment->attachment) }}" class="border border-1 rounded p-1" download>Receipt{{ $key + 1 }}</a><br>
                                                                    @endforeach
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($data->status === 'approved')
                                                                    <a href="javascript:;" class="btn btn-sm btn-light-success radius-30"  data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->id }}">View</a>
                                                                    <a href="{{ route('payment.schedule.download', ['bookingId' => $data->id, 'download' => 'pdf']) }}"
                                                                       class="btn btn-sm btn-primary radius-30">
                                                                        <i class="bx bx-download"></i>
                                                                    </a>
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="dropdown options ms-auto">
                                                                    <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                                                        <a href="javascript:;" class="btn btn-sm"><i class='bx bx-list-check'></i></a>
                                                                    </div>
                                                                    <ul class="dropdown-menu">
                                                                        @if($data->status === 'approved')
                                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> View Schedule</a></li>

                                                                            @canPerm('bookings.update')
                                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#editCostWords" data-bs-id="{{ $data->id }}"><i class="bx bx-edit"> </i> Edit Cost Words</a></li>
                                                                            @endcanPerm
                                                                            @if($finalPayable > 0)
                                                                                @canPerm('payments.receive')
                                                                                <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#receivePayment" data-bs-id="{{ $data->id }}"><i class="bx bx-money"> </i> Receive Payment</a></li>
                                                                                @endcanPerm
                                                                            @endif
                                                                        @endif
                                                                        @if($data->status === 'pending')
                                                                            @canPerm('bookings.approve')
                                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#approveBooking" data-bs-id="{{ $data->id }}"><i class="bx bx-check-circle"> </i> Approve</a></li>
                                                                            @endcanPerm
                                                                            @canPerm('bookings.reject')
                                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#rejectBooking" data-bs-id="{{ $data->id }}"><i class="bx bx-x"> </i> Reject</a></li>
                                                                            @endcanPerm
                                                                        @endif
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Payments">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="card shadow-none border mb-0">
                                            <div class="card-body">
                                                <h6 class="">Payment Stats</h6>
                                            </div>
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <p class="mb-0">Total <strong class="bx-pull-right">{{ $payments->count() ?: 0 }}</strong></p>
                                                </li>
                                                <li class="list-group-item">
                                                    <p class="mb-0">Pending <strong class="bx-pull-right">{{ $payments->where('status','pending')->count() ?: 0 }}</strong></p>
                                                </li>
                                                <li class="list-group-item">
                                                    <p class="mb-0">Approved <strong class="bx-pull-right">{{ $payments->where('status','approved')->count() ?: 0 }}</strong></p>
                                                </li>
                                                <li class="list-group-item">
                                                    <p class="mb-0">Rejected <strong class="bx-pull-right">{{ $payments->where('status','rejected')->count() ?: 0 }}</strong></p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="card shadow-none border mb-0 radius-15">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table id="example3" class="table table-striped table-bordered" style="width:100%">
                                                        <thead>
                                                        <tr>
                                                            <th>SN</th>
                                                            <th>Date</th>
                                                            <th>Payment Ref</th>
                                                            <th>Booking Ref</th>
                                                            <th>Amount</th>
                                                            <th>Plot Label</th>
                                                            <th>Status</th>
                                                            <th>Description</th>
                                                            <th>Receipt</th>
                                                            <th>Allocations</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @if($payments->count())
                                                            @foreach ($payments as $key => $data)
                                                                <tr>
                                                                    <td>{{ $key + 1 }}</td>
                                                                    <td>{{ date('M-d-Y', strtotime($data->created_at)) }}</td>
                                                                    <td>{{ @$data->reference }}</td>
                                                                    <td>{{ @$data->booking->bk_reference }}</td>
                                                                    <td>{{ number_format($data->amount, 2) }}</td>
                                                                    <td>{{ @$data->plot->plot_code }}</td>
                                                                    <td>
                                                                        @if($data->status === 'approved')
                                                                            <span class="badge p-1 bg-success rounded">{{ strtoupper(@$data->status) }}</span>
                                                                        @endif
                                                                        @if($data->status === 'pending')
                                                                            <span class="badge p-1 bg-warning rounded">{{ strtoupper(@$data->status) }}</span>
                                                                        @endif
                                                                        @if($data->status === 'rejected')
                                                                            <span class="badge p-1 bg-danger rounded">{{ strtoupper(@$data->status) }}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $data->description ?: 'N/A' }}</td>
                                                                    <td>
                                                                        @if($data->attachment)
                                                                            <a href="{{ asset('storage/'.$data->attachment) }}" class="border border-1 rounded p-1" download>Receipt</a>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($data->status === 'approved')
                                                                            <a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentAllocations" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> View</a>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown options ms-auto">
                                                                            <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                                                                <a href="javascript:;" class="btn btn-sm"><i class='bx bx-list-check'></i></a>
                                                                            </div>
                                                                            <ul class="dropdown-menu">
                                                                                @if($data->status === 'approved')
                                                                                    <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentAllocations" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> Allocations</a></li>
                                                                                    <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->booking_id }}"><i class="bx bx-show"> </i> Schedules</a></li>
                                                                                @endif
                                                                                @if($data->status === 'pending')
                                                                                    @canPerm('payments.approve')
                                                                                    <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#approvePayment" data-bs-id="{{ $data->id }}"><i class="bx bx-check-circle"> </i> Approve</a></li>
                                                                                    @endcanPerm
                                                                                    @canPerm('payments.reject')
                                                                                    <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#rejectPayment" data-bs-id="{{ $data->id }}"><i class="bx bx-x"> </i> Reject</a></li>
                                                                                    @endcanPerm
                                                                                @endif
                                                                            </ul>
                                                                        </div>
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
                            <div class="tab-pane fade" id="Contracts">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="contracts-table" class="table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Booking Ref</th>
                                                    <th>Plot Label</th>
                                                    <th>Plot Size (m<sup>2</sup>)</th>
                                                    <th>Unsigned Contract</th>
                                                    <th>Signed Contract</th>
                                                    <th>Contract Status</th>
                                                    <th>Description</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($bookings->count())
                                                    @foreach ($bookings as $key => $data)
                                                        @php
                                                            $amountDue = @$data->schedules->sum('amount');
                                                            $amountPaid = @$data->schedules->sum('amount_paid');
                                                            $balance = $amountDue - $amountPaid;
                                                            //$discountedPayable = round($data->discountedPayable(), 2);
                                                            $finalPayable = round($data->finalPayable(), 2);
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $data->bk_reference }}</td>
                                                            <td>{{ @$data->bookingPlot->plot_code }}</td>
                                                            <td>{{ number_format(@$data->bookingPlot->size_sqm) }}</td>
                                                            <td>
                                                                @if($finalPayable <= 0)
                                                                    <a href="{{ route('contract.download', ['id' => $data->id, 'download' => 'pdf']) }}"
                                                                       class="btn btn-sm btn-primary radius-30">
                                                                        <i class="bx bx-download"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if(@$data->bookingContract->signed_attachment)
                                                                    <a href="{{ asset('storage/'.$data->bookingContract->signed_attachment) }}"
                                                                       class="btn btn-sm btn-primary radius-30" download>
                                                                        <i class="bx bx-download"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if(@$data->bookingContract->status && @$data->bookingContract->status === 'approved')
                                                                    <span class="badge p-1 bg-success rounded">{{ strtoupper(@$data->bookingContract->status) }}</span>
                                                                @elseif(@$data->bookingContract->status && @$data->bookingContract->status === 'rejected')
                                                                    <span class="badge p-1 bg-danger rounded">{{ strtoupper(@$data->bookingContract->status) }}</span>
                                                                @elseif(@$data->bookingContract->status && @$data->bookingContract->status === 'pending')
                                                                    <span class="badge p-1 bg-warning rounded">{{ strtoupper(@$data->bookingContract->status) }}</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ @$data->bookingContract->description }}</td>
                                                            <td>
                                                                @if($finalPayable <= 0)
                                                                    @canPerm('contracts.upload')
                                                                    @if(!@$data->bookingContract->status)
                                                                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#uploadSignedContract" data-bs-id="{{ $data->id }}"><i class="bx bx-upload"></i> Upload Signed Contract</a>
                                                                    @endif
                                                                    @if(@$data->bookingContract->status === 'rejected')
                                                                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#uploadSignedContract" data-bs-id="{{ $data->id }}"><i class="bx bx-upload"></i> Re-Upload Signed Contract</a>
                                                                    @endif
                                                                    @endcanPerm
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Edit-Profile">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <form method="post" id="customerInfoForm" enctype="multipart/form-data">
                                        @csrf
                                        <div class="card-body">
                                            <div class="form-body">
                                                <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                                    <input type="hidden" name="user" value="{{ $customer->id }}" readonly>
                                                    <div class="col-md-6">
                                                        <label for="fname" class="form-label">First Name <sup class="text-danger">**</sup></label>
                                                        <input type="text" class="form-control" id="fname" name="fname" value="{{ $customer->fname }}" placeholder="Enter first name" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="lname" class="form-label">Last Name <sup class="text-danger">**</sup></label>
                                                        <input type="text" class="form-control" id="lname" name="lname" value="{{ $customer->lname }}" placeholder="Enter last name" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="user_email" class="form-label">Email <sup class="text-danger">**</sup></label>
                                                        <input type="email" class="form-control" id="user_email" value="{{ $customer->email }}" name="email" placeholder="Enter email" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ $customer->phone }}" placeholder="Enter phone number" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="nin" class="form-label">NIN (NIDA) <sup class="text-danger">**</sup></label>
                                                        <input type="number" class="form-control" id="nin" name="nin" value="{{ $customer->nida_number }}" placeholder="National Identification Number" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="attachment" class="form-label">ID Attachment:</label>
                                                        <input type="file" class="form-control" id="attachment" name="id_attachment" accept=".png, .jpg, .jpeg, .pdf, .svg">
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                                        <input type="text" class="form-control" id="address" name="address" value="{{ $customer->address }}" placeholder="Enter physical address" required>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="region" class="form-label">Region <sup class="text-danger">**</sup></label>
                                                        <input type="text" class="form-control" id="region" name="region" value="{{ $customer->region }}" placeholder="Enter region" required>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="district" class="form-label">District <sup class="text-danger">**</sup></label>
                                                        <input type="text" class="form-control" id="district" name="district" value="{{ $customer->district }}" placeholder="Enter district" required>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="ward" class="form-label">Ward <sup class="text-danger">**</sup></label>
                                                        <input type="text" class="form-control" id="ward" name="ward" value="{{ $customer->ward }}" placeholder="Enter ward" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="row">
                                                @canPerm('users.update')
                                                <button type="submit" class="btn btn-success"><i class="bx bx-save me-2"></i>UPDATE PROFILE </button>
                                                @endcanPerm
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="nextOfKins">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <div class="card-body">
                                        <div class="alert alert-light border d-flex gap-4">
                                            <div>
                                                @canPerm('users.create')
                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#addNokModal" class="btn btn-outline-secondary"><i class="bx bx-plus me-2"></i>Add next of kin </a>
                                                @endcanPerm
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="kins-table" class="table table-striped table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Name</th>
                                                    <th>Address</th>
                                                    <th>Phone</th>
                                                    <th>Relation</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($customer->nextOfKins->count())
                                                    @foreach ($customer->nextOfKins as $key => $data)
                                                        <tr>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ ucwords($data->name) }}</td>
                                                            <td>{{ $data->address }}</td>
                                                            <td>{{ $data->phone }}</td>
                                                            <td>{{ $data->relation }}</td>
                                                            <td class="text-center">
                                                                @canPerm('users.update')
                                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editNokModal{{ $data->id }}" class="btn btn-sm btn-success" title="Edit Customer"> <i class="bx bx-edit"></i></a>
                                                                @endcanPerm
                                                                @canPerm('users.delete')
                                                                <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete Customer" onclick="deleteNextOfKin({{ $data->id }})"> <i class="bx bx-trash"></i></a>
                                                                @endcanPerm
                                                                <div class="modal fade" id="editNokModal{{ $data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog modal-lg">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="exampleModalLabel">Edit next of kin</h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <form id="editNokForm{{ $data->id }}" method="post" enctype="multipart/form-data">
                                                                                @csrf
                                                                                <input type="hidden" name="nok" value="{{ $data->id }}" readonly>
                                                                                <div class="modal-body">
                                                                                    <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                                                                        <div class="col-md-6">
                                                                                            <label for="nok_name" class="form-label text-start">Full Name <sup class="text-danger">**</sup></label>
                                                                                            <input type="text" class="form-control" id="nok_name" name="nok_name" value="{{ $data->name }}" placeholder="Next of kin name" required>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <label for="nok_relation" class="form-label">Relation <sup class="text-danger">**</sup></label>
                                                                                            <select class="form-control" id="nok_relation" name="nok_relation" required>
                                                                                                <option value="" selected>-- select option --</option>
                                                                                                <option {{ $data->relation === 'Father' ? 'selected':'' }} value="Father">Father</option>
                                                                                                <option {{ $data->relation === 'Mother' ? 'selected':'' }} value="Mother">Mother</option>
                                                                                                <option {{ $data->relation === 'Guardian' ? 'selected':'' }} value="Guardian">Guardian</option>
                                                                                                <option {{ $data->relation === 'Sibling' ? 'selected':'' }} value="Sibling">Sibling</option>
                                                                                                <option {{ $data->relation === 'Relative' ? 'selected':'' }} value="Relative">Relative</option>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <label for="nok_email" class="form-label">Email</label>
                                                                                            <input type="email" class="form-control" id="nok_email" name="nok_email" value="{{ $data->email }}" placeholder="Next of kin email">
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <label for="nok_phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                                                                            <input type="tel" class="form-control" id="nok_phone" name="nok_phone" value="{{ $data->phone }}" placeholder="Next of kin phone" required>
                                                                                        </div>
                                                                                        <div class="col-md-12 mb-2">
                                                                                            <label for="nok_address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                                                                            <input type="text" class="form-control" id="nok_address" name="nok_address"  value="{{ $data->address }}" placeholder="Next of kin address" required>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                                        Close
                                                                                    </button>
                                                                                    <button type="submit " class="btn btn-primary">Submit</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="documents">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <div class="card-body">
                                        <div class="alert alert-light border d-flex gap-4">
                                            <div>
                                                <h6>Customer documents</h6>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="attachments-table" class="table table-striped table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Document Type</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($customer->id_attachment)
                                                    <tr>
                                                        <td>1</td>
                                                        <td>ID Attachment</td>
                                                        <td>
                                                            <a href="{{ asset('storage/'.$customer->id_attachment) }}" class="btn btn-sm btn-outline-secondary" title="View" target="_blank"> <i class="bx bx-show me-2"></i>Preview</a>
                                                            <a href="{{ asset('storage/'.$customer->id_attachment) }}" class="btn btn-sm btn-outline-secondary" title="Download" download> <i class="bx bx-download me-2"></i>Download</a>
                                                        </td>
                                                    </tr>
                                                @endif
                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="titleDeedTracking">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <div class="card-body">
                                        <div class="alert alert-light border d-flex gap-4">
                                            <div>
                                                @canPerm('title-deed.update')
                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#deedProgressModal" class="btn btn-outline-secondary"><i class="bx bx-plus me-2"></i>Add progress note </a>
                                                @endcanPerm
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="title-deed-table" class="table table-striped table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>SN</th>
                                                    <th>Date</th>
                                                    <th>Booking Ref</th>
                                                    <th>Progress Note</th>
                                                </tr>
                                                </thead>
                                                <tbody class="title_deed_tracking_filters">

                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Export-Profile">
                                <div class="card shadow-none border mb-0 radius-15">
                                    <div class="card-body">
                                        <div class="alert alert-light border d-flex gap-4">
                                            <div>
                                                <h6>Export {{ ucwords($customer->fname.' '.$customer->lname.'\'s') }} Profile</h6>
                                            </div>
                                            <div>
                                                <a href="{{ route('profile.export',base64_encode($customer->id)) }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-export me-2"></i>Click To Export</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->

                <div class="modal fade" id="editCostWords" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Edit Cost Words </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="editCostWordsForm" method="post">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning submitBtn">
                                        <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="approveBooking" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Approve Booking </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="approveBookingForm" method="post">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning submitBtn">
                                        <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="receivePayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Receive Payment </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="receivePaymentForm" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning submitBtn">
                                        <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="rejectBooking" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Reject Booking</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="rejectBookingForm" method="post">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning editBtn">
                                        <div id="editLoader" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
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

                <div class="modal fade" id="approvePayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Approve Payment</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="approvePaymentForm" method="post">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning submitBtn">
                                        <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="rejectPayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Reject Payment</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="rejectPaymentForm" method="post">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning editBtn">
                                        <div id="editLoader" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="paymentAllocations" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Payment Allocations</h5>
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

                <div class="modal fade" id="uploadSignedContract" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Upload Signed Contract</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="signedContractForm" method="post">
                                @csrf
                                <div class="modal-body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit " class="btn btn-warning submitBtn">
                                        <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                            <span class="visually-hidden">Loading...</span>
                                        </div> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="addNokModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add new next of kin for ({{ ucwords($customer->fname.' '.$customer->lname) }})</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="addNokForm" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                        <input type="hidden" name="user" value="{{ $customer->id }}" readonly>
                                        <div class="col-md-6">
                                            <label for="nok_name" class="form-label">Full Name <sup class="text-danger">**</sup></label>
                                            <input type="text" class="form-control" id="nok_name" name="nok_name" placeholder="Next of kin name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nok_relation" class="form-label">Relation <sup class="text-danger">**</sup></label>
                                            <select class="form-control" id="nok_relation" name="nok_relation" required>
                                                <option value="" selected>-- select option --</option>
                                                <option value="Father">Father</option>
                                                <option value="Mother">Mother</option>
                                                <option value="Guardian">Guardian</option>
                                                <option value="Sibling">Sibling</option>
                                                <option value="Relative">Relative</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nok_email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="nok_email" name="nok_email" placeholder="Next of kin email">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nok_phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                            <input type="tel" class="form-control" id="nok_phone" name="nok_phone" placeholder="Next of kin phone" required>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label for="nok_address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                            <input type="text" class="form-control" id="nok_address" name="nok_address" placeholder="Next of kin address" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Close
                                    </button>
                                    <button type="submit " class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="deedProgressModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add title deed progress note and notify - ({{ ucwords($customer->fname.' '.$customer->lname) }})</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="titleDeedForm" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                        <input type="hidden" name="user" value="{{ $customer->id }}" readonly>
                                        <div class="col-md-12">
                                            <label for="booking" class="form-label">Booking Reference <sup class="text-danger">**</sup></label>
                                            <input type="text" class="form-control" id="booking" name="booking" placeholder="Enter booking reference">
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2 mt-2 rounded shadow-sm border border-1 p-2 bg-light">
                                        <div class="col-md-12">
                                            <label for="progress_note" class="form-label">Progress Note <sup class="text-danger">**</sup></label>
                                            <input type="text" class="form-control" id="progress_note" name="progress_note" placeholder="Enter progress note" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Close
                                    </button>
                                    <button type="submit " class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
@section('scripts')
    <script>
        $('#editCostWords').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/booking/${id}/edit`);
        })
        $('#rejectBooking').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/booking/${id}/load`);
        })
        $('#approveBooking').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/booking/${id}/show-approve-form`);
        })
        $('#receivePayment').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/booking/${id}/receive-payment`);
        })
        $('#paymentSchedules').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/booking/${id}/schedules`);
        })

        $('#rejectBookingForm').submit(function (e) {
            e.preventDefault()
            const form = $(this);
            let formData = form.serialize();
            let modal = $('#rejectBooking')
            //alert(formData); return
            modal.block({ message : loadingUI() })
            $.ajax({
                url : '/booking/reject',
                type : 'POST',
                dataType : 'json',
                data: formData,
                success : function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message)
                        window.location.reload();
                    }
                },
                error: function (hxr) {
                    notifyError(hxr.responseJSON?.message)
                },
                complete:function () {
                    modal.unblock();
                }
            })
        })

        $('#approveBookingForm').submit(function (e) {
            e.preventDefault()
            const form = $(this);
            let formData = form.serialize();
            let modal = $('#approveBooking')
            //alert(formData); return

            modal.block({ message : loadingUI() })
            $.ajax({
                url : '/booking/approve',
                type : 'POST',
                dataType : 'json',
                data: formData,
                success : function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message)
                        window.location.reload();
                    }
                },
                error: function (hxr) {
                    notifyError(hxr.responseJSON?.message)
                },
                complete:function () {
                    modal.unblock();
                }
            })
        })

        $('#receivePaymentForm').submit(function (e) {
            e.preventDefault()
            let formData = new FormData(this);
            let modal = $('#receivePayment')
            //alert(formData); return

            modal.block({ message : loadingUI() })
            $.ajax({
                url : '/booking/receive-payment',
                type : 'POST',
                dataType : 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                processData: false,
                contentType: false,
                data: formData,
                success : function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message)
                        window.location.reload();
                    }
                },
                error: function (hxr) {
                    notifyError(hxr.responseJSON?.message)
                },
                complete:function () {
                    modal.unblock();
                }
            })
        })

        $('#editCostWordsForm').submit(function (e) {
            e.preventDefault()
            const form = $(this);
            let formData = form.serialize();
            let modal = $('#editCostWords')
            //alert(formData); return

            modal.block({ message : loadingUI() })
            $.ajax({
                url : '/booking/cost-words/update',
                type : 'POST',
                dataType : 'json',
                data: formData,
                success : function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message)
                        window.location.reload();
                    }
                },
                error: function (hxr) {
                    notifyError(hxr.responseJSON?.message)
                },
                complete:function () {
                    modal.unblock();
                }
            })
        })

        function approveBooking(id) {
            Swal.fire({
                text: "Are you sure to perform this operation?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, Approve!",
            }).then((result) => {
                if (result.isConfirmed) {

                    $.blockUI({ message: loadingUI() });

                    $.ajax({
                        url: `/booking/${id}/approve`,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json',
                        success:function (response) {
                            if(response.status === 'success'){
                                notifySuccess(response.message)
                                window.location.reload();
                            }
                        },
                        error:function (xhr) {
                            notifyError(xhr.responseJSON?.message)
                        },
                        complete:function () {
                            $.unblockUI();
                        }
                    })
                }
            });
        }
    </script>

    <script>
        $('#rejectPayment').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/payment/${id}/load`);
        })
        $('#approvePayment').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/payment/${id}/show-approve-form`);
        })
        $('#paymentAllocations').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/payment/${id}/allocations`);
        })

        $('#rejectPaymentForm').submit(function (e) {
            e.preventDefault()
            const form = $(this);
            let formData = form.serialize();
            let modal = $('#rejectPayment')
            //alert(formData); return
            modal.block({ message : loadingUI() })
            $.ajax({
                url : '/payment/reject',
                type : 'POST',
                dataType : 'json',
                data: formData,
                success : function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message)
                        window.location.reload();
                    }
                },
                error: function (hxr) {
                    notifyError(hxr.responseJSON?.message)
                },
                complete:function () {
                    modal.unblock();
                }
            })
        })

        $('#approvePaymentForm').submit(function (e) {
            e.preventDefault()
            const form = $(this);
            let formData = form.serialize();
            let modal = $('#approvePayment')
            //alert(formData); return

            modal.block({ message : loadingUI() })
            $.ajax({
                url : '/payment/approve',
                type : 'POST',
                dataType : 'json',
                data: formData,
                success : function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message)
                        window.location.reload();
                    }
                },
                error: function (hxr) {
                    notifyError(hxr.responseJSON?.message)
                },
                complete:function () {
                    modal.unblock();
                }
            })
        })
    </script>
    <script>
        $('#uploadSignedContract').on('show.bs.modal', function (e) {
            let modal = $(this)
            modal.find('.modal-body').html(loadingUI());
            let button = $(e.relatedTarget);
            let id = button.data('bs-id');
            //alert(id); return
            modal.find('.modal-body').load(`/booking/${id}/contract/upload`);
        })

        $('#signedContractForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            $('#uploadSignedContract').block({ message : loadingUI() })
            $.ajax({
                url: '/contract/store',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                processData: false,
                contentType: false,
                data: formData,
                success: function (response) {
                    notifySuccess(response.message)
                    setTimeout(()=>{
                        window.location.reload()
                    }, 1000)
                },
                error: function (xhr) {
                    notifyError(xhr.responseJSON?.message)
                },
                complete: function () {
                    $('#uploadSignedContract').unblock()
                }
            });
        });
    </script>
    <script>
        $('#customerInfoForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let form = $(this);

            form.block({ message: loadingUI() });
            $.ajax({
                url: '/customer/update',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message);
                    }
                },
                error: function (xhr) {
                    notifyError(xhr.responseJSON?.message)
                },
                complete: function(){
                    form.unblock()
                }
            });
        });

        function deleteCustomer(customer) {
            Swal.fire({
                text: "Are you sure to perform this operation?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
            }).then((result) => {
                if (result.isConfirmed) {

                    $.blockUI({ message: loadingUI() });

                    $.ajax({
                        url: `/customer/${customer}/delete`,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json',
                        success:function (response) {
                            if(response.status === 'success'){
                                notifySuccess(response.message);
                                setTimeout(() => { window.location.href = '{{ url('customer_list') }}'; }, 1000);
                            }
                        },
                        error:function (xhr) {
                            notifyError(xhr.responseJSON?.message)
                        },
                        complete:function () {
                            $.unblockUI();
                        }
                    })
                }
            });
        }
    </script>
    <script>
        $('#addNokForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let modal = $('#addNokModal');

            modal.block({ message: loadingUI() });
            $.ajax({
                url: '/next-of-kin/add',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message);
                        setTimeout(() => { window.location.reload() }, 1000)
                    }
                },
                error: function (xhr) {
                    notifyError(xhr.responseJSON?.message)
                },
                complete: function(){
                    modal.unblock()
                }
            });
        });

        $('form[id^="editNokForm"]').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let modal = $('div[id^="editNokModal"]');

            modal.block({ message: loadingUI() });
            $.ajax({
                url: '/next-of-kin/update',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message);
                        setTimeout(() => { window.location.reload() }, 1000)
                    }
                },
                error: function (xhr) {
                    notifyError(xhr.responseJSON?.message)
                },
                complete: function(){
                    modal.unblock()
                }
            });
        });

        function deleteNextOfKin(kin) {
            Swal.fire({
                text: "Are you sure to perform this operation?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
            }).then((result) => {
                if (result.isConfirmed) {

                    $.blockUI({ message: loadingUI() });

                    $.ajax({
                        url: `/next-of-kin/${kin}/delete`,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json',
                        success:function (response) {
                            if(response.status === 'success'){
                                notifySuccess(response.message);
                                setTimeout(() => { window.location.reload(); }, 1000);
                            }
                        },
                        error:function (xhr) {
                            notifyError(xhr.responseJSON?.message)
                        },
                        complete:function () {
                            $.unblockUI();
                        }
                    })
                }
            });
        }
    </script>
    <script>
        $('#titleDeedForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let modal = $('#deedProgressModal');

            modal.block({ message: loadingUI() });
            $.ajax({
                url: '/title-deed-tracking/store',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if(response.status === 'success'){
                        notifySuccess(response.message);
                        modal.modal('hide')
                        loadTitleDeedHistory()
                    }
                },
                error: function (xhr) {
                    notifyError(xhr.responseJSON?.message)
                },
                complete: function(){
                    modal.unblock()
                }
            });
        });

        function loadTitleDeedHistory() {
            let user = '{{ $customer->id }}';
            let deedHistoryFilter = $('.title_deed_tracking_filters');
            deedHistoryFilter.html(loadingUI());
            deedHistoryFilter.load(`/title-deed-tracking/${user}/show`);
        }

        //initial title deed history load
        loadTitleDeedHistory()
    </script>
@endsection
@include('system.pages.all_footer')
