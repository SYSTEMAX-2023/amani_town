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
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page"> Plot Areas</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto"></div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <hr>
                    <div class="card border-top border-0 border-primary">
                        <div class="card-body p-5">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAreaModal" style="float:right">+ Add Plot Area</button>
                            <div class="modal fade" id="addAreaModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                                 aria-hidden="true">
                                <div class="modal-dialog  modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Add New Area </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form id="addAreaForm">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-md-12">
                                                        <label for="areaName" class="form-label">Area Name :</label>
                                                        <input type="text" name="name" class="form-control" id="areaName" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="address" class="form-label">Area Address :</label>
                                                        <input type="text" name="address" class="form-control" id="address" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="size" class="form-label">Area Size in sqm:</label>
                                                        <input type="number" name="size" min="0" step="0.01" class="form-control" id="size">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="ward" class="form-label">Ward:</label>
                                                        <input type="text" name="ward" class="form-control" id="ward">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="district" class="form-label">District:</label>
                                                        <input type="text" name="district" class="form-control" id="district">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="region" class="form-label">Region:</label>
                                                        <input type="text" name="region" class="form-control" id="region">
                                                    </div>
{{--                                                    <div class="col-md-6">--}}
{{--                                                        <label for="latitude" class="form-label">Latitude:</label>--}}
{{--                                                        <input type="text" name="latitude" class="form-control"--}}
{{--                                                               id="latitude">--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-md-6">--}}
{{--                                                        <label for="longitude"--}}
{{--                                                               class="form-label">Longitude:</label>--}}
{{--                                                        <input type="text" name="longitude" class="form-control"--}}
{{--                                                               id="longitude">--}}
{{--                                                    </div>--}}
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
                                <div><i class="bx bxs-buildings me-1 font-22 text-primary"></i></div>
                                <h5 class="mb-0 text-primary">Plot Areas</h5>
                            </div>
                            <hr>
                            <div class="table-responsive">
                                <table id="example" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Area Name</th>
                                        <th>Address</th>
                                        <th>Size [m<sup>2</sup>]</th>
                                        <th>Total Plots</th>
{{--                                        <th>Latitude , Longitude</th>--}}
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($area as $index => $data)
                                        <tr>
                                            <td>{{ @$index + 1 }}</td>
                                            <td>{{ @$data->name }} </td>
                                            <td>{{ @$data->address }} </td>
                                            <td>{{ number_format(@$data->size, 2) }}</td>
                                            <td>{{ number_format(@$data->plot->count()) }}</td>
{{--                                            <td>{{ @$data->latitude }} , {{ @$data->longitude }}</td>--}}
                                            <td>
                                                @if ($data->status === 'active')
                                                    <a href="javascript:;" class="btn btn-sm btn-light-success btn-block radius-30">active</a>
                                                @endif
                                                @if ($data->status === 'suspended')
                                                    <a href="javascript:;" class="btn btn-sm btn-light-danger btn-block radius-30">suspended</a>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editAreaModal{{ @$data->id }}" class="btn btn-sm btn-light-warning" title="Edit"> <i class="bx bx-edit"></i></a>
                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#deleteAreaModal{{ @$data->id }}" class="btn btn-sm btn-light-danger" title="Delete"><i class="bx bx-trash"></i></a>
                                                <a href="{{ route('area.map',$data->id) }}" class="btn btn-sm btn-light-primary" title="View Map"><i class="bx bx-map"></i></a>
{{--                                                <a href="{{ route('plots.import.form',$data->id) }}" class="btn btn-sm btn-light-primary" title="Import Plots"><i class="bx bx-upload"></i></a>--}}

                                                <div class="modal fade" id="editAreaModal{{ @$data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog  modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Edit Plot Area </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form id="editAreaForm{{ $data->id }}">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="row g-3">
                                                                        <div class="col-md-12">
                                                                            <label for="areaName" class="form-label">Area Name:</label>
                                                                            <input type="text" name="name" class="form-control" id="areaName" value="{{ @$data->name }}" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="address" class="form-label">Area Address:</label>
                                                                            <input type="text" name="address" class="form-control" id="address" value="{{ @$data->address }}" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="size" class="form-label">Area Size in sqm:</label>
                                                                            <input type="number" min="0" step="0.01" name="size" class="form-control" id="size" value="{{ @$data->size }}">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="ward" class="form-label">Ward:</label>
                                                                            <input type="text" name="ward" class="form-control" id="ward" value="{{ @$data->ward }}" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="district" class="form-label">District:</label>
                                                                            <input type="text" name="district" class="form-control" id="district" value="{{ @$data->district }}" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="region" class="form-label">Region:</label>
                                                                            <input type="text" name="region" class="form-control" id="region" value="{{ @$data->region }}" required>
                                                                        </div>
{{--                                                                        <div class="col-md-6">--}}
{{--                                                                            <label for="longitude" class="form-label">Longitude:</label>--}}
{{--                                                                            <input type="text" name="longitude" class="form-control" id="longitude" value="{{ @$data->longitude }}">--}}
{{--                                                                        </div>--}}
{{--                                                                        <div class="col-md-6">--}}
{{--                                                                            <label for="latitude" class="form-label">Latitude:</label>--}}
{{--                                                                            <input type="text" name="latitude" class="form-control" id="latitude" value="{{ @$data->latitude }}">--}}
{{--                                                                        </div>--}}
                                                                        <div class="col-md-6">
                                                                            <label for="status" class="form-label">Area Status:</label>
                                                                            <select class="form-select" name="status" id="status" required>
                                                                                <option {{ $data->status === "active" ? 'selected':'' }} value="active">Active</option>
                                                                                <option {{ $data->status === "suspended" ? 'selected':'' }} value="suspended">Suspended</option>
                                                                            </select>
                                                                        </div>
                                                                        <input type="hidden" name="id" class="form-control" value="{{ @$data->id }}" readonly>
                                                                    </div>
                                                                    <br>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close
                                                                    </button>
                                                                    <button type="submit " class="btn btn-warning">
                                                                        <div id="loader2{{ $data->id }}" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                                                                            <span class="visually-hidden">Loading...</span>
                                                                        </div>
                                                                        Update
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal fade" id="deleteAreaModal{{ @$data->id }}"
                                                     tabindex="-1" aria-labelledby="exampleModalLabel"
                                                     aria-hidden="true">
                                                    <div class="modal-dialog  modal-md">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Delete Plot Area </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form id="deleteAreaForm{{ $data->id }}">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="row g-3">
                                                                        <div class="col-md-12">
                                                                            <label for="areaId" class="form-label">Warning!!!<b> {{ @$data->name }} </b> will be deleted</label>
                                                                            <input type="hidden" name="id" class="form-control" id="areaId" value="{{ @$data->id }}" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <br>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit " class="btn btn-danger">
                                                                        <div id="loader3{{ $data->id }}" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                                                                            <span class="visually-hidden">Loading...</span>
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
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>

        @section('scripts')
        <script>
            $('#addAreaForm').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                const modal = $('#addAreaModal');
                let formData = form.serialize();

                modal.block({ message : loadingUI() })
                $.ajax({
                    url: 'add_area',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function (response) {
                        if (response.status === 'success'){
                            notifySuccess(response.message)
                        }
                        setTimeout(() => { window.location.reload(); }, 1000)
                    },
                    error: function (xhr) {
                        notifyError(xhr.responseJSON?.message)
                    },
                    complete: function () {
                        modal.unblock();
                    }
                });
            });

            $('form[id^="editAreaForm"]').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                let formData = form.serialize();
                let modal = $('div[id^="editAreaModal"]')

                modal.block({ message: loadingUI() })
                $.ajax({
                    url: 'update_area',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function (response) {
                        if(response.status === 'success'){
                            notifySuccess(response.message)
                        }
                        setTimeout(() => { window.location.reload() }, 1000)
                    },
                    error: function (xhr) {
                        notifyError(xhr.responseJSON?.message)
                    },
                    complete: function () {
                        modal.unblock();
                    }
                });
            });

            $('form[id^="deleteAreaForm"]').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                let formData = form.serialize();
                let modal = $('div[id^="deleteAreaModal"]');

                modal.block({ message: loadingUI() })
                $.ajax({
                    url: 'delete_area',
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if(response.status === 'success'){
                            notifySuccess(response.message)
                        }
                        setTimeout(() => { window.location.reload() }, 1000)
                    },
                    error: function (xhr) {
                        notifyError(xhr.responseJSON?.message)
                    },
                    complete: function () {
                        modal.unblock();
                    }
                });
            });
        </script>
        @endsection
@include('system.pages.all_footer')
