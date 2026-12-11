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
                            <li class="breadcrumb-item active" aria-current="page">Change Password</li>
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
                                <div><i class="bx bxs-key me-1 font-22 text-primary"></i>
                                </div>
                                <h5 class="mb-0 text-primary">Change Password</h5>
                            </div>
                            <hr>
                            <form class="row g-3 changePwd" action="{{ route('update_password') }}" method="post">
                                @csrf
                                <div class="col-md-12">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                           required>
                                </div>

                                <div class="col-md-12">
                                    <label for="password_confirmation" class="form-label">Retype New Password</label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                           name="password_confirmation" required>
                                    <small id="passwordMismatch" style="color:red; display:none;">Passwords do not
                                        match!</small>
                                </div>

                                <div class="col-12">
                                    <button type="submit" id="submitBtn" class="btn btn-primary px-5">Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const password = document.getElementById('password');
                const retypePassword = document.getElementById('password_confirmation');
                const submitBtn = document.getElementById('submitBtn');
                const passwordMismatch = document.getElementById('passwordMismatch');

                function checkPasswords() {
                    if (password.value === retypePassword.value && password.value !== "") {
                        submitBtn.disabled = false;
                        passwordMismatch.style.display = 'none';
                    } else {
                        submitBtn.disabled = true;
                        passwordMismatch.style.display = 'block';
                    }
                }

//   password.addEventListener('input', checkPasswords);
                retypePassword.addEventListener('input', checkPasswords);
            });
        </script>

        @section('scripts')
            <script>
                $('.changePwd').on('submit', function (event) {
                    event.preventDefault();
                    const form = $(this);
                    let formData = form.serialize();
                    $.blockUI({ message : loadingUI() });
                    $.ajax({
                        url : '{{ route('update_password') }}',
                        type : 'POST',
                        dataType : 'JSON',
                        data : formData,
                        success : function (response) {
                            if(response.status === 'success'){
                                notifySuccess(response.message)
                            }
                        },
                        error : function (xhr) {
                            notifyError(xhr.responseJSON?.message)
                        },
                        complete : function () {
                            $.unblockUI();
                            form.trigger('reset')
                        }
                    });
                })
            </script>
        @endsection
@include('system.pages.all_footer')
