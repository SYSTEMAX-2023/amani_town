@include('website.header')

  <!--===== HERO AREA STARTS =======-->
  <div class="hero-inner-section-area-sidebar">
    <img src="{{ asset('public/assets/img/all-images/hero/hero-img1.png') }}" alt="housebox" class="hero-img1">
    <div class="container"> 
      <div class="row">
        <div class="col-lg-12">
          <div class="hero-header-area text-center">
            <a href="index.html">Home <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
              </svg> Blog Post Details</a>
            <div class="space24"></div>
            <h1>Blog Post Details</h1>
          </div>
        </div> 
      </div>
    </div>
  </div>
  <!--===== HERO AREA ENDS =======-->

  <!--===== BLOG AREA STARTS =======-->
  <div class="blog-inner-section sp1">
    <div class="container">
      <div class="row">
       
        <div class="col-lg-12">
          <div class="space40 d-lg-none d-block"></div>
          <div class="row">
            <div class="col-lg-12">
              <div class="blog-post-details-area heading1">
                <div class="img1">
                  <img src="{{ '/public'.Storage::url(@$news->featured_image) }}" alt="housebox">
                </div>
                <div class="space32"></div>
                <ul class="list-author">
                  <!-- <li><a href="#">#BestTechSolution</a></li>
                  <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="21" viewBox="0 0 16 21" fill="none">
                        <path d="M7.08317 12.8894V18.3327H8.9165V12.8894C12.5339 13.3405 15.3332 16.4264 15.3332 20.166H0.666504C0.666504 16.4264 3.46572 13.3405 7.08317 12.8894ZM7.99984 11.916C4.96109 11.916 2.49984 9.45477 2.49984 6.41602C2.49984 3.37727 4.96109 0.916016 7.99984 0.916016C11.0386 0.916016 13.4998 3.37727 13.4998 6.41602C13.4998 9.45477 11.0386 11.916 7.99984 11.916Z" fill="#030E0F" />
                      </svg> By Alex Roy <span> | </span></a></li> -->
                  <li><a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M1.6665 9.16732H18.3332V16.6673C18.3332 17.1276 17.9601 17.5007 17.4998 17.5007H2.49984C2.0396 17.5007 1.6665 17.1276 1.6665 16.6673V9.16732ZM14.1665 2.50065H17.4998C17.9601 2.50065 18.3332 2.87375 18.3332 3.33398V7.50065H1.6665V3.33398C1.6665 2.87375 2.0396 2.50065 2.49984 2.50065H5.83317V0.833984H7.49984V2.50065H12.4998V0.833984H14.1665V2.50065Z" fill="#030E0F" />
                      </svg>  {{ date('d-M-Y',strtotime($news->created_at))}}</a></li>
                </ul>
                <div class="space20"></div>
                <h2>{{ $news->title}}</h2>
                <div class="space18"></div>
                {!! $news->description !!}
                

 

               
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

 
  <!--===== BLOG AREA ENDS =======-->

  @include('website.footer')