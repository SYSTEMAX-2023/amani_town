@include('system.header')


<br><br><br><br><br><br>
<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="card radius-15">
<div class="card-body"> 
    <!-- <div class="card-title">
        <h4 class="mb-0">Nav Pills with JavaScript behavior</h4>
    </div>
    <hr/> -->
    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation"> <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">FORGOT PASSWORD</a>
        </li>


    </ul>
    <div class="tab-content" id="pills-tabContent">
          <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="p-4 border rounded">
            <label for="validationCustom01" class="form-label">Please enter your email, and Password instructions will be sent</label>

                <form class="row g-3"  id="forgotPasswordForm"  >
                @csrf
                    <div class="col-md-12">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                        <label for="validationCustom01" class="form-label">Email Address:</label>
                        <input type="email" class="form-control" name="email" id="email" value="" required>
                    </div>
                    <div class="col-md-6">
                    </div>
                    <div class="col-md-6 text-end">	<a href="{{ route('login') }}" style="color:red">Back to Login >></a>
                    </div>
                   
                   
                    <div class="col-4">
                        <button class="btn btn-success" type="submit"  style="width:100%">
                            <div id="loader" class=" spinner-border spinner-border-sm" role="status" style="visibility:hidden"> <span class="visually-hidden">Loading...</span>
                        </div>  Submit</button>
                    </div>
                </form>
            </div>        
         </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
        <div class="p-4 border rounded">
                <form class="row g-3 needs-validation" novalidate="">
                    <div class="col-md-12">
                        <label for="validationCustom01" class="form-label">FirstName:</label>
                        <input type="text" class="form-control" id="validationCustom01" value="" required>
                        <div class="valid-feedback">Looks good!</div>
                    </div>
                    <div class="col-md-12">
                        <label for="validationCustom02" class="form-label">LastName:</label>
                        <input type="text" class="form-control" id="validationCustom02" value="" required>
                        <div class="valid-feedback">Looks good!</div>
                    </div>
                    <div class="col-md-12">
                        <label for="validationCustom01" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="validationCustom01" value="" required>
                        <div class="valid-feedback">Looks good!</div>
                    </div>
                    <div class="col-md-12">
                        <label for="validationCustom02" class="form-label">PhoneNumber:</label>
                        <input type="number" class="form-control" id="validationCustom02" value="" required>
                        <div class="valid-feedback">Looks good!</div>
                    </div>
                    <div class="col-md-12">
                        <label for="validationCustom01" class="form-label">Address:</label>
                        <input type="text" class="form-control" id="validationCustom01" value="" required>
                        <div class="valid-feedback">Looks good!</div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" required>
                            <label class="form-check-label" for="flexSwitchCheckChecked">I read and agree to Terms &amp; Conditions</label>
                        </div>
                    </div>
                    
                    
                    <div class="col-4">
                        <button class="btn btn-primary" type="submit" style="width:100%">Register</button>
                    </div>
                </form>
            </div>          </div>
    </div>
</div>
</div>
</div>
</div>


<br><br><br><br><br><br><br>

<script>
$(document).ready(function () {
    $('#forgotPasswordForm').on('submit', function (e) {
        e.preventDefault();

        // Show loader and disable button
        $('#loader').css('visibility', 'visible');
        $('button[type="submit"]').attr('disabled', true);

        let email = $('input[name="email"]').val();

        $.ajax({
            url: 'get_new_password',
            method: 'POST',
            data: {
                email: email,
                _token: $('meta[name="csrf-token"]').attr('content') // Better than inline Blade
            },
            success: function (response) {
                // Hide loader and re-enable button
                $('#loader').css('visibility', 'hidden');
                $('button[type="submit"]').attr('disabled', false);

                Lobibox.notify('success', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-check-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: 'New Password is sent to your Email Successfully!'
                });

                setTimeout(() => {
                    // if (response.user.user_type === 'staff') {
                    //     window.location.href = 'dashboard'; // staff dashboard
                    // } else 
                    {
                        window.location.href = 'login'; // regular user dashboard
                    }
                }, 1000);

            },
            error: function (xhr) {
               
                // Hide loader and re-enable button
                $('#loader').css('visibility', 'hidden');
                $('button[type="submit"]').attr('disabled', false);

                let msg = 'Login failed.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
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
            }
        });
    });

    
});
</script>


@include('system.footer')