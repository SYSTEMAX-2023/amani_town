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
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> Application Fee Report </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form class="filter_form" method="post">
                                @csrf
                                <div class="row g-2 date_filter_inputs">
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">Area</span>
                                            <select name="plot_area" class="form-select" id="plot_area">
                                                <option value="">All Areas</option>
                                                @if($areas->count())
                                                    @foreach($areas as $area)
                                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">Customer</span>
                                            <select name="user_id" class="form-select" id="user_id">
                                                <option value="">All Customers</option>
                                                @if($customers->count())
                                                    @foreach($customers as $customer)
                                                        <option value="{{ $customer->id }}">{{ $customer->fname.' '.$customer->lname }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">Account</span>
                                            <select name="pay_account" class="form-select" id="pay_account">
                                                <option value="">All Accounts</option>
                                                @if($accounts->count())
                                                    @foreach($accounts as $account)
                                                        <option value="{{ $account->id }}">{{ strtoupper($account->merchant_name) ?: 'GENENTER' }} {{ $account->account_number ? ' ('.$account->account_number.')': '(CASH)' }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">From</span>
                                            <input type="date" name="start_date" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control start_date_filter" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">To</span>
                                            <input type="date" name="end_date" value="{{ now()->endOfMonth()->format('Y-m-d') }}" class="form-control end_date_filter" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-sm border border-1"><i class="bx bx-search"></i> </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body filtered_content">

                </div>
            </div>
            <!--end page-content-wrapper-->

            @section('scripts')
                <script>
                    $('.filter_form').submit(function (e) {
                        e.preventDefault()
                        // const form = $(this);
                        // let formData = form.serialize();
                        let resultContent = $('.filtered_content')
                        //alert(formData); return
                        resultContent.html(refreshingDashboard());
                        fetch('/reports/application-fee', {
                            method: 'POST',
                            body: $('.filter_form').serialize(),
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                            .then(response => response.text())
                            .then(data => {
                                resultContent.html(data);
                            })
                            .catch(error => {
                                console.error('Error loading content:', error);
                                resultContent.html('<p class="text-danger fw-semibold">Error loading content.</p>');
                            });
                    })

                    function initializeReport() {
                        let resultContent = $('.filtered_content')
                        //alert(formData); return
                        resultContent.html(refreshingDashboard());
                        fetch('/reports/all-time-applications', {
                            method: 'POST',
                            body: $('.filter_form').serialize(),
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                            .then(response => response.text())
                            .then(data => {
                                resultContent.html(data);
                            })
                            .catch(error => {
                                console.error('Error loading content:', error);
                                resultContent.html('<p class="text-danger fw-semibold">Error loading content.</p>');
                            });
                    }

                    initializeReport()
                </script>
@endsection
@include('system.pages.all_footer')
