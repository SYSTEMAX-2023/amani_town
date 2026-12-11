@include('system.pages.staff_header')

<div class="page-wrapper">
<!--page-content-wrapper-->
<div class="page-content-wrapper"> 
<div class="page-content">
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">News</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page"> Create News</li>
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


<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-buildings me-1 font-22 text-primary"></i>
</div>
<h5 class="mb-0 text-primary">Create News</h5>
</div>

<hr>

<form id="addNewsForm">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Title :</label>
                    <input type="text" name="title"  class="form-control" id="title" required>

                    </div>
                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Description Area :</label>
                    <textarea id="editor" name="editor"></textarea>

                    </div>
                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Featured Image :</label>
                    <input type="file" name="image"  class="form-control" id="image" required>

                    </div>

                    <div class="col-md-3"><br>
                    <button type="submit " class="btn btn-primary" style="width:100%"><div id="loader" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                <span class="visually-hidden">Loading...</span>
            </div>   Submit</button>

                    </div>
                    
                   
                    </div> 

                    <br>
                </div>
                <div class="modkal-footer">
                </div>
                </form>

</div>
</div>

</div>
</div>
<!--end page-content-wrapper-->
</div>
<script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>





<script>

    
$(document).ready(function () {
    $('#addNewsForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);
         $('#loader').css('visibility', 'visible');
         $('button[type="submit"]').attr('disabled', true);

        $.ajax({
            url: 'create_news',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                 $('#loader').css('visibility', 'hidden');
                 $('button[type="submit"]').attr('disabled', false);
                $('#addAreaModal').modal('hide');
                $('#addNewsForm')[0].reset();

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
    // Handle Update Category
    $('form[id^="editAreaForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();
        let address = form.find('input[name="address"]').val();
        let name = form.find('input[name="name"]').val();
        let size = form.find('input[name="size"]').val();
        let longitude = form.find('input[name="longitude"]').val();
        let latitude = form.find('input[name="latitude"]').val();
        let status = form.find('select[name="status"]').val();

        $.ajax({
            url: 'update_area', // 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                name: name,
                address: address,
                size: size,
                longitude: longitude,
                latitude: latitude,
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
            url: 'delete_area',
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
