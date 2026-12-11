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
<li class="breadcrumb-item active" aria-current="page"> News List</li>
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
    @canPerm('news.create')
    <a href="{{ route('add_news') }}"><button class="btn btn-success"  style="float:right">+ Add News</button></a>
    @endcanPerm
    <div class="modal fade" id="addAreaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create News </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addAreaForm">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Title :</label>
                    <input type="text" name="name"  class="form-control" id="areaName" required>

                    </div>
                    <div class="col-md-12">
                    <label for="inputFirstName" class="form-label">Description Area :</label>
                    <textarea id="editor" name="content"></textarea>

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
<div><i class="bx bxs-buildings me-1 font-22 text-primary"></i>
</div>
<h5 class="mb-0 text-primary">All News</h5>
</div>

<hr>


<div class="table-responsive">
    <table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th width="8%">S/n</th>
                <th width="35%">News Title </th>
                <th width="">Date</th>
                <th width="12%">Preview News</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($news as $index => $data)

            <tr>
                <td>{{ @$index+1 }}</td>
                <td>{{ @$data->title }} </td>
                <td>{{ date('d-M-Y',strtotime(@$data->created_at)) }}</td>
                <td>  <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#previewModal{{ @$data->id }}"   class="btn btn-sm btn-light-primary btn-block radius-30">Preview</a>
                </td>

                <td>
                    @if ($data->status == 'published')
                    <a href="javascript:;" class="btn btn-sm btn-light-success btn-block radius-30">Published</a>
                    @endif
                    @if ($data->status == 'unpublished')
                    <a href="javascript:;" class="btn btn-sm btn-light-danger btn-block radius-30">Unpublished</a>
                    @endif

                </td>
                <td>
                @canPerm('news.update')
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ @$data->id }}"  class="btn btn-sm btn-light-warning btn-block "> <i class="bx bx-edit"></i> Edit</a>
                @endcanPerm
                @canPerm('news.delete')
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ @$data->id }}"  class="btn btn-sm btn-light-danger btn-block "><i class="bx bx-trash"></i> Delete</a>
                @endcanPerm

                <div class="modal fade" id="editCategoryModal{{ @$data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                 <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Plot Area </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editNewsForm{{ $data->id }}">
                        @csrf

                        <div class="modal-body">
                            <div class="row g-3">

                            <div class="col-md-12">
                                <label for="inputFirstName" class="form-label">Title :</label>
                                <input type="text" name="title"  class="form-control" id="title" value="{{ @$data->title }}" required>

                            </div>
                            <div class="col-md-12">
                                <label for="inputFirstName" class="form-label">Description Area :</label>
                                <textarea id="editor{{ @$index+1 }}" name="editor">{{ @$data->description }}</textarea>

                            </div>
                            <div class="col-md-12">
                                <label for="inputFirstName" class="form-label">Featured Image :</label>
                                <input type="file" name="image"  class="form-control" id="image" accept="image/*" onchange="previewRowImage(event, '{{ $data->id }}')">

                            </div>

                            <div class="col-md-6">
                            <label for="inputFirstName" class="form-label">News Status:</label>
                            <select class="form-select" name="status" required>
                                <option <?php if($data->status == "published"){echo "selected";} ?> value="published">Published</option>
                                <option <?php if($data->status == "unpublished"){echo "selected";} ?> value="unpublished">Unpublished</option>
                            </select>
                           </div>
                           <div class="col-md-6"><br>
                                <img src="{{ '/public'.Storage::url($data->featured_image) }}" id="imageRowPreview{{ $data->id }}" alt="Image Preview" style="max-width: 40%; height: auto;">

                           </div>

                           <input type="hidden" name="id" class="form-control" id="id" value="{{ @$data->id }}">


                            </div>

                            <br>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit " class="btn btn-warning"> <div id="loader2{{ $data->id }}" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                        <span class="visually-hidden">Loading...</span>
                    </div>  Update</button>
                        </div>
                        </form>
                    </div>
                    </div>
                </div>

            <div class="modal fade" id="previewModal{{ @$data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">{{ @$data->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body" style="overflow-y: auto; word-wrap: break-word; word-break: break-word; white-space: normal;">
                            {!! $data->description !!}

                            <img src="{{ '/public'.Storage::url($data->featured_image) }}" id="imageRowPreview{{ $data->id }}" alt="Image Preview" style="max-width: 100%; height: auto;">
                        </div>

                        <div class="modal-footer">
                            <!-- Your footer content here -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="deleteCategoryModal{{ @$data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Delete News</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="deleteNewsForm{{ $data->id }}">
                        @csrf

                        <div class="modal-body" >
                            <div class="row g-3">

                            <div class="col-md-12">
                            <label for="inputFirstName" class="form-label">Warning!!! This News will be deleted</label>
                            <input type="hidden" name="id" class="form-control" id="id" value="{{ @$data->id }}">

                            </div>

                            </div>

                            <br>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit " class="btn btn-danger"> <div id="loader3{{ $data->id }}" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                        <span class="visually-hidden">Loading...</span>
                    </div>  Delete</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>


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
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });

              // Function to preview the selected image
    function previewRowImage(event, menuId) {
        const file = event.target.files[0]; // Get the selected file

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function (e) {
                const preview = document.getElementById('imageRowPreview' + menuId); // Select the correct image preview
                preview.src = e.target.result; // Set the image preview to the selected file
            };

            reader.readAsDataURL(file); // Trigger the reader.onload function
        } else {
            alert('Please select a valid image file.');
        }
    }
    </script>

<script>
        ClassicEditor
            .create(document.querySelector('#editor2'))
            .catch(error => {
                console.error(error);
            });
    </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Loop through all textareas and initialize CKEditor for each one
        @foreach ($news as $index => $data)
            ClassicEditor
                .create(document.querySelector('#editor{{ $index+1 }}'))
                .catch(error => {
                    console.error(error);
                });
        @endforeach
    });
</script>






<script>


$(document).ready(function () {
    $('#addAreaForm').on('submit', function (e) {
        e.preventDefault();

        let areaName = $('#areaName').val();
        let address = $('#address').val();
        let size = $('#size').val();
        let longitude = $('#longitude').val();
        let latitude = $('#latitude').val();

        $.ajax({
            url: 'add_area',
            type: 'POST',
            data: {
                name: areaName,
                address: address,
                size: size,
                longitude: longitude,
                latitude: latitude,
                _token: '{{ csrf_token() }}' // Pass CSRF token
            },
            success: function (response) {
                $('#addAreaModal').modal('hide');
                $('#addAreaForm')[0].reset();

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
    $('form[id^="editNewsForm"]').on('submit', function (e) {
        e.preventDefault();


        let form = $(this);
        let id = form.find('input[name="id"]').val();

        let formData = new FormData(this);

        let loader = $('#loader2' + id);
        loader.css('visibility', 'visible');


        $.ajax({
            url: 'update_news', //
            method: 'POST',
            // data: {
            //     _token: '{{ csrf_token() }}',
            //     id: id,
            //     name: name,
            //     is_selling: is_selling,
            //     status: status
            // },
			data: formData,
            processData: false,
            contentType: false,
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
    $('form[id^="deleteNewsForm"]').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let id = form.find('input[name="id"]').val();

         let loader = $('#loader3' + id);
        loader.css('visibility', 'visible');

        $.ajax({
            url: 'delete_news',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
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
