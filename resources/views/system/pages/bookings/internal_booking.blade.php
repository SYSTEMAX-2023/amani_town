@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
        {{--            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">--}}
        {{--                <div class="breadcrumb-title pe-3">Plot Area</div>--}}
        {{--                <div class="ps-3">--}}
        {{--                    <nav aria-label="breadcrumb">--}}
        {{--                        <ol class="breadcrumb mb-0 p-0">--}}
        {{--                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>--}}
        {{--                            </li>--}}
        {{--                            <li class="breadcrumb-item active" aria-current="page"> Area Map </li>--}}
        {{--                        </ol>--}}
        {{--                    </nav>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        <!--end breadcrumb-->

            <form method="post" id="bookingForm" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Payment Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Create Booking <a href="javascript:;" class="btn btn-sm btn-secondary bx-pull-right" onclick="history.back()"><i class="bx bx-arrow-back"></i> BACK</a></h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-2 mb-2 shadow-sm border border-1 rounded p-1 bg-light">
                                    <h6>1. Customer</h6>
                                    <div class="col-md-12 mb-2">
{{--                                        <label for="customer" class="form-label">Select Customer</label>--}}
                                        <select name="customer" class="form-control" id="customer" required>
                                            <option value="">-- Select Customer --</option>
                                            @if($customers->count())
                                                @foreach($customers as $customer)
                                                    <option value="{{ $customer->id }}">{{ $customer->fname.' '.$customer->lname }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mt-3 shadow-sm border border-1 rounded p-1 bg-light">
                                    <input type="hidden" name="plot" value="{{ $plot->id }}">
                                    <h6>2. Application Fee Payment</h6>
                                    <div class="col-md-6 mb-2">
                                        <label for="app_fee_amount" class="form-label">Amount Paid</label>
                                        <input type="number" class="form-control" name="app_fee_amount" id="app_fee_amount" min="{{ $appFee->amount }}" step="0.01" placeholder="Enter amount" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="app_fee_account" class="form-label">Account</label>
                                        <select name="app_fee_account" class="form-control" id="app_fee_account" required>
                                            <option value="">-- Select Account --</option>
                                            @if($accounts->count())
                                                @foreach($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->merchant_name ?: 'GENENTER' }} {{ $account->account_number ? ' ('.$account->account_number.')' : ' (CASH)' }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="app_fee_receipt" class="form-label">Application fee receipt</label>
                                        <input type="file" class="form-control" name="app_fee_receipt" id="app_fee_receipt" accept=".pdf, .png, .jpg, .jpeg" required>
                                    </div>
                                </div>
                                <div class="row g-2 mt-3 shadow-sm border border-1 rounded p-1 bg-light">
                                    <h6>3. Initial Installment Payment</h6>
                                    <div class="col-md-6 mb-2">
                                        <label for="install_amount" class="form-label">Amount Paid</label>
                                        <input type="number" class="form-control" name="install_amount" id="install_amount" min="1000" step="0.01" placeholder="Enter amount" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label for="install_account" class="form-label">Account</label>
                                        <select name="install_account" class="form-control" id="install_account" required>
                                            <option value="">-- Select Account --</option>
                                            @if($accounts->count())
                                                @foreach($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->merchant_name ?: 'GENENTER' }} {{ $account->account_number ? ' ('.$account->account_number.')' : ' (CASH)' }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="install_receipt" class="form-label">Attach receipt</label>
                                        <input type="file" class="form-control" name="install_receipt" id="install_receipt" accept=".pdf, .png, .jpg, .jpeg" required>
                                    </div>
                                </div>
                                <div class="row p-1 border border-1 shadow-sm rounded bg-light g-2 mt-3 mb-3">
                                    <h6>4. Plot cost in words</h6>
                                    <div class="col-md-3">
                                        <label for="bookingCost" class="form-label">Plot Cost</label>
                                        <input type="text" class="form-control" name="total_cost" id="bookingCost" value="{{ number_format(($plot->size_sqm * $priceStructure->sqm_price), 2) }}" readonly>
                                    </div>
                                    <div class="col-md-9">
                                        <label for="costWords" class="form-label">Plot cost in words <code>[Swahili words to be displayed on contract]</code></label>
                                        <input type="text" class="form-control" name="total_cost_words" id="costWords" placeholder="Cost in words" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <!-- Booking Summary -->
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Plot Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="d-flex">
                                        <div>
                                            <h6 class="my-0">Plot Number</h6>
                                        </div>
                                    </div>
                                    <span class="text-end">{{ $plot->plot_code }}</span>
                                </div>
                                <div class="divider"></div>
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="d-flex">
                                        <div>
                                            <h6 class="my-0">Area Size</h6>
                                        </div>
                                    </div>
                                    <span class="text-end">{{ number_format($plot->size_sqm, 2) }} SQM</span>
                                </div>
                                <div class="divider"></div>
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="d-flex">
                                        <div>
                                            <h6 class="my-0">Area Use</h6>
                                        </div>
                                    </div>
                                    <span class="text-end">{{ $plot->land_use }}</span>
                                </div>
                                <div class="divider"></div>

                                <div class="d-flex justify-content-between mb-3">
                                    <div class="d-flex">
                                        <div>
                                            <h6 class="my-0">Price</h6>
                                        </div>
                                    </div>
                                    <span class="text-end">{{ number_format(($plot->size_sqm * $priceStructure->sqm_price), 2) }} TZS</span>
                                </div>
                                <div class="divider"></div>

                                <div class="d-flex justify-content-between mb-3">
                                    <div class="d-flex">
                                        <div>
                                            <h6 class="my-0">Application Fee</h6>
                                            {{--                                    <small class="text-muted">Quantity: 1</small>--}}
                                        </div>
                                    </div>
                                    <span class="text-end">{{ number_format($appFee->amount ?: 0, 2) }} TZS</span>
                                </div>

                                <div class="divider"></div>

                                {{--                                        <div class="d-flex justify-content-between mb-2">--}}
                                {{--                                            <span>Subtotal</span>--}}
                                {{--                                            <span>{{ number_format($applicationFee->application_fee ?: 0, 2) }} {{ $applicationFee->currency ?: 'TZS' }}</span>--}}
                                {{--                                        </div>--}}
                                {{--                                        <div class="d-flex justify-content-between mb-2">--}}
                                {{--                                            <span>Tax</span>--}}
                                {{--                                            <span>0</span>--}}
                                {{--                                        </div>--}}

                                {{--                                        <div class="divider"></div>--}}

                                {{--                                        <div class="d-flex justify-content-between mb-3">--}}
                                {{--                                            <strong>Total</strong>--}}
                                {{--                                            <strong>{{ number_format($applicationFee->application_fee ?: 0, 2) }} {{ $applicationFee->currency ?: 'TZS' }}</strong>--}}
                                {{--                                        </div>--}}

                                <button class="btn btn-primary btn-lg w-100 text-uppercase" type="submit">Submit Booking</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <!--end page-content-wrapper-->
        </div>
        <script>
            $('#bookingForm').submit(function (e) {
                e.preventDefault();
                let formData = new FormData(this);
                let plotArea = '{{ $plot->area_id }}';
                $.blockUI({ message : loadingUI() })
                $.ajax({
                    url : '/booking/internal/store',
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
                            setTimeout(function () {
                                window.location.href = `/area/${plotArea}/map`;
                            }, 2000)
                        }
                    },
                    error: function (hxr) {
                        notifyError(hxr.responseJSON?.message)
                    },
                    complete:function () {
                        $.unblockUI();
                    }
                })
            })
        </script>
@include('system.pages.all_footer')

