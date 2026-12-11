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
        <li class="nav-item" role="presentation"> <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">EMAIL VERIFICATION
        
        
        {{ session('email') }}</a>
        </li>


    </ul>
    <div class="tab-content" id="pills-tabContent">
          <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="p-4 border rounded">
            <label for="validationCustom01" class="form-label">Please enter your verification code sent to your email</label>

                <form class="row g-3 needs-validation" novalidate="">
                    <div class="col-md-12">
                        <label for="validationCustom01" class="form-label">Verification Code:</label>
                        <input type="text" class="form-control" name="code" id="code" value="" required>
                    </div>
                    
                    <!--<div class="col-md-6 text-end">	<a href="{{ route('login') }}" style="color:red">Back to Login >></a>-->
                    <!--</div>-->
                   
                   
                    <div class="col-4">
                        <button class="btn btn-success" type="submit"  style="width:100%">Submit</button>
                    </div>
                </form>
            </div>        
         </div>
        <!--<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">-->
        <!--<div class="p-4 border rounded">-->
        <!--        <form class="row g-3 needs-validation" novalidate="">-->
        <!--            <div class="col-md-12">-->
        <!--                <label for="validationCustom01" class="form-label">FirstName:</label>-->
        <!--                <input type="text" class="form-control" id="validationCustom01" value="" required>-->
        <!--                <div class="valid-feedback">Looks good!</div>-->
        <!--            </div>-->
        <!--            <div class="col-md-12">-->
        <!--                <label for="validationCustom02" class="form-label">LastName:</label>-->
        <!--                <input type="text" class="form-control" id="validationCustom02" value="" required>-->
        <!--                <div class="valid-feedback">Looks good!</div>-->
        <!--            </div>-->
        <!--            <div class="col-md-12">-->
        <!--                <label for="validationCustom01" class="form-label">Email:</label>-->
        <!--                <input type="email" class="form-control" id="validationCustom01" value="" required>-->
        <!--                <div class="valid-feedback">Looks good!</div>-->
        <!--            </div>-->
        <!--            <div class="col-md-12">-->
        <!--                <label for="validationCustom02" class="form-label">PhoneNumber:</label>-->
        <!--                <input type="number" class="form-control" id="validationCustom02" value="" required>-->
        <!--                <div class="valid-feedback">Looks good!</div>-->
        <!--            </div>-->
        <!--            <div class="col-md-12">-->
        <!--                <label for="validationCustom01" class="form-label">Address:</label>-->
        <!--                <input type="text" class="form-control" id="validationCustom01" value="" required>-->
        <!--                <div class="valid-feedback">Looks good!</div>-->
        <!--            </div>-->
        <!--            <div class="col-md-12">-->
        <!--                <div class="form-check form-switch">-->
        <!--                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" required>-->
        <!--                    <label class="form-check-label" for="flexSwitchCheckChecked">I read and agree to Terms &amp; Conditions</label>-->
        <!--                </div>-->
        <!--            </div>-->
                    
                    
        <!--            <div class="col-4">-->
        <!--                <button class="btn btn-primary" type="submit" style="width:100%">Register</button>-->
        <!--            </div>-->
        <!--        </form>-->
        <!--    </div>          </div>-->
    </div>
</div>
</div>
</div>
</div>


<br><br><br><br><br><br><br>


@include('system.footer')