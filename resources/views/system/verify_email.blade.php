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
        <li class="nav-item" role="presentation"> <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">VERIFY EMAIL
       </a>
        </li>


    </ul>
    <div class="tab-content" id="pills-tabContent">
          <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="p-4 border rounded">
            <label for="validationCustom01" class="form-label">Please enter your verification code sent to your email ({{ session('email') }})</label>

              <form class="row g-3"  id="verifyEmailForm">
                    <div class="col-md-12">
                        <label for="validationCustom01" class="form-label">Verification Code:</label>
                        <input type="text" class="form-control" name="code" id="code" value="" required>
                    </div>

                    <!--<div class="col-md-6 text-end">	<a href="{{ route('login') }}" style="color:red">Back to Login >></a>-->
                    <!--</div>-->


                    <div class="col-4">
                        <button class="btn btn-success" type="submit"  style="width:100%"><div id="loader" class=" spinner-border spinner-border-sm" role="status" style="visibility:hidden"> <span class="visually-hidden">Loading...</span>
                        </div>  Submit</button>
                    </div>
                </form>
            </div>
         </div>

    </div>
</div>
</div>
</div>
</div>


<br><br><br><br><br><br><br>
<script>
$(document).ready(function () {
    $('#verifyEmailForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        let formData = form.serialize();

        $.blockUI({ message: loadingUI() })
        $.ajax({
            url: 'email_verification',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            success: function (response) {
                if(response.status === 'success'){
                    notifySuccess(response.message)
                }

                setTimeout(() => {
                    window.location.href = 'login'
                }, 5000)
            },
            error: function (xhr) {
                notifyError(xhr.responseJSON?.message)
            },
            complete: function () {
                $.unblockUI()
            }
        });
    });


});
</script>


@include('system.footer')
