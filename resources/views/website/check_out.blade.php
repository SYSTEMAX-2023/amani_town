@include('website.header')

<!--===== HERO AREA STARTS =======-->
<div class="hero-inner-section-area-sidebar">
    <img src="{{ asset('assets/img/all-images/hero/hero-img1.png') }}" alt="genenter" class="hero-img1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="hero-header-area text-center">
                    <a href="{{ route('home') }}">Home <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
                        </svg> Plot <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
                        </svg> Check Out</a>
                    <!-- <div class="space24"></div> -->
                    <!-- <h1>Apartment Complex</h1> -->
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== HERO AREA ENDS =======-->

<!--===== PROPERTIES AREA STARTS =======-->

<!--===== END PROPERTIES AREA =======-->

<div class="container mt-5 mb-5">
    @if($plot->status === 'available')
    <form method="post" id="checkOutForm">
        <div class="row">
            <div class="col-lg-8">
                <!-- Payment Information -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <small class="mb-2">In order to hold this plot [{{ @$plot->plot_code }}], you are supposed to pay an application fee [<b>{{ number_format($applicationFee->amount ?: 0, 2) }} TZS</b>] in one of these accounts</small>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Merchant/Bank Name</th>
                                        <th>Account Name</th>
                                        <th>Account Number</th>
{{--                                        <th>Swift Code</th>--}}
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @if($accounts->count())
                                            @foreach($accounts as $key => $account)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $account->merchant_name }}</td>
                                                <td>{{ $account->account_name }}</td>
                                                <td>{{ $account->account_number }}</td>
{{--                                                <td>{{ $account->swift_code }}</td>--}}
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="row shadow-sm border border-1 rounded p-2 bg-light">
                            <input type="hidden" name="plot" value="{{ $plot->id }}">
                            <div class="col-md-12 mb-3">
                                <label for="payment_receipt" class="form-label">Attach payment receipt <small>(for application fee of <b>{{ number_format($applicationFee->amount ?: 0, 2) }} TZS</b>)</small></label>
                                <input type="file" class="form-control" name="payment_receipt" id="payment_receipt" accept=".pdf, .png, .jpg, .jpeg" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Application Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="d-flex">
                                <div>
                                    <h6 class="my-0">Application Fee</h6>
{{--                                    <small class="text-muted">Quantity: 1</small>--}}
                                </div>
                            </div>
                            <span class="text-end">{{ number_format($applicationFee->amount ?: 0, 2) }} {{ $applicationFee->currency ?: 'TZS' }}</span>
                        </div>

                        <div class="divider"></div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>{{ number_format($applicationFee->amount ?: 0, 2) }} {{ $applicationFee->currency ?: 'TZS' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax</span>
                            <span>0</span>
                        </div>

                        <div class="divider"></div>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong>{{ number_format($applicationFee->amount ?: 0, 2) }} {{ $applicationFee->currency ?: 'TZS' }}</strong>
                        </div>
                        <div class="form-check mt-5 mb-3">
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" required>
                            <label class="form-check-label" for="flexCheckDefault">
                                <small class="text-muted">
                                    By completing your booking you agree to our
                                    <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#termPreviewModal" data-bs-id="{{$terms->id}}" class="text-decoration-none">Terms of Service</a>
                                </small>
                            </label>
                        </div>

                        <button class="btn btn-primary btn-lg w-100 text-uppercase" type="submit">Submit Booking</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @else
        <div class="card">
            <div class="card-body">
                <div class="row mb-3 g-2 p-2 rounded shadow-sm">
                    <div class="col-md-12"><h5 class="text-danger text-uppercase">The selected plot ({{ $plot->plot_code }}) is no longer available</h5></div>
                </div>
                <div class="row mb-3 g-2 p-2 rounded">
                    <div class="col-md-3"><a href="{{ route('plots') }}" class="btn btn-outline-success">BOOK ANOTHER PLOT</a></div>
                    <div class="col-md-3"><a href="{{ route('user_dashboard') }}" class="btn btn-outline-success">GO TO DASHBOARD</a></div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="modal fade" id="termPreviewModal" tabindex="-1" aria-hidden="true" style="z-index: 9999">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:1100px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termPreviewModalLabel">Preview <label id="previewLabel"></label></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="termPreviewModalBody" style="min-height:70vh">
                <div class="text-center py-6">Loading preview…</div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#checkOutForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.blockUI({ message : loadingUI() })
            $.ajax({
                url: '/booking/store',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                processData: false,
                contentType: false,
                data: formData,
                success: function (response) {
                    let next = response.next;
                    notifySuccess(response.message)
                    setTimeout(()=>{
                        window.location.href = next
                    }, 1000)
                },
                error: function (xhr) {
                    notifyError(xhr.responseJSON?.message)
                },
                complete: function () {
                    $.unblockUI()
                }
            });
        });
    });

</script>

<!--===== PROPERTIES AREA ENDS =======-->

@include('website.footer')
