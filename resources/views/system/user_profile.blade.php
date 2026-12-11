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
                                            @php echo userNav('profile') @endphp
										</div>
										<div class="col-6 col-lg-9">
											<div class="tab-content" id="v-pills-tabContent">
												<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
												    <h5 class="mb-0 text-primary">Profile Details</h5>

                                                        <hr>
                                                        <form class="row g-3" action="{{ route('update_profile') }}" method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="col-md-6">
                                                        <label for="inputFirstName" class="form-label">First Name</label>
                                                        <input type="text" class="form-control" name="fname"  value="{{ @$user->fname }}"  required>
                                                        </div>

                                                        <div class="col-md-6">
                                                        <label for="inputFirstName" class="form-label">Last Name</label>
                                                        <input type="text" class="form-control" name="lname"  value="{{ @$user->lname }}"  required>
                                                        </div>
                                                        <div class="col-md-6">
                                                        <label for="inputLastName" class="form-label"> Phone Number</label>
                                                        <input type="number" class="form-control" name="phone"  value="{{ @$user->phone }}" required>
                                                        </div>

                                                        <div class="col-md-6">
                                                        <label for="inputEmail" class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email"  value="{{ @$user->email }}" required>
                                                        </div>
                                                        <div class="col-md-12">
                                                        <label for="inputEmail" class="form-label">Address</label>
                                                        <textarea class="form-control" name="address" placeholder="" rows="3" required>{{ @$user->address }}</textarea>
                                                        </div>
                                                        <div class="col-md-6" hidden>
                                                        <label for="inputPassword" class="form-label">Profile Image</label>
                                                        <input type="file" class="form-control" name="logo" accept="image/*" id="inputProductLogo"  onchange="previewImage(event)">
                                                        </div>
                                                        <div class="col-md-6" hidden><br>
                                                        <img id="imagePreview" src="{{ Storage::url($company->logo) }}" alt="Image Preview" style="max-width: 30%; height: auto;">
                                                        </div>



                                                        <div class="col-12">
                                                        <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="gridCheck" required>
                                                        <label class="form-check-label" for="gridCheck">Check to confirm</label>
                                                        </div>
                                                        </div>
                                                        <div class="col-12">
                                                        <button type="submit" class="btn btn-primary px-5" >Update Details</button>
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


@include('website.footer')
