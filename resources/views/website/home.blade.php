@include('website.header')
<style>
      /* Set the size of the map */
      #map {
        height: 100%;
        width: 100%;
      }
      /* Ensure the body takes up full height */
      body, html {
        height: 100%;
        margin: 0;
      }
    </style>
  <!--===== HERO AREA STARTS =======-->
  <div   class="hero3-section-area" style="background-image: url({{ asset('assets/img/all-images/bg/plot4.png') }}); background-position: center; background-repeat: no-repeat; background-size: cover;">
    <div class="container">
      <div class="row">
        <div class="col-lg-10">
          <div class="hero3-header">
            <h5  style="background-color:white;color:#ee582c !important">Discover Your Ideal Plot Today!</h5>
            <h1><br><span class="" style="color:white !important">Your Trusted Partner in Land Investment</span></h1>
          </div>
        </div>
      </div>
    </div>

    <div class="others-section-area3">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="theme-btn1 open-search-filter-form">
              <p class="open-text">Open Search Form
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z"></path>
                </svg>
              </p>
              <p class="close-text">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M10.5859 12L2.79297 4.20706L4.20718 2.79285L12.0001 10.5857L19.793 2.79285L21.2072 4.20706L13.4143 12L21.2072 19.7928L19.793 21.2071L12.0001 13.4142L4.20718 21.2071L2.79297 19.7928L10.5859 12Z"></path>
                </svg>
                Close
              </p>
            </div>

            <div class="property-tab-section search-filter-form">
              <div class="tab-header">
                <button class="tab-btn active" data-tab="for-sale">For Sale</button>
                <!-- <button class="tab-btn" data-tab="for-rent">For Rent</button> -->
              </div>
            <form action="{{ url('search_plot') }}" method="GET" >
              <div class="tab-content1" id="for-sale">
                <div class="filters">
                <div class="filter-group">
                    <label>Plot Areas</label>
                    <select name="area">
                      <option value="All">All Areas</option>
                      @foreach($area as $data)
                      <option value="{{ $data->id }}">{{ $data->name }}</option>
                      @endforeach

                    </select>
                  </div>
                <div class="filter-group">
                    <label>Plot Categories</label>
                    <select name="category">
                      <option value="All">All Categories</option>
                      @foreach($category as $data)
                      <option value="{{ $data->id }}">{{ $data->name }}</option>
                      @endforeach

                    </select>
                  </div>
                  <div class="filter-group">
                    <label>Plot Labels</label>
                    <select name="label">
                      <option value="All">All Labels</option>
                      @foreach($plots as $data)
                      <option value="{{ $data->id }}">{{ $data->plot_label }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="search-button">
                    <button type="submit" id="search-sale">Search<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z"></path>
                      </svg></button>
                  </div>
                </div>
              </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
    <!--===== OTHERS AREA STARTS =======-->


    <!--===== OTHERS AREA STARTS =======-->

  <!--===== PROPERTIES AREA STARTS =======-->
  <div  class="properties3-section-area sp2"  >
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="property-heading heading2 space-margin60">
            <div class="hedaing1">
              <!-- <h5 data-aos="fade-left" data-aos-duration="800">Featured Plots</h5> -->
              <br>
              <h2 class="text-anime-style-3">Explore Our  Plots</h2>
            </div>
            <div class="btn-area1" data-aos="zoom-in-up" data-aos-duration="1000">
              <a href="{{ route('services') }}" class="theme-btn4">See All Plots <span class="arrow1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                  </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                  </svg></span></a>
            </div>
          </div>
        </div>
      </div>






      <div class="row">
        <div class="col-lg-12" data-aos="fade-up" data-aos-duration="1000">
          <div class="property-feature-slider">
            <div class="col-lg-12 m-auto">
          <!--  <div class="tabs-btn-area space-margin60">-->
          <!--    <div class="nav-wrapper overflow-auto">-->
          <!--        <ul class="nav nav-pills flex-nowrap" id="pills-tab" role="tablist" style="white-space: nowrap;">-->
          <!--            <li class="nav-item" role="presentation">-->
          <!--              <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">-->
          <!--                For Sale-->
          <!--              </button>-->
          <!--            </li>-->
          <!--            @foreach($category as $data)-->
          <!--                <li class="nav-item me-2" role="presentation" style="display: inline-block;">-->
          <!--                    <button class="nav-link" id="tab-{{ $data->id }}-tab" data-bs-toggle="pill" data-bs-target="#tab-{{ $data->id }}" type="button" role="tab" aria-controls="tab-{{ $data->id }}" aria-selected="false">-->
          <!--                        {{ $data->name }}-->
          <!--                    </button>-->
          <!--                </li>-->
          <!--            @endforeach-->
          <!--        </ul>-->
          <!--    </div>-->
          <!--</div>-->

            <div class="card">
                <div class="card-body">
                    <!-- Map container -->
                    <div id="map"></div>
                </div>
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== PROPERTIES AREA ENDS =======-->


    <!--===== ITEMS AREA STARTS =======-->
  <div class="items-section-area sp1" style="background-image: url({{ asset('assets/img/all-images/hero/hero-img1.png') }}); background-position: center; background-repeat: no-repeat; background-size: cover; background-attachment: fixed;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-4">
          <div class="item-header heading1">
            <h5 data-aos="fade-left" data-aos-duration="800">Welcome to </h5>
            <div class="space20"></div>
            <h2 class="text-anime-style-3">Genenter Limited</h2>
            <div class="space16"></div>
            <p data-aos="fade-left" data-aos-duration="900">We are deeply passionate about land.
            Our mission is to simplify and provide you your dream land.</p>
            <div class="space28"></div>
            <div class="btn-area1" data-aos="fade-left" data-aos-duration="1000">
              <a href="{{ route('about_us') }}" class="theme-btn1">Discover More About Us <span class="arrow1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                  </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                  </svg></span></a>
            </div>
          </div>
        </div>
        <div class="col-lg-3"></div>
        <div class="col-lg-4">
          <div class="box-slider">
          @foreach($area as $data)
                      <!-- <option value="{{ $data->id }}">{{ $data->name }}</option> -->

            <div class="item-featured-boxarea">
              <h5><span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                          <path d="M12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364L12 23.7279ZM16.9497 15.9497C19.6834 13.2161 19.6834 8.78392 16.9497 6.05025C14.2161 3.31658 9.78392 3.31658 7.05025 6.05025C4.31658 8.78392 4.31658 13.2161 7.05025 15.9497L12 20.8995L16.9497 15.9497ZM12 13C10.8954 13 10 12.1046 10 11C10 9.89543 10.8954 9 12 9C13.1046 9 14 9.89543 14 11C14 12.1046 13.1046 13 12 13Z"></path>
                        </svg></span> {{ $data->address }}</h5>
              <div class="space20"></div>
              <h2>{{ $data->name }}</h2>
              <div class="space28"></div>
              <h3>Size:{{ $data->size }} sqm</h3>
              <div class="space28"></div>
              <div class="btn-area1"><br><br>
                <!-- <a href="sidebar-grid.html" class="theme-btn1">Schedule Visit <span class="arrow1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                      <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                    </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                      <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                    </svg></span></a> -->
              </div>
            </div>
            @endforeach




          </div>
        </div>
        <div class="col-lg-1">
          <div class="testimonial-arrows">
            <div class="prev-arrow">
              <button><i class="fa-solid fa-angle-up"></i></button>
            </div>
            <div class="next-arrow">
              <button><i class="fa-solid fa-angle-down"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== ITEMS AREA ENDS =======-->


  <!--===== PROPERTY-LOCATION AREA STARTS =======-->
  <div class="property-loaction3-section sp2"  >
    <div class="container">
      <div class="row">
        <div class="col-lg-6 m-auto">
          <div class="heading2 text-center space-margin60">
            <h5 data-aos="fade-left" data-aos-duration="800">Plot  Categories</h5>
            <div class="space20"></div>
            <h2 class="text-anime-style-3">Our Plot  Categories</h2>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="loaction-slider-property owl-carousel">
        @foreach($category as $data)

          <div class="propety-loaction">
            <div class="img1">
              <img src="{{ asset('assets/img/all-images/about/about-img2.jpeg') }}" style="height:220px;width:400px" alt="housebox">
            </div>
            <div class="content-area">
              <a href="#">{{ $data->name }}</a>
              <!-- <h3></h3> -->
            </div>
          </div>
          @endforeach




        </div>
      </div>
    </div>
  </div>
  <!--===== PROPERTY-LOCATION AREA ENDS =======-->


   <div class="containers" style="background-color:#fff !important;" hidden>
               <!--<img src="public/assets/img/all-images/hero/makurunge.jpg" alt="genenter" class="hero-img1">-->

       <div class="row">
        <div class="col-lg-6 m-auto space-margin60">
          <div class="heading2 text-center">
            <!--<h5 data-aos="fade-left" data-aos-duration="800">Plot  Categories</h5>-->
            <div class="space20"></div>
            <h2 class="text-anime-style-3">Plot Area Coverage</h2><br>
          </div>
        </div>
      </div>

      </div>
            <!-- <div class="bg1">-->
            <!--      <div class="space32"></div>-->
            <!--       <div class="map-section">-->




            <!--        <div class="space12"></div>-->
            <!--       <div class="list">-->

            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->
             <!--<div id="map"></div>-->
            <!--  <div class="card">-->
            <!--    <div class="card-body">-->
                    <!-- Map container -->
            <!--        <div id="map"></div>-->
            <!--    </div>-->
            <!--</div>-->



  <!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([-6.470071, 38.797274], 13); // Center on Makurunge, Bagamoyo

    // Satellite view using Esri
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
    }).addTo(map);

    // 🖼️ Image overlay for your layout (update image path and bounds)
    var imageUrl = '{{ asset('assets/img/image1111.png') }}';
    var imageBounds = [[-6.4710, 38.7960], [-6.4690, 38.7980]]; // 🔁 Replace with actual SW and NE lat/lng of image
    L.imageOverlay(imageUrl, imageBounds).addTo(map);

    // 📍 Plot markers from backend data
    @foreach($plots as $plot)
        var popupContent =
            `<div style='display: flex; align-items: flex-start; width: 380px;'>
                <div style='margin-right: 15px;'>
                    <img src='{{ asset('storage/'.$plot->plot_image) }}' alt='Plot Image' style='width: 140px; height: auto;'>
                </div>
                <div>
                    <b>{{ $plot->plot_label }}</b><br>
                    <b>Category:</b> {{ $plot->category_name }}<br>
                    <b>Area: </b>{{ $plot->area }}<br>
                    <b>Size:</b> {{ $plot->size }} m²<br>
                    <b>Length:</b> {{ $plot->length }} m<br>
                    <b>Width:</b> {{ $plot->width }} m<br>
                    <b>Price:</b> Tsh {{ number_format($priceStructure->price_per_sqm * $plot->size, 2) }}<br>
                    <b>Status:</b> {{ strtoupper($plot->status) }}<br><br>
                    @if($plot->status === 'booked' || $plot->status === 'reserved')
                    <a href='javascript:;' class='p-2'>
                        <button class='btn btn-sm btn-warning' disabled><b> Already Booked </b></button>
                    </a>
                    @else
                    <a href='{{ route('booking.check-out', base64_encode($plot->id)) }}'>
                        <button class='btn btn-sm btn-success'><b> BOOK PLOT </b></button>
                    </a>
                    @endif
                </div>
            </div>`;

        L.marker([{{ $plot->plot_latitude }}, {{ $plot->plot_longitude }}])
            .addTo(map)
            .bindPopup(popupContent);
    @endforeach
</script>

  @include('website.footer')
