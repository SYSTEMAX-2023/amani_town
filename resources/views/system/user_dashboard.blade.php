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
                                            @php echo userNav('dashboard') @endphp
										</div>
										<div class="col-6 col-lg-9">
											<div class="tab-content" id="v-pills-tabContent">
												<div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
												    <div class="row">
                                						<div class="col-12 col-lg-6">
                                							<div class="card radius-15 bg-voilet">
                                								<div class="card-body">
                                									<div class="d-flex align-items-center">
                                										<div>
                                											<h2 class="mb-0 text-white">{{ @$bookings->count() }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                                										</div>
                                										<div class="ms-auto font-35 text-white"><i class="bx bx-building"></i>
                                										</div>
                                									</div>
                                									<div class="d-flex align-items-center">
                                										<div>
                                											<p class="mb-0 text-white">Total Booked Plots</p>
                                										</div>
                                									</div>
                                								</div>
                                							</div>
                                						</div>
{{--                                						<div class="col-12 col-lg-6">--}}
{{--                                							<div class="card radius-15 bg-primary-blue">--}}
{{--                                								<div class="card-body">--}}
{{--                                									<div class="d-flex align-items-center">--}}
{{--                                										<div>--}}
{{--                                											<h2 class="mb-0 text-white">Tsh {{ number_format(@$payment->payment_amount,2) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>--}}
{{--                                										</div>--}}
{{--                                										<div class="ms-auto font-35 text-white"><i class="bx bx-coin"></i>--}}
{{--                                										</div>--}}
{{--                                									</div>--}}
{{--                                									<div class="d-flex align-items-center">--}}
{{--                                										<div>--}}
{{--                                											<p class="mb-0 text-white">Total Payment</p>--}}
{{--                                										</div>--}}
{{--                                									</div>--}}
{{--                                								</div>--}}
{{--                                							</div>--}}
{{--                                						</div>--}}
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
