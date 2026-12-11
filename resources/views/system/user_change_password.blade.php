@include('system.header')


<br><br><br><br><br><br>
<div class="row">
<div class="col-md-1"></div>
<div class="col-md-10">
<div class="card radius-15">
								<div class="card-body">
									<div class="card-title">
                                        <h4 class="mb-0">Welcome  {{ @$user->fname }} {{ @$user->lname }}
                                            <a href="{{ route('plots') }}" class="btn btn-sm btn-outline-success bx-pull-right text-uppercase">Book Plots</a>
                                        </h4>
									</div>
									<hr/>
									<div class="row">
										<div class="col-6 col-lg-3">
                                            @php echo userNav('password') @endphp
										</div>
										<div class="col-6 col-lg-9">
											<div class="tab-content" id="v-pills-tabContent">
												<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
												    <h5 class="mb-0 text-primary">Change Password</h5>
                                                    <hr>
                                                    <form class="row g-3" action="{{ route('update_password') }}" method="post" enctype="multipart/form-data">
                                                        @csrf

                                                        <div class="col-md-12" hidden>
                                                        <label for="inputFirstName" class="form-label">Current Password</label>
                                                        <input type="password" class="form-control" name="company_name" value="">
                                                        </div>

                                                        <div class="col-md-12">
                                                        <label for="inputLastName" class="form-label">New Password</label>
                                                        <input type="password" class="form-control" id="password" name="password" value="" required>
                                                        </div>

                                                        <div class="col-md-12">
                                                        <label for="inputLastName" class="form-label">Retype New Password</label>
                                                        <input type="password" class="form-control" id="retype_password" name="retype_password" value="" required>
                                                        <small id="passwordMismatch" style="color:red; display:none;">Passwords do not match!</small>
                                                        </div>

                                                        <div class="col-12">
                                                        <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="gridCheck" required>
                                                        <label class="form-check-label" for="gridCheck">Check to confirm</label>
                                                        </div>
                                                        </div>

                                                        <div class="col-12">
                                                        <button type="submit" id="submitBtn" class="btn btn-primary px-5" >Update Password</button>
                                                        </div>
                                                        </form>

                                                    </div>
												</div>
										</div>
									</div>
								</div>
							</div>
</div>
</div>


<br><br><br><br><br><br><br>


<script>
document.addEventListener('DOMContentLoaded', function () {
  const password = document.getElementById('password');
  const retypePassword = document.getElementById('retype_password');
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


@include('website.footer')
