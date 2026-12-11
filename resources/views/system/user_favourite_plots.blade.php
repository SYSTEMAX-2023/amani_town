@include('system.header')


<br><br><br><br><br><br>
<div class="row">
<div class="col-md-1"></div>
<div class="col-md-10">
<div class="card radius-15">
								<div class="card-body">
									<div class="card-title">
										<h4 class="mb-0">Welcome  {{ @$user->fname }} {{ @$user->lname }}</h4>
									</div>
									<hr/>
									<div class="row">
										<div class="col-3">
											<div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical"> 
											<a href="{{  route('user_dashboard') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" ><i class="bx bx-home-alt"></i> Dashboard</a>
                                                <a href="{{  route('user_purchased_plots') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" ><i class="bx bx-buildings"></i> Purchased Plots</a>
                                                <!-- <a href="{{  route('user_favourite_plots') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" style="background-color:#ccc"><i class="bx bx-heart"></i> Favourite Plots</a> -->
                                                <a href="{{  route('user_payment') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" ><i class="bx bx-coin"></i> Payment</a>
                                                <a href="{{  route('user_profile') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" ><i class="bx bx-user-circle"></i> My Profile</a>
                                                <a href="{{  route('user_change_password') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" ><i class="bx bx-key" ></i> Change Password</a>
                                                <a href="{{ route('logout') }}" class="nav-link"  id="v-pills-home-tab" data-toggle="pill"  role="tab" aria-controls="v-pills-home" aria-selected="true" ><i class="bx bx-power-off"></i> Logout</a>

											</div>
										</div>
										<div class="col-9">
											<div class="tab-content" id="v-pills-tabContent">
												<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
												<div class="table-responsive">
													<table id="example" class="table table-striped table-bordered" style="width:100%">
														<thead>
															<tr>
																<th>Plot Id</th>
																<th>Plot Size</th>
																<th>Price</th>
																<th>Status</th>
															</tr>
														</thead>
														<tbody>

														</tbody>
														<tfoot>
															
														</tfoot>
													</table>
												 </div>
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