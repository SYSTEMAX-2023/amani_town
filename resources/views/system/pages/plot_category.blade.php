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
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> Plot Categories</li>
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
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal"
                                    style="float:right">+ Add Category
                            </button>

                            <div class="modal fade" id="addCategoryModal" tabindex="-1"
                                 aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog  modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">New Category </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                        </div>
                                        <form id="addCategoryForm">
                                            @csrf

                                            <div class="modal-body">
                                                <div class="row g-3">

                                                    <div class="col-md-12">
                                                        <label for="inputFirstName" class="form-label">Category
                                                            Name:</label>
                                                        <input type="text" name="name" class="form-control"
                                                               id="categoryName" required>

                                                    </div>

                                                </div>

                                                <br>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    Close
                                                </button>
                                                <button type="submit " class="btn btn-primary">
                                                    <div id="loader" class="spinner-border spinner-border-sm"
                                                         role="status" style="visibility:hidden">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    Submit
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="card-title d-flex align-items-center">
                                <div><i class="bx bxs-buildings me-1 font-22 text-primary"></i>
                                </div>
                                <h5 class="mb-0 text-primary">Plot Categories</h5>
                            </div>

                            <hr>


                            <div class="table-responsive">
                                <table id="example" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Category Name</th>
                                        <th>Category Code</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($categories as $index => $data)

                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ $data->name }} </td>
                                            <td>{{ $data->cat_code }}</td>
                                            <td>
                                                @if ($data->status === 'active')
                                                    <a href="javascript:;"
                                                       class="btn btn-sm btn-light-success btn-block radius-30">{{ $data->status }}</a>
                                                @endif
                                                @if ($data->status === 'suspended')
                                                    <a href="javascript:;"
                                                       class="btn btn-sm btn-light-danger btn-block radius-30">{{ $data->status }}</a>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="javascript:;" data-bs-toggle="modal"
                                                   data-bs-target="#editCategoryModal{{ @$data->id }}"
                                                   class="btn btn-sm btn-light-warning btn-block "> <i
                                                        class="bx bx-edit"></i> Edit</a>
                                                {{--                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ @$data->id }}"  class="btn btn-sm btn-light-danger btn-block "><i class="bx bx-trash"></i> Delete</a>--}}

                                                <div class="modal fade" id="editCategoryModal{{ @$data->id }}"
                                                     tabindex="-1" aria-labelledby="exampleModalLabel"
                                                     aria-hidden="true">
                                                    <div class="modal-dialog  modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Edit
                                                                    Category </h5>
                                                                <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                            </div>
                                                            <form id="editCategoryForm{{ $data->id }}">
                                                                @csrf

                                                                <div class="modal-body">
                                                                    <div class="row g-3">

                                                                        <div class="col-md-12">
                                                                            <label for="categoryName"
                                                                                   class="form-label">Category
                                                                                Name:</label>
                                                                            <input type="text" name="name"
                                                                                   class="form-control"
                                                                                   id="categoryName"
                                                                                   value="{{ @$data->name }}">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="categoryCode"
                                                                                   class="form-label">Category
                                                                                Code</label>
                                                                            <input type="text" name="name"
                                                                                   class="form-control"
                                                                                   id="categoryCode"
                                                                                   value="{{ @$data->cat_code }}"
                                                                                   readonly>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="catStatus" class="form-label">Category
                                                                                Status:</label>
                                                                            <select class="form-select" name="status"
                                                                                    id="catStatus">
                                                                                <option
                                                                                    <?php if ($data->status === "active") {
                                                                                        echo "selected";
                                                                                    } ?> value="active">Active
                                                                                </option>
                                                                                <option
                                                                                    <?php if ($data->status === "suspended") {
                                                                                        echo "selected";
                                                                                    } ?> value="suspended">Suspended
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                        <input type="hidden" name="id"
                                                                               class="form-control" id="categoryId"
                                                                               value="{{ @$data->id }}">
                                                                    </div>

                                                                    <br>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close
                                                                    </button>
                                                                    <button type="submit " class="btn btn-warning">
                                                                        <div id="loader2{{ $data->id }}"
                                                                             class="spinner-border spinner-border-sm"
                                                                             role="status" style="visibility:hidden">
                                                                            <span
                                                                                class="visually-hidden">Loading...</span>
                                                                        </div>
                                                                        Update
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal fade" id="deleteCategoryModal{{ @$data->id }}"
                                                     tabindex="-1" aria-labelledby="exampleModalLabel"
                                                     aria-hidden="true">
                                                    <div class="modal-dialog  modal-md">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Delete
                                                                    Category </h5>
                                                                <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                            </div>
                                                            <form id="deleteCategoryForm{{ $data->id }}">
                                                                @csrf

                                                                <div class="modal-body">
                                                                    <div class="row g-3">

                                                                        <div class="col-md-12">
                                                                            <label for="inputFirstName"
                                                                                   class="form-label">Warning!!!
                                                                                <b> {{ @$data->name }} </b> will be
                                                                                deleted</label>
                                                                            <input type="hidden" name="id"
                                                                                   class="form-control"
                                                                                   id="categoryName"
                                                                                   value="{{ @$data->id }}">

                                                                        </div>

                                                                    </div>

                                                                    <br>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close
                                                                    </button>
                                                                    <button type="submit " class="btn btn-danger">
                                                                        <div id="loader3{{ $data->id }}"
                                                                             class="spinner-border spinner-border-sm"
                                                                             role="status" style="visibility:hidden">
                                                                            <span
                                                                                class="visually-hidden">Loading...</span>
                                                                        </div>
                                                                        Delete
                                                                    </button>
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
                    $('#loader').css('visibility', 'visible');
                    $('button[type="submit"]').attr('disabled', true);

                    $.ajax({
                        url: 'add_category',
                        type: 'POST',
                        data: {
                            name: categoryName,
                            _token: '{{ csrf_token() }}' // Pass CSRF token
                        },
                        success: function (response) {
                            $('#loader').css('visibility', 'hidden');
                            $('button[type="submit"]').attr('disabled', false);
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
                    let status = form.find('select[name="status"]').val();

                    let loader = $('#loader2' + id);
                    loader.css('visibility', 'visible');

                    $.ajax({
                        url: 'update_category',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id,
                            name: name,
                            status: status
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

                    let loader = $('#loader3' + id);
                    loader.css('visibility', 'visible');

                    $.ajax({
                        url: 'delete_category',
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
