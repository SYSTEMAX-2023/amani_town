@include('system.pages.staff_header')

<div class="page-wrapper">
<!--page-content-wrapper-->
<div class="page-content-wrapper">  
<div class="page-content">
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Bookings</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-coin"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page"> Plot Selling  </li>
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
    <!--<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal" style="float:right">+ Sell Plot</button>-->

    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">New Sale </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addCategoryForm">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Plot Name:</label>
                    <select class="form-select" name="plot" required>
                       <option value="">Select ..</option>
                      @foreach($plots as $data)
                      <option value="{{ $data->id }}">{{ $data->plot_label }}   [ Price: Tsh {{ number_format($data->price,2) }} , Size: {{ $data->size }}sqm  ( length: {{ $data->length }}m x  width: {{ $data->width }}m ) ]</option>
                      @endforeach
                    </select>

                    </div>
                    <div class="col-md-6">                  
                     <button type="button" class="btn-sm btn-warning" style="float:left" data-bs-dismiss="modal" disabled>+ New Customer</button><br><br>
                     <label for="inputFirstName" class="form-label">Customer:</label> 
                     <select class="form-select" name="customer" required>
                       <option value="">Select ..</option>
                      @foreach($customer as $data)
                      <option value="{{ $data->id }}">{{ $data->fname }} {{ $data->lname }}</option>
                      @endforeach
                    </select>
                    </div>
                    <div class="col-md-6" ><br><br>
                    <label for="inputFirstName" class="form-label">Selling Price:</label>
                    <input type="number" name="selling_price" class="form-control" min="0" id="price" value="">
                    </div>
                    <div class="col-md-6" >
                    <label for="inputFirstName" class="form-label">Payment Installments:</label>
                    <input type="number" name="installment" class="form-control" min="0" max="12" id="installment" value="">
                    </div>
                    <div class="col-md-6">
                    <label for="inputFirstName" class="form-label">Due Date:</label>
                    <input type="date" name="duedata" class="form-control" min="{{ date('Y-m-d')}}" id="dueDate" value="">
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
<h5 class="mb-0 text-primary">Plot Selling </h5>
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
                <th width="10%">Phone</th>
                <th width="10%">Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($booking as $index => $data)
            <?php $total = 0;  foreach($payment as $paymentData){if($paymentData->booking_id == @$data->booking_id){ $total = @$paymentData->payment_amount; }}  ?>

            <tr>
                <td>{{ @$index+1 }}</td>
                <td>
                     <img src="{{ '/public'.Storage::url(@$data->plot_image) }}" width="35" alt="">
                    {{ @$data->plot_label }} <?php $booking_id = $data->booking_id; ?></td>
                <td>{{ number_format(@$data->price) }}</td>
                <td>{{ @$data->fullname }}</td>
                <td>{{ @$data->phone }}</td>
                <td>{{ @$data->email }}</td> 
                <td>
                    @if($data->booking_status == 'payment_complete')
                    <a href="javascript:;"  class="btn btn-sm btn-light-success btn-block radius-30"> {{ strtoupper(@$data->booking_status) }}</a>
                    @endif
                    @if($data->booking_status != 'payment_complete')
                    <a href="javascript:;"  class="btn btn-sm btn-light-warning btn-block radius-30"> {{ strtoupper(@$data->booking_status) }}</a>
                    @endif
                <td> 
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#viewCategoryModal{{ @$data->id }}"  class="btn btn-sm btn-light-primary btn-block "> <i class="bx bx-show"></i> Preview</a>
                 @if($data->booking_status == 'payment_complete' || $data->booking_status == 'paid_partial')
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal{{ @$data->id }}"  class="btn btn-sm btn-light-warning btn-block "> <i class="bx bx-show"></i> Payment History</a>
                 @endif
                    <div class="modal fade" id="viewCategoryModal{{ @$data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog  modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Plot Selling  Preview </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editCategoryForm{{ $data->id }}">
                        @csrf

                        <div class="modal-body">
                            <div class="row g-3">

                           <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Plot Name:</label>
                            <input type="text" name="plot_name" class="form-control" id="categoryName" value="{{ @$data->plot_label }}">
                            </div>
                            <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Plot Price:</label>
                            <input type="text" name="price" class="form-control" id="categoryName" value="{{ number_format(@$data->price) }}">
                            </div>
                            <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Plot Size: (Length x Width)</label>
                            <input type="text" name="size" class="form-control" id="categoryName" value="{{ @$data->size }} sqm   ( {{ @$data->length }}m x {{ @$data->width }}m )">
                            </div>
                              <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Customer Name:</label>
                            <input type="text" name="customer_name" class="form-control" id="categoryName" value="{{ @$data->fullname }}">
                            </div>
                            <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Phone:</label>
                            <input type="text" name="phone" class="form-control" id="categoryName" value="{{ @$data->phone }}">
                            </div>
                            <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Status:</label>
                             @if($data->booking_status == 'payment_complete')
                            <a href="javascript:;"  class="btn btn-sm btn-light-success btn-block radius-30"> {{ strtoupper(@$data->booking_status) }}</a>
                            @endif
                            @if($data->booking_status != 'payment_complete')
                            <a href="javascript:;"  class="btn btn-sm btn-light-warning btn-block radius-30"> {{ strtoupper(@$data->booking_status) }}</a>
                            @endif
                            </div>
                            <!-- <div class="col-md-12">-->
                            <!--<label for="inputFirstName" class="form-label">Customer Message:</label>-->
                            <!--<textarea class="form-control" name="message">{{ @$data->message }}</textarea>-->
                            <!--</div>-->
                           
                           <div class="col-md-9" id="reasonCol{{ @$data->booking_id }}" style="display:none">
                            <label for="inputFirstName" class="form-label">Rejection Reason:</label>
                            <input type="text" name="reason" class="form-control" id="reason{{ @$data->booking_id }}" value="">
                            </div>
                           <div class="col-md-4" id="priceCol{{ @$data->booking_id }}" >
                            <label for="inputFirstName" class="form-label">Selling Price:</label>
                            <input type="text" name="selling_price" class="form-control" min="0" max="{{ @$data->price }}" id="price{{ @$data->booking_id }}" value="{{ number_format($data->selling_price) }}">
                            </div>
                            <div class="col-md-4" id="installmentCol{{ @$data->booking_id }}"  >
                            <label for="inputFirstName" class="form-label">Payment Installments:</label>
                            <input type="number" name="installment" class="form-control" min="0" max="12" id="installment{{ @$data->booking_id }}" value="{{ $data->installment_no }}">
                            </div>
                            <div class="col-md-4" id="dueDateCol{{ @$data->booking_id }}" >
                            <label for="inputFirstName" class="form-label">Due Date:</label>
                            <input type="date" name="duedata" class="form-control" id="dueDate{{ @$data->booking_id }}" value="{{ $data->due_date }}">
                            </div>
                              <div class="col-md-6" id="installmentCol{{ @$data->booking_id }}"  >
                            <label for="inputFirstName" class="form-label">Total Amount Paid :</label>
                            <input type="text" name="installment" class="form-control" min="0" max="12" id="installment{{ @$data->booking_id }}" value="{{ number_format($total) }}">
                            </div>
                            <div class="col-md-6" id="installmentCol{{ @$data->booking_id }}" >
                            <label for="inputFirstName" class="form-label">Total Due Amount :</label>
                            <input type="text" name="installment" class="form-control" min="0" max="12" id="installment{{ @$data->booking_id }}" value="{{ number_format((@$data->selling_price - @$total),2) }}">
                            </div>
                           <input type="hidden" name="id" class="form-control" id="categoryName" value="{{ @$data->booking_id }}">
                           <input type="hidden" name="customer_email" class="form-control" id="categoryName" value="{{ @$data->email }}">

                            
                        
                            </div> 


                            <br>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <!--<button type="submit " class="btn btn-warning">Submit</button>-->
                        </div>
                        </form>
                    </div>
                </div>
            </div>
                     <div class="modal fade" id="paymentHistoryModal{{ @$data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog  modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Payment List </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form id="editCategoryForm{{ $data->id }}">
                                        @csrf
                
                                        <div class="modal-body">
                            
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                        <tr>
                                                        <td ><b>Plot Name: </b> {{ @$data->plot_label }}</td>
                                                        <td ><b>Selling Price: </b> {{ number_format($data->selling_price) }}</td>
                                                       <td ><b>Customer Name: </b> {{ @$data->fullname }}</td>
                                                        
                                                       </tr>
                                                       <tr>
                                                           <td ><b>Plot Price:</b> {{ number_format(@$data->price) }}</td>
                                                           <td ><b>Payment Installments:</b> {{ @$data->installment_no }}</td>
                                                             <td ><b>Phone Number:</b> {{ @$data->phone }}</td>
                                                        
                                
                                                       </tr>
                                                       <tr>
                                                          <td ><b>Plot Size: </b>(Length x Width)   {{ @$data->size }} sqm   ( {{ @$data->length }}m x {{ @$data->width }}m )</td>
                                                        <td ><b>Due Date: </b> {{ $data->due_date }}</td>
                                                          <td ><b>Status: </b>  @if($data->booking_status == 'payment_complete')
                                                            <a href="javascript:;"  class="btn btn-sm btn-light-success btn-block radius-30"> {{ strtoupper(@$data->booking_status) }}</a>
                                                            @endif
                                                            @if($data->booking_status != 'payment_complete')
                                                            <a href="javascript:;"  class="btn btn-sm btn-light-warning btn-block radius-30"> {{ strtoupper(@$data->booking_status) }}</a>
                                                            @endif</td>
                                                       </tr>
                                                       <tr>
                                                         
                                                        <td ><b>Total Amount Paid: </b> {{ number_format($total) }}</td>
                                                        <td ><b>Total Due Amount:</b> {{ number_format((@$data->selling_price - @$total),2) }}</td>
                                                       </tr>
                                                </thead>
                                               
                                                </table>
                                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                        <tr >
                                                        <th >s/N</th>
                                                        <th >Payment Date</th>
                                                        <th >Amount</th>
                                                        <th >Attachment</th>
                                                        <th >Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $n=1;?>
                                                    @foreach ($paymentList as $index => $dataval)
                                                    @if($booking_id == $dataval->booking_id)

                                                    <tr>
                                                        <td>{{ @$n }}</td>
                                                        <td>{{ date('d-M-Y',strtotime(@$dataval->payment_date)) }} </td>
                                                        <td>{{ number_format(@$dataval->payment_amount,2) }}</td>
                                                        <td>
                                                           <a href="{{ asset('public/storage/' . @$dataval->attachment) }}" download   class="btn btn-sm btn-light-primary btn-block "><i class="bx bx-show"></i> Preview</a>
                                                        </td>
                                                        <td>
                                                            @if($dataval->payment_status == 'approved')
                                                            <a href="javascript:;"  class="btn btn-sm btn-light-success btn-block radius-30"> {{ strtoupper(@$dataval->payment_status) }}</a>
                                                            @endif
                                                            @if($dataval->payment_status == 'pending')
                                                            <a href="javascript:;"  class="btn btn-sm btn-light-warning btn-block radius-30"> {{ strtoupper(@$dataval->payment_status) }}</a>
                                                            @endif
                                                            @if($dataval->payment_status == 'rejected')
                                                            <a href="javascript:;"  class="btn btn-sm btn-light-danger btn-block radius-30"> {{ strtoupper(@$dataval->payment_status) }}</a>
                                                            @endif
                                                         </td>
                                                      
                                                    </tr>
                                                    <?php $n++;?>
                                                    @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            </div>
                
                
                                            <br>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <!--<button type="submit " class="btn btn-warning">Submit</button>-->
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
    $('#addCategoryForm').on('submit', function (e) {
        e.preventDefault();

        let categoryName = $('#categoryName').val();

        $.ajax({
            url: '/add_category', 
            type: 'POST',
            data: {
                name: categoryName,
                _token: '{{ csrf_token() }}' // Pass CSRF token
            },
            success: function (response) {
                $('#addCategoryModal').modal('hide');
                $('#addCategoryForm')[0].reset();

                // Optional: Show success message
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
                    msg: xhr.responseJSON.message
                });
                console.log(xhr.responseJSON.message);
            }
        });
    });
});


$(document).ready(function () {
    // Handle Update Category
    $('form[id^="editCategoryForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();
        let name = form.find('input[name="name"]').val();
        let is_selling = form.find('select[name="sell_status"]').val();
        let status = form.find('select[name="status"]').val();

        $.ajax({
            url: '/update_category', // 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                name: name,
                is_selling: is_selling,
                status: status
            },
            success: function (response) {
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
                    msg: xhr.responseJSON.message
                });
                console.log(xhr.responseJSON.message);
            }
        });
    });
});

$(document).ready(function () {
    // Handle Delete Category
    $('form[id^="deleteCategoryForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();

        $.ajax({
            url: '/delete_category',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
            },
            success: function (response) {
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
