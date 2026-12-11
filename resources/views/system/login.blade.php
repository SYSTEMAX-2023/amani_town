@include('system.header')
<br><br><br><br><br><br>
<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="card radius-15">
<div class="card-header">
    <h6>LOGIN TO YOUR ACCOUNT</h6>
</div>
<div class="card-body">
    <div class="p-4 border rounded">
        <form class="row g-3" id="loginForm">
            <div class="col-md-12">
                <label for="validationCustom01" class="form-label">Username:</label>
                <input type="email" class="form-control" id="email"  name="email" value="" required>
            </div>
            <div class="col-md-12">
                <label for="validationCustom02" class="form-label">Password:</label>
                <input type="password" class="form-control" id="password" name="password"   value="" required>
            </div>
            <div class="col-md-6">
                <small>Don't have account? <a href="{{ route('register') }}">Create Account</a> </small>
            </div>
            <div class="col-md-6 text-end">	<a href="{{ route('forgot_password') }}" style="color:red">Forgot Password ?</a>
            </div>
            <div class="col-4">
                <button class="btn btn-success" type="submit"  style="width:100%">
                    <div id="loader" class=" spinner-border spinner-border-sm" role="status" style="visibility:hidden"> <span class="visually-hidden">Loading...</span>
                    </div> Login</button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
</div>
@section('scripts')
<script>
$(document).ready(function () {
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        let formData = form.serialize();
        // Show loader and disable button
        $('#loader').css('visibility', 'visible');
        $('button[type="submit"]').attr('disabled', true);

        $.ajax({
            url: 'user_login',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            success: function (response) {
                notifySuccess(response.message)
                let next = response.next;
                setTimeout(() => {
                    window.location.href = next;
                }, 2000);
            },
            error: function (xhr) {
                   if (xhr.status === 401 && xhr.responseJSON?.redirect) {
                        window.location.href = xhr.responseJSON?.redirect;
                        return;
                    }

                   notifyError(xhr.responseJSON?.message)
            },
            complete: function () {
                $('#loader').css('visibility', 'hidden');
                $('button[type="submit"]').attr('disabled', false);
            }
        });
    });
});
</script>
@endsection

@include('system.footer')
