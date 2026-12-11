@include('website.header')

  <!--===== HERO AREA STARTS =======-->
  <div class="hero-inner-section-area-sidebar">
    <img src="{{ asset('assets/img/all-images/hero/hero-img1.png') }}" alt="genenter" class="hero-img1">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="hero-header-area text-center">
            <a href="index.html">Home <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
              </svg> Plot <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
              </svg> Plot Details</a>
            <!-- <div class="space24"></div> -->
            <!-- <h1>Apartment Complex</h1> -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== HERO AREA ENDS =======-->

  <!--===== PROPERTIES AREA STARTS =======-->
  <div class="properties-details2-area sp1">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">

          <div class="row">
            <div class="col-lg-8">
              <div class="details-siderbar">
                <div class="content-area">
                  <div class="content">
                    <h5>{{ $plot->plot_label}}</h5>
                    <ul>
                      <li><a href="#" style="background-color:#ee582c;color:#fff">Tsh {{ number_format($priceStructure->price_per_sqm * $plot->size, 2)}}</a></li>
                    </ul>
                  </div>
                </div>
                <div class="space32"></div>
                <div class="img1">
                    <img src="{{ asset('storage/' . @$plot->plot_image) }}" alt="housebox" class="img-fluid" style="width: 100%; height: 250px; object-fit: cover;">
                  </div>
                <div class="bg1">
                  <h3>Plot Details</h3>
                  <div class="space12"></div>
                  <div class="row">

                    <div class="col-lg-6 col-md-6">

                      <div class="list-box">
                        <div class="text">
                          <p>Plot ID: {{ $plot->plot_id}}</p>
                        </div>
                      </div>

                      <div class="list-box">
                        <div class="text">
                          <p>Plot Size : {{ $plot->size}} sqm</p>
                        </div>
                      </div>

                      <div class="list-box">
                        <div class="text">
                          <p>Length : {{ $plot->length}} Meters</p>
                        </div>
                      </div>


                      <div class="list-box">
                        <div class="text">
                          <p>Plot Area: {{ $plot->plotArea->name}}</p>
                        </div>
                      </div>


                      <div class="list-box">
                        <div class="text">
                          <p>Location: {{ $plot->plotArea->address}} </p>
                        </div>
                      </div>

                    </div>

                    <div class="col-lg-6 col-md-6">

                                     <div class="list-box">
                                       <div class="text">
                                         <p>Plot Label: {{ $plot->plot_label}}</p>
                                       </div>
                                     </div>

                                     <div class="list-box">
                                       <div class="text">
                                         <p>Plot Price in Tzs: {{ number_format($plot->price)}}</p>
                                       </div>
                                     </div>



                                     <div class="list-box">
                                       <div class="text">
                                         <p>Width : {{ $plot->width}} Meters</p>
                                       </div>
                                     </div>




                                     <div class="list-box">
                                       <div class="text">
                                         <p>Plot Category: {{ $plot->plotCategory->name}} </p>
                                       </div>
                                     </div>



                                   </div>

                  </div><br>
                  @if(@$plot->plot_document !== null)
                    <a href="{{ asset('storage/' . @$plot->plot_document) }}" download>
                        <button class="theme-btn1" style="background-color:#ee582c;color:#fff" type="button">
                            <i class="bx bx-download"></i> Plot Document
                        </button>
                    </a>
                    @endif


                </div>

                <div class="bg1">
                  <h3>Map View </h3>
                  <div class="space32"></div>
                  <div class="map-section">

                      <iframe
  src="https://www.google.com/maps?q={{ $plot->plot_latitude }},{{ $plot->plot_longitude }}&hl=en&z=14&output=embed"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

                    <div class="space12"></div>
                    <div class="list">

                    </div>
                  </div>
                </div>


              </div>
            </div>
            <div class="col-lg-4">
              <div class="all-side-details">
                <div class="details-siderbar2">
                  <h4>Applicant Information</h4>
                  <div class="space24"></div>

                  <div class="space10"></div>
                  <form class="row g-3" id="bookingForm">
                        <div class="input-area">
                            <!-- Disabled fields for display only -->
                            <input type="text" placeholder="Full Name" value="{{ @$user->fname }} {{ @$user->lname }}" disabled>
                            <!-- Hidden fields to send data -->
                            <input type="hidden" name="fullname" value="{{ @$user->fname }} {{ @$user->lname }}">
                            <input type="hidden" name="user_id" value="{{ @$user->id }}">
                        </div>
                        <div class="input-area">
                            <input type="number" placeholder="Phone Number" value="{{ @$user->phone }}" disabled>
                            <input type="hidden" name="phone" value="{{ @$user->phone }}">
                        </div>
                        <div class="input-area">
                            <input type="email" placeholder="Email Address" value="{{ @$user->email }}" disabled>
                            <input type="hidden" name="email" value="{{ @$user->email }}">
                            <input type="hidden" name="company_email" value="{{ @$company->email }}">
                            <input type="hidden" name="plot_id" value="{{ @$plot->id }}">
                            <input type="hidden" name="plot_name" value="{{ @$plot->plot_label }}">
                        </div>
                        <div class="input-area">
                            <input type="date"  name="visit_date" placeholder="Visit Date"  min="{{ date('Y-m-d') }}" value="{{ now()->addDays(7)->format('Y-m-d') }}" required>
                        </div>
                        <div class="input-area">
                            <textarea placeholder="Your Message" name="message"></textarea>
                        </div>

                        <div class="input-area">
                            <a href="{{ route('booking.check-out',$plot->id) }}" class="btn btn-lg" style="background-color:#ee582c;color:#fff">Check Out</a>
{{--                            <button class="theme-btn1" style="background-color:#ee582c;color:#fff" type="submit">--}}
{{--                                <div id="loader" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">--}}
{{--                                    <span class="visually-hidden">Loading...</span>--}}
{{--                                </div>--}}
{{--                                Book Plot--}}
{{--                            </button>--}}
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
  <script>
$(document).ready(function () {
    $('#bookingForm').on('submit', function (e) {
        e.preventDefault();

        // Show loader and disable button
        $('#loader').css('visibility', 'visible');
        $('button[type="submit"]').attr('disabled', true);

        // Get form data
        let fullname = $('input[name="fullname"]').val();
        let phone = $('input[name="phone"]').val();
        let email = $('input[name="email"]').val();
        let message = $('textarea[name="message"]').val();
        let plot_id = $('input[name="plot_id"]').val();
        let user_id = $('input[name="user_id"]').val();
        let company_email = $('input[name="company_email"]').val();
        let plot_name = $('input[name="plot_name"]').val();
        let visit_date = $('input[name="visit_date"]').val();

        // alert(fullname+' - '+phone+' - '+email+' - '+message+' - '+plot_id+' - '+user_id+' - '+company_email+' - '+plot_name)
        // AJAX request to create a booking
        $.ajax({
            // url: 'create_booking',
            url: '{{ route("create_booking") }}',// Ensure this route exists in your routes file
            method: 'POST',
            data: {
                fullname: fullname,
                phone: phone,
                email: email,
                message: message,
                plot_id: plot_id,
                user_id: user_id,
                company_email: company_email,
                plot_name: plot_name,
                visit_date: visit_date,
                _token: $('meta[name="csrf-token"]').attr('content')  // CSRF token
            },

            success: function (response) {
                // alert('success');
                // Hide loader and re-enable button
                $('#loader').css('visibility', 'hidden');
                $('textarea[name="message"]').val('');
                $('input[name="visit_date"]').val('');
                $('button[type="submit"]').attr('disabled', false);

                // Notify user of successful booking
                Lobibox.notify('success', {
                    pauseDelayOnHover: true,
                    size: 'mini',
                    rounded: true,
                    icon: 'bx bx-check-circle',
                    delayIndicator: false,
                    continueDelayOnInactiveTab: false,
                    position: 'top right',
                    msg: 'Plot Booked Successfully! Our Staff will contact you shortly'
                });

            },
            error: function (xhr) {
                // alert(xhr.responseJSON.message);
                // Hide loader and re-enable button
                $('#loader').css('visibility', 'hidden');
                $('button[type="submit"]').attr('disabled', false);

                // Show error message
                let msg = 'Booking failed.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }

                // Notify user of error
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

  <!--===== PROPERTIES AREA ENDS =======-->

  @include('website.footer')
