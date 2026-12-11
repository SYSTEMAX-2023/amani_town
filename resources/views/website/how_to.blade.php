@include('website.header')
<style>
    .video-container {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 */
        height: 0;
        overflow: hidden;
        max-width: 100%;
    }
    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>
<!--===== HERO AREA STARTS =======-->
<div class="hero-inner-section-area">
    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d4506257.120552435!2d88.67021924228865!3d21.954385721237916!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1704088968016!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->

    <img src="{{ asset('assets/img/all-images/hero/hero-img1.png') }}" alt="housebox" class="hero-img1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="hero-header-area text-center">
                    <a href="{{ route('home') }}">Home
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
                        </svg> How To Book Plots </a>
                    {{--            <div class="space24"></div>--}}
                    {{--            <h1>Find Top Map Grid</h1>--}}
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== HERO AREA ENDS =======-->

<!--===== PROPERTIES AREA STARTS =======-->
<div class="property-inner-section-find sp1">
    <div class="container">
        <h4>1. How to book plots</h4>
        <div class="video-container">
            <iframe
                src="https://www.youtube.com/embed/ZCmXUgB_IXY"
                frameborder="0"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</div>
<div class="property-inner-section-find sp1">
    <div class="container">
        <h4>2. Directions to our ‘Amani Town Project, Makurunge, Bagamoyo’.</h4>
        <div class="video-container">
            <iframe
                src="https://www.youtube.com/embed/m2S-CSqYx6s"
                frameborder="0"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</div>
<div class="property-inner-section-find sp1">
    <div class="container">
        <h4>3. Profits granted to our customer after buying a plot</h4>
        <div class="video-container">
            <iframe
                src="https://www.youtube.com/embed/_c_BOSukimM"
                frameborder="0"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</div>
<!--===== PROPERTIES AREA ENDS =======-->

@section('scripts')
@endsection
@include('website.footer')
