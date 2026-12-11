@include('system.pages.staff_header')

<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Setting</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">General Setting</li>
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
                                <h5 class="mb-0 text-primary">Company Details</h5>
                            </div>
                            <hr>
                            <form class="row g-3" method="post" id="editCompanyForm" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-12">
                                    <input type="hidden" name="id" value="{{ @$company->id }}">
                                    <label for="company_name" class="form-label">Company Name</label>
                                    <input type="text" class="form-control" name="company_name" id="company_name"
                                           value="{{ @$company->company_name }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone_one" class="form-label">First Phone Number</label>
                                    <input type="tel" class="form-control" name="phone_one" id="phone_one"
                                           value="{{ @$company->phone_one }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone_two" class="form-label">Second Phone Number</label>
                                    <input type="tel" class="form-control" name="phone_two" id="phone_two"
                                           value="{{ @$company->phone_two }}">
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           value="{{ @$company->email }}" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" name="address" placeholder="" id="address" rows="3"
                                              required>{{ @$company->address }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label for="ward" class="form-label">Ward</label>
                                    <input type="text" class="form-control" name="ward" id="ward"
                                           value="{{ @$company->ward }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="district" class="form-label">District</label>
                                    <input type="text" class="form-control" name="district" id="district"
                                           value="{{ @$company->district }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="region" class="form-label">Region</label>
                                    <input type="text" class="form-control" name="region" id="region"
                                           value="{{ @$company->region }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="inputLogo" class="form-label">Company Logo</label>
                                    <input type="file" class="form-control" name="logo" accept="image/*" id="inputLogo"
                                           onchange="previewImage(event)">
                                </div>
                                <div class="col-md-6"><br>
                                    <img id="imagePreview" src="{{ asset('storage/'.$company->logo) }}" alt="Image Preview" style="max-width: 30%; height: auto;">
                                </div>


                                {{--<div class="col-12">--}}
                                {{--<div class="form-check">--}}
                                {{--<input class="form-check-input" type="checkbox" id="gridCheck" required>--}}
                                {{--<label class="form-check-label" for="gridCheck">Check me out</label>--}}
                                {{--</div>--}}
                                {{--</div>--}}
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary px-5">Update Details</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>

        @section('scripts')
        <script>
            function previewImage(event) {
                const file = event.target.files[0];
                const reader = new FileReader();

                reader.onload = function () {
                    const image = document.getElementById('imagePreview');
                    image.src = reader.result;
                    image.style.display = 'block'; // Display the image once it's loaded
                }

                if (file) {
                    reader.readAsDataURL(file); // Read the image file as a data URL
                }
            }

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

            $('#editCompanyForm').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData(this);

                $.blockUI({ message : loadingUI() })
                $.ajax({
                    url : 'update_company',
                    type : 'POST',
                    dataType : 'json',
                    processData: false,
                    contentType: false,
                    data: formData,
                    success : function (response) {
                        if(response.status === 'success'){
                            notifySuccess(response.message)
                            window.location.reload();
                        }
                    },
                    error: function (hxr) {
                        notifyError(hxr.responseJSON?.message)
                    },
                    complete:function () {
                        $.unblockUI();
                    }
                })
            })
        </script>
@endsection

@include('system.pages.all_footer')
