@include('system.pages.staff_header')

<div class="page-wrapper">
<!--page-content-wrapper-->
<div class="page-content-wrapper">
<div class="page-content">
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Plots </div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">New Plot</li>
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
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#uploadModal"   style="float:right">+ Upload Plots</button>
  <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog  modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Upload Plots </h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form id="uploadPlotForm" enctype="multipart/form-data">
			@csrf

			<div class="modal-body">
				<div class="row g-3">

				<div class="col-md-12">
				<label for="inputFirstName" class="form-label">Excel File</label>
				<input type="file" class="form-control" name="file" id="file"  accept=".xls , .xlsx"  required><br><br>
				</div>
				
			
				</div> 
			<a href="{{ route('download_excel_format') }}"	><button type="button" class="btn btn-info">Download Excel Format </button></a>


				<br>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				<button type="submit " class="btn btn-warning"><div id="loader5" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                    <span class="visually-hidden">Loading...</span>
                </div> Submit</button>
			</div>
			</form>
		</div>
	</div>
</div>


<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-buildings me-1 font-22 text-primary"></i>
</div>
<h5 class="mb-0 text-primary">Plot Details</h5>
</div>
<hr>
<form  class="row g-3" id="addAreaForm"  enctype="multipart/form-data">
@csrf
<div class="col-md-6">
<label for="inputFirstName" class="form-label">Plot Id </label>
<input type="text" class="form-control" name="plot_id" id="plot_id"   required>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Plot Label</label>
<input type="text" class="form-control" name="plot_label" id="plot_label" required>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Plot Size in sqm</label>
<input type="text" class="form-control" name="size" id="size"  required>
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Length in meters</label>
<input type="text" class="form-control" name="length" id="length"  >
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Width in meters</label>
<input type="text" class="form-control" name="width"  id="width" >
</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label">Plot Price in TZS</label>
<input type="number" min="0" class="form-control" name="price"  id="price" required>
</div>
<div class="col-md-6">
<label for="inputEmail" class="form-label">Plot Area</label>
<select class="form-select" name="plot_area"  id="plot_area" required>
	<option value="">Select..</option>
	@foreach ($area as $index => $areas) 
	<option value="{{ @$areas->id}}">{{ @$areas->name}}</option>
	@endforeach
</select>
</div>
<div class="col-md-6">
<label for="inputEmail" class="form-label">Plot Category</label>
<select class="form-select" name="plot_category"  id="plot_category"  required>
	<option value="">Select..</option>
	@foreach ($category as $index => $categories) 
	<option value="{{ @$categories->id}}">{{ @$categories->name}}</option>
	@endforeach
</select>
</div>

<div class="col-md-6">
<label for="inputPassword" class="form-label">Plot Image</label>
<input type="file" class="form-control" id="image" name="image" accept="image/*">
</div>

<div class="col-md-6">
<label for="inputPassword" class="form-label">Plot Document</label>
<input type="file" class="form-control" id="document" name="document" accept=".pdf , .docs ,  .doc">
</div>

<div class="col-12">
<div class="form-check">
<input class="form-check-input" type="checkbox" id="gridCheck">
<label class="form-check-label" for="gridCheck">Check me out</label>
</div>
</div>
<div class="col-12">
<button type="submit" class="btn btn-primary px-5"><div id="loader" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                <span class="visually-hidden">Loading...</span>
            </div>   Submit</button>
</div>
</form>
</div>
</div>

</div>
</div>
<!--end page-content-wrapper-->
</div>

<script>
	$(document).ready(function () {
    $('#addAreaForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);
         $('#loader').css('visibility', 'visible');
         $('button[type="submit"]').attr('disabled', true);
         
         

        $.ajax({
            url: 'create_plot',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                 $('#loader').css('visibility', 'hidden');
                 $('button[type="submit"]').attr('disabled', false);
                $('#addAreaModal').modal('hide');
                $('#addAreaForm')[0].reset();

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
                    msg: xhr.responseJSON?.message || 'An error occurred.'
                });
                console.log(xhr.responseText);
            }
        });
    });
});

	$(document).ready(function () {
    $('#uploadPlotForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);
         $('#loader5').css('visibility', 'visible');
         $('button[type="submit"]').attr('disabled', true);
         
         

        $.ajax({
            url: 'upload_plot',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                 $('#loader5').css('visibility', 'hidden');
                 $('button[type="submit"]').attr('disabled', false);
                $('#uploadPlotForm').modal('hide');
                $('#uploadPlotForm')[0].reset();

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
                $('#loader5').css('visibility', 'hidden');
                $('button[type="submit"]').attr('disabled', false);
            
                let msg = 'An error occurred.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                } else if(xhr.responseText) {
                    msg = xhr.responseText;
                }
            
                Lobibox.notify('error', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-x-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: msg
                });
                console.error('Upload error:', xhr);
            }

            // error: function (xhr) {
            //     Lobibox.notify('error', {
            //         pauseDelayOnHover: true,
            //         size: 'mini',
            //         rounded: true,
            //         icon: 'bx bx-x-circle',
            //         delayIndicator: false,
            //         continueDelayOnInactiveTab: false,
            //         position: 'top right',
            //         msg: xhr.responseJSON?.message || 'An error occurred.'
            //     });
            //     console.log(xhr.responseText);
            // }
        });
    });
});



</script>
		@include('system.pages.all_footer')
