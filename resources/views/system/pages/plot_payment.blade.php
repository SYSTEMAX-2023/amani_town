@include('system.pages.staff_header')

<div class="page-wrapper">
<!--page-content-wrapper-->
<div class="page-content-wrapper"> 
<div class="page-content">
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Plots</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-coin"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page"> Pending Plot Payment</li>
</ol>
</nav>
</div>
<div class="ms-auto">

</div>
</div>
<!--end breadcrumb-->
<div class="row">
<div class="col-xl-12 mx-auto">
<hr>
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
    <!--<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal" style="float:right">+ Add Category</button>-->

    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">New Category </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addCategoryForm">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Category Name:</label>
                    <input type="text" name="name" class="form-control" id="categoryName" required>

                    </div>
                   
                    </div> 

                    <br>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit " class="btn btn-primary">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>

<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-coin me-1 font-22 text-primary"></i>
</div>
<h5 class="mb-0 text-primary"> Pending Plot Payments</h5>
</div>

<hr>


<div class="table-responsive">
    <table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
            <th width="8%">S/n</th>
                <th width="30%">Plot Name </th>
                <th width="10%">Price</th>
                <th width="15%">Customer Name</th>
                <th width="10%">Paid Amount</th>
                <th width="10%">Attachment</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($paymentList as $index => $data)
              <?php $total = 0;  foreach($payment as $paymentData){if($paymentData->booking_id == @$data->booking_id){ $total = @$paymentData->payment_amount; }}  ?>

            <tr>
                <td>{{ @$index+1 }}</td>
                <td> 
                <img src="{{ '/public'.Storage::url(@$data->plot_image) }}" width="35" alt="">
                     {{ @$data->plot_label }}</td>
                <td>{{ number_format(@$data->selling_price,2) }}</td>
                <td>{{ @$data->fullname }}</td>
                <td>{{ number_format(@$data->payment_amount,2) }}</td>
                <td> <a href="{{ asset('public/storage/' . @$data->attachment) }}" download   class="btn btn-sm btn-light-primary btn-block "><i class="bx bx-show"></i> Preview</a></td>
                <td>{{ date('d-M-Y',strtotime(@$data->created_at)) }}</td>
                <td>
                    @if ($data->payment_status == 'pending')
                    <a href="javascript:;" class="btn btn-sm btn-light-warning btn-block radius-30">pending</a>
                    @endif
                    @if ($data->payment_status == 'approved')
                    <a href="javascript:;" class="btn btn-sm btn-light-success btn-block radius-30">approved</a>
                    @endif
                     @if ($data->payment_status == 'rejected')
                    <a href="javascript:;" class="btn btn-sm btn-light-danger btn-block radius-30">rejected</a>
                    @endif

                </td>
                <td> 
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#approveModal{{ @$data->payment_id }}"  class="btn btn-sm btn-light-success btn-block "> <i class="bx bx-check"></i> Approve</a>
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#rejectModal{{ @$data->payment_id }}"  class="btn btn-sm btn-light-danger btn-block "><i class="bx bx-x"></i> Reject</a>

                <div class="modal fade" id="approveModal{{ @$data->payment_id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Approve Payment </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="approveForm{{ $data->payment_id }}">
                        @csrf

                        <div class="modal-body">
                            <div class="row g-3">

                            <div class="col-md-12">
                            <label for="inputFirstName" class="form-label">You are about to APPROVE this payment</label><br>
                            <input type="checkbox" required> Confirm to continue.. 
                           <input type="hidden" name="id" class="form-control" id="categoryName" value="{{ @$data->payment_id }}">
                            <input type="hidden" name="paid" class="form-control" id="paid" value="{{ @$data->payment_amount }}">
                             <input type="hidden" name="pending" class="form-control" id="pending" value="{{ ($data->selling_price - $total) }}">
                             <input type="hidden" name="booking_id" class="form-control" id="booking_id" value="{{ $data->booking_id}}">

                            </div>
                            </div>
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit " class="btn btn-success"><div id="loader2{{ $data->payment_id }}" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                        <span class="visually-hidden">Loading...</span>
                    </div>      
                    Approve</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="rejectModal{{ @$data->payment_id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Reject Payment </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                       <form id="rejectForm{{ $data->payment_id }}">
                        @csrf

                        <div class="modal-body">
                            <div class="row g-3">

                            <div class="col-md-12">
                            <label for="inputFirstName" class="form-label">You are about to REJECT this payment</label><br>
                            <input type="checkbox" required> Confirm to continue.. 
                             <input type="hidden" name="id" class="form-control" id="categoryName" value="{{ @$data->payment_id }}">
                              <input type="hidden" name="paid" class="form-control" id="paid" value="{{ @$data->payment_amount }}">
                             <input type="hidden" name="pending" class="form-control" id="pending" value="{{ ($data->selling_price - $total) }}">
                            </div>
                            </div>
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit " class="btn btn-danger"><div id="loader3{{ $data->payment_id }}" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                        <span class="visually-hidden">Loading...</span>
                    </div>    Reject</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

</td>
            </tr>

            @endforeach
        </tbody>
        <tfoot>
            <!-- <tr>
                <th>S/n</th>
                <th>Category Name </th>
                <th>Status</th>
                <th>Action</th>
            </tr> -->
        </tfoot>
    </table>
    </div>

</div>
</div>

</div>
</div>
<!--end page-content-wrapper-->
</div>

<script>
$(document).ready(function () {
    // Handle Delete Category
    $('form[id^="approveForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();
        let paid = form.find('input[name="paid"]').val();
        let pending = form.find('input[name="pending"]').val();
        let booking_id = form.find('input[name="booking_id"]').val();
        let loader = $('#loader2' + id);  
        loader.css('visibility', 'visible');

        $.ajax({
            url: 'approve_payment',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                paid: paid,
                pending: pending,
                booking_id: booking_id,
            },
            success: function (response) {
                loader.css('visibility', 'hidden');
                Lobibox.notify('success', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-check-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: 'Operation Successfully!'
                });
                location.reload();
            },
            error: function (xhr) {
                Lobibox.notify('error', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-x-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: 'Sorry Operation Failed!'
                });
                console.log(xhr.responseJSON.message);
            }
        });
    });
});

$(document).ready(function () {
    // Handle Delete Category
    $('form[id^="rejectForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();
        let paid = form.find('input[name="paid"]').val();
        let pending = form.find('input[name="pending"]').val();
        let loader = $('#loader3' + id);  
        loader.css('visibility', 'visible');

        $.ajax({
            url: 'reject_payment',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                paid: paid,
                pending: pending,
            },
            success: function (response) {
                loader.css('visibility', 'hidden');
                Lobibox.notify('success', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-check-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: 'Operation Successfully!'
                });
                location.reload();
            },
            error: function (xhr) {
                Lobibox.notify('error', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-x-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: 'Sorry Operation Failed!'
                });
                console.log(xhr.responseJSON.message);
            }
        });
    });
});


</script> 

		@include('system.pages.all_footer')
