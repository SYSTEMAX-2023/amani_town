@include('website.header')

  <!--===== HERO AREA STARTS =======-->
  <div class="hero-inner-section-area-sidebar">
    <img src="public/assets/img/all-images/hero/hero-img1.png" alt="housebox" class="hero-img1">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="hero-header-area text-center">
            <a href="index.html">Home <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
              </svg> Listing <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
              </svg> Contact Us </a>
            <div class="space24"></div>
            <h1>Contact Us </h1>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== HERO AREA ENDS =======-->

  <!--===== CONTACT AREA STARTS =======-->
  <div class="contact-inner-section sp1">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="heading1">
            <h5>Contact Us</h5>
            <div class="space32"></div>
            <h2>Let’s Start the Conversation</h2>
            <div class="space24"></div>
            <p>Genenter, we value communication and are here to assist with all your plot needs. Our dedicated team is ready to provide guidance and support. Reach out to us via phone, email, or visit our office!</p>
            <div class="space40"></div>
            <div class="number-address-area">
              <div class="phone-number">
                <div class="img1">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M21 16.42V19.9561C21 20.4811 20.5941 20.9167 20.0705 20.9537C19.6331 20.9846 19.2763 21 19 21C10.1634 21 3 13.8366 3 5C3 4.72371 3.01545 4.36687 3.04635 3.9295C3.08337 3.40588 3.51894 3 4.04386 3H7.5801C7.83678 3 8.05176 3.19442 8.07753 3.4498C8.10067 3.67907 8.12218 3.86314 8.14207 4.00202C8.34435 5.41472 8.75753 6.75936 9.3487 8.00303C9.44359 8.20265 9.38171 8.44159 9.20185 8.57006L7.04355 10.1118C8.35752 13.1811 10.8189 15.6425 13.8882 16.9565L15.4271 14.8019C15.5572 14.6199 15.799 14.5573 16.001 14.6532C17.2446 15.2439 18.5891 15.6566 20.0016 15.8584C20.1396 15.8782 20.3225 15.8995 20.5502 15.9225C20.8056 15.9483 21 16.1633 21 16.42Z"></path>
                  </svg>
                </div>
                <div class="content">
                  <p>Phone Number</p>
                  <a href="tel:{{ @$company->phone_one }}">{{ @$company->phone_one }}</a>
                </div>
              </div>

              <div class="phone-number m-0">
                <div class="img1">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM12.0606 11.6829L5.64722 6.2377L4.35278 7.7623L12.0731 14.3171L19.6544 7.75616L18.3456 6.24384L12.0606 11.6829Z"></path>
                  </svg>
                </div>
                <div class="content">
                  <p>Email Address</p>
                  <a href="mailto:{{ @$company->email }}">{{ @$company->email }}</a>
                </div>
              </div>
            </div>
            <div class="space32"></div>
            <div class="number-address-area2">
              <div class="phone-number">
                <div class="img1">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18.364 17.364L12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364ZM12 15C14.2091 15 16 13.2091 16 11C16 8.79086 14.2091 7 12 7C9.79086 7 8 8.79086 8 11C8 13.2091 9.79086 15 12 15ZM12 13C10.8954 13 10 12.1046 10 11C10 9.89543 10.8954 9 12 9C13.1046 9 14 9.89543 14 11C14 12.1046 13.1046 13 12 13Z"></path>
                  </svg>
                </div>
                <div class="content">
                  <a href="#">{{ @$company->address }}</a>
                </div>
              </div>

              <div class="phone-number">
                <!-- <a href="https://www.google.com/maps/@24.0098057,88.9892437,15z?entry=ttu" class="map" target="_blank">View Our Map</a> -->
              </div>
            </div>
            <div class="space40"></div>
            <div class="social">
              <ul>
                  @if($socials = socialLinks())
                      @foreach($socials as $social)
                          @if($social->slug === 'instagram')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-instagram"></i></a></li>
                          @endif
                          @if($social->slug === 'facebook')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-facebook-f"></i></a></li>
                          @endif
                          @if($social->slug === 'youtube')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-youtube"></i></a></li>
                          @endif
                          @if($social->slug === 'google')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-google-plus"></i></a></li>
                          @endif
                          @if($social->slug === 'linkedin')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                          @endif
                          @if($social->slug === 'thread')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-threads"></i></a></li>
                          @endif
                          @if($social->slug === 'x')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-twitter"></i></a></li>
                          @endif
                          @if($social->slug === 'tiktok')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-tiktok"></i></a></li>
                          @endif
                          @if($social->slug === 'whatsapp')
                              <li><a href="{{ $social->link ?? '#' }}"><i class="fa-brands fa-whatsapp"></i></a></li>
                          @endif
                      @endforeach
                  @endif
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-1"></div>
        <div class="col-lg-5">
          <div class="contact-form-area">
              <form class="row g-3" id="contactUsForm">
                        @csrf
                 <meta name="csrf-token" content="{{ csrf_token() }}">
            <h4>Get In Touch</h4>
            <div class="row">

              <div class="col-lg-12">
                <div class="input-area">
                  <input type="text" name="firstname" placeholder="First Name" required>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="input-area">
                  <input type="text" name="lastname" placeholder="Last Name" required>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="input-area">
                  <input type="email" name="email" placeholder="Email Address" required>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="input-area">
                  <input type="number" name="phone" placeholder="Phone Number" required>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="input-area">
                  <textarea placeholder="Your Message" name="message"></textarea>
                  <input type="hidden" name="company_email" value="{{ @$company->email }}" required>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="input-area">
                  <button type="submit" class="theme-btn1">
                       <div id="loader" class="spinner-border spinner-border-sm" role="status" style="visibility:hidden">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                  Send Now <span class="arrow1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                      </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                      </svg></span></button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mapouter">
    <div class="gmap_canvas">

    <iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15955.39236484101!2d39.26059605!3d-6.7923544!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4c9f8b1d7f9d%3A0x6ac7e8d9b2cdcc50!2sDar%20es%20Salaam%2C%20Tanzania!5e0!3m2!1sen!2stz!4v1713356812345!5m2!1sen!2stz"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>




      <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d4506257.120552435!2d88.67021924228865!3d21.954385721237916!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1704088968016!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
    </div>
  </div>
  <!--===== CONTACT AREA ENDS =======-->


  <!--===== CTA AREA STARTS =======-->

  <!--===== CTA AREA ENDS =======-->

   <script>
$(document).ready(function () {
    $('#contactUsForm').on('submit', function (e) {
        e.preventDefault();

        // Show loader and disable button
        $('#loader').css('visibility', 'visible');
        $('button[type="submit"]').attr('disabled', true);

        // Get form data
        let firstname = $('input[name="firstname"]').val();
        let lastname = $('input[name="lastname"]').val();
        let phone = $('input[name="phone"]').val();
        let email = $('input[name="email"]').val();
        let message = $('textarea[name="message"]').val();
        let company_email = $('input[name="company_email"]').val();


        // alert(fullname+' - '+phone+' - '+email+' - '+message+' - '+plot_id+' - '+user_id+' - '+company_email+' - '+plot_name)
        // AJAX request to create a booking
        $.ajax({
            // url: 'create_booking',
            url: '{{ route("contact_us_request") }}',// Ensure this route exists in your routes file
            method: 'POST',
            data: {
                firstname: firstname,
                lastname: lastname,
                phone: phone,
                email: email,
                message: message,
                company_email: company_email,
                _token: $('meta[name="csrf-token"]').attr('content')  // CSRF token
            },

            success: function (response) {
                // alert('success');
                // Hide loader and re-enable button
                $('#loader').css('visibility', 'hidden');
                $('textarea[name="message"]').val('');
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
                    msg: 'Message Sent Successfully! Our Staff will contact you shortly'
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




  @include('website.footer')
