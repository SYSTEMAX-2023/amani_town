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
<li class="breadcrumb-item active" aria-current="page"> Visit Bookings </li>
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
<h5 class="mb-0 text-primary">Visit Bookings </h5>
</div>

<hr>


<div class="table-responsive">
    <table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th width="8%">S/n</th>
                <th width="30%">Plot Name </th>
                 <th width="30%">Size (Length x Width)</th>
                <th width="10%">Price</th>
                <th width="10%">Visit Date</th>
                <th width="15%">Customer Name</th>
                <th width="10%">Phone</th>
                <th width="10%">Email</th>
                <!--<th>Status</th>-->
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($booking as $index => $data)

            <tr>
                <td>{{ @$index+1 }}</td>
                <td>
                     <img src="{{ '/public'.Storage::url(@$data->plot_image) }}" width="35" alt="">
                    {{ @$data->plot_label }} </td>
                <td>{{ (@$data->size) }} sqm ( {{ @$data->length }}m X {{ @$data->width }}m )</td>
                <td>Tsh {{ number_format(@$data->price) }}</td>
                <td>{{ date('d-M-Y',strtotime(@$data->visit_date)) }}</td>
                <td>{{ @$data->fullname }}</td>
                <td>{{ @$data->phone }}</td>
                <td>{{ @$data->email }}</td>
                <!--<td></td>-->
                <td> 
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#viewCategoryModal{{ @$data->booking_id }}"  class="btn btn-sm btn-light-primary btn-block "> <i class="bx bx-show"></i> Preview</a>
              
                <div class="modal fade" id="viewCategoryModal{{ @$data->booking_id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Manage Booking  </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="manageBookingForm{{ $data->booking_id }}">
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
                              <div class="col-md-8">
                            <label for="inputFirstName" class="form-label">Customer Name:</label>
                            <input type="text" name="customer_name" class="form-control" id="categoryName" value="{{ @$data->fullname }}">
                            </div>
                            <div class="col-md-4">
                            <label for="inputFirstName" class="form-label">Phone:</label>
                            <input type="text" name="phone" class="form-control" id="categoryName" value="{{ @$data->phone }}">
                            </div>
                             <div class="col-md-12">
                            <label for="inputFirstName" class="form-label">Customer Message:</label>
                            <textarea class="form-control" name="message">{{ @$data->message }}</textarea>
                            </div>
                            <div class="col-md-3">
                            <label for="inputFirstName" class="form-label"> Action:</label>
                            <select class="form-select" name="status" id="status{{ @$data->booking_id }}" required onchange="getStatus({{ $data->booking_id }})">
                                <option value="">Select ...</option>
                                <option value="approved">Sell Plot</option>
                                <option value="cancelled">Dont Sell</option>
                            </select>                            
                           </div>
                           <div class="col-md-9" id="reasonCol{{ @$data->booking_id }}" style="display:none">
                            <label for="inputFirstName" class="form-label">Rejection Reason:</label>
                            <input type="text" name="reason" class="form-control" id="reason{{ @$data->booking_id }}" value="">
                            </div>
                           <div class="col-md-3" id="priceCol{{ @$data->booking_id }}" style="display:none">
                            <label for="inputFirstName" class="form-label">Selling Price:</label>
                            <input type="number" name="selling_price" class="form-control" min="0" max="{{ @$data->price }}" id="price{{ @$data->booking_id }}" value="">
                            </div>
                            <div class="col-md-3" id="installmentCol{{ @$data->booking_id }}"  style="display:none">
                            <label for="inputFirstName" class="form-label">Payment Installments:</label>
                            <input type="number" name="installment" class="form-control" min="0" max="12" id="installment{{ @$data->booking_id }}" value="">
                            </div>
                            <div class="col-md-3" id="dueDateCol{{ @$data->booking_id }}" style="display:none">
                            <label for="inputFirstName" class="form-label">Due Date:</label>
                            <input type="date" name="duedata" class="form-control" min="{{ date('Y-m-d')}}" id="dueDate{{ @$data->booking_id }}" value="">
                            </div>
                          
                           <input type="hidden" name="id" class="form-control" id="categoryName" value="{{ @$data->booking_id }}">
                           <input type="hidden" name="customer_email" class="form-control" id="categoryName" value="{{ @$data->email }}">

                            
                        
                            </div> 

                            <br>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit " class="btn btn-warning">
                                  <div id="loader{{ @$data->booking_id }}" class=" spinner-border spinner-border-sm" role="status" style="visibility:hidden"> <span class="visually-hidden">Loading...</span>
                        </div>   Submit</button>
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
    function getStatus(id) {
        // Get the selected status for this specific row
        var status = document.getElementById('status' + id).value; 

        // Get elements for this row
        var reasonCol = document.getElementById('reasonCol' + id);
        var priceCol = document.getElementById('priceCol' + id);
        var installmentCol = document.getElementById('installmentCol' + id);
        var dueDateCol = document.getElementById('dueDateCol' + id);

        // Get the input fields
        var reasonInput = document.getElementById('reason' + id);
        var priceInput = document.getElementById('price' + id);
        var installmentInput = document.getElementById('installment' + id);
        var dueDateInput = document.getElementById('dueDate' + id);

        // Reset all fields to hidden and not required
        reasonCol.style.display = 'none';
        priceCol.style.display = 'none';
        installmentCol.style.display = 'none';
        dueDateCol.style.display = 'none';

        reasonInput.removeAttribute('required');
        priceInput.removeAttribute('required');
        installmentInput.removeAttribute('required');
        dueDateInput.removeAttribute('required');

        // Show fields based on the selected status for the current row
        if (status === 'cancelled') {
            reasonCol.style.display = 'table-cell';  // Show rejection reason
            reasonInput.setAttribute('required', true);  // Make rejection reason required
        } else if (status === 'approved') {
            priceCol.style.display = 'table-cell';  // Show price field
            installmentCol.style.display = 'table-cell';  // Show installment field
            dueDateCol.style.display = 'table-cell';  // Show due date field

            priceInput.setAttribute('required', true);  // Make price required
            installmentInput.setAttribute('required', true);  // Make installment required
            dueDateInput.setAttribute('required', true);  // Make due date required
        }
    }
</script>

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
    $('form[id^="manageBookingForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();
        let reason = form.find('input[name="reason"]').val();
        let selling_price = form.find('input[name="selling_price"]').val();
        let installment = form.find('input[name="installment"]').val();
        let duedata = form.find('input[name="duedata"]').val();
        let status = form.find('select[name="status"]').val();
        let customer_email = form.find('input[name="customer_email"]').val();
        
         let loader = $('#loader' + id);  
        loader.css('visibility', 'visible');

        $.ajax({
            url: 'manage_booking', // 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                reason: reason,
                selling_price: selling_price,
                installment: installment,
                duedata: duedata,
                status: status,
                customer_email: customer_email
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
