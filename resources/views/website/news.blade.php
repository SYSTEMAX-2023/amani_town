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
              </svg> Our Blog</a>
            <div class="space24"></div>
            <h1>Our Blog</h1>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== HERO AREA ENDS =======-->

  <!--===== BLOG AREA STARTS =======-->
  <div class="blog-grid-section-area sp1">
    <div class="container">
      <div class="row">
        @foreach($news as $data)
        <div class="col-lg-4 col-md-6">
          <div class="blog-single-boxarea">
            <div class="img1 image-anime">
              <img src="{{ '/public'.Storage::url(@$data->featured_image) }}" alt="housebox">
            </div>
            <div class="content-area">
              <ul><br>
                <li><a href="#"> {{ date('d-M-Y',strtotime($data->created_at))}}</a></li>
                <!-- <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="21" viewBox="0 0 16 21" fill="none">
                      <path d="M7.08317 12.8894V18.3327H8.9165V12.8894C12.5339 13.3405 15.3332 16.4264 15.3332 20.166H0.666504C0.666504 16.4264 3.46572 13.3405 7.08317 12.8894ZM7.99984 11.916C4.96109 11.916 2.49984 9.45477 2.49984 6.41602C2.49984 3.37727 4.96109 0.916016 7.99984 0.916016C11.0386 0.916016 13.4998 3.37727 13.4998 6.41602C13.4998 9.45477 11.0386 11.916 7.99984 11.916Z" fill="#030E0F" />
                    </svg> By Alex Roy</a></li> -->
              </ul>
              <div class="space14"></div>
              <a href="{{ route('news_details', $data->id) }}" class="head">{{ $data->title}}</a>
              <div class="space20"></div>
              <a href="{{ route('news_details', $data->id) }}" class="readmore">learn more <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M13.0508 12.361L7.39395 18.0179L5.97974 16.6037L11.6366 10.9468L6.68684 5.99707H18.0006V17.3108L13.0508 12.361Z"></path>
                </svg></a>
            </div>
          </div>
        </div>
        @endforeach



        <div class="col-lg-12">
          <div class="space30"></div>
          <!-- <div class="pagination-area">
            <nav aria-label="Page navigation example">
              <ul class="pagination">
                <li class="page-item">
                  <a class="page-link" href="#" aria-label="Previous">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M10.8284 12.0007L15.7782 16.9504L14.364 18.3646L8 12.0007L14.364 5.63672L15.7782 7.05093L10.8284 12.0007Z"></path>
                    </svg>
                  </a>
                </li>
                <li class="page-item"><a class="page-link active" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">....</a></li>
                <li class="page-item"><a class="page-link" href="#">12</a></li>
                <li class="page-item">
                  <a class="page-link" href="#" aria-label="Next">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
                    </svg>
                  </a>
                </li>
              </ul>
            </nav>
          </div> -->
        </div>
      </div>
    </div>
  </div>
  <!--===== BLOG AREA ENDS =======-->

  <!--===== CTA AREA STARTS =======-->

  <!--===== CTA AREA ENDS =======-->

  @include('website.footer')