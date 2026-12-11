 <!--===== FOOTER AREA STARTS =======-->

  <div class="footer3-section-area">
    <div class="container card-body">

      <div class=""></div>
      <div class="row">
        <div class="col-lg-12">
          <div class="copyright">
            <p>©Copyright {{  date('Y') }} - Genenter Limited. All Right Reserved</p>

          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== FOOTER AREA ENDS =======-->

  <!--===== JS SCRIPT LINK =======-->
  <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/fontawesome.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/aos.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/counter.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/chart.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/chart-init.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/gsap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/ScrollTrigger.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/Splitetext.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/sidebar.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/swiper-slider.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/magnific-popup.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/mobilemenu.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/owlcarousel.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/nice-select.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/waypoints.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/slick-slider.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/circle-progress.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>


  <script src="{{ asset('assets2/js/bootstrap.bundle.min.js') }}"></script>

	<!--plugins-->
	<script src="{{ asset('assets2/js/jquery.min.js') }}"></script>
	<script src="{{ asset('assets2/plugins/simplebar/js/simplebar.min.js') }}"></script>
	<script src="{{ asset('assets2/plugins/metismenu/js/metisMenu.min.js') }}"></script>
	<script src="{{ asset('assets2/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
	<!-- Vector map JavaScript -->
{{--	<script src="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-world-mill-en.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-in-mill.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-us-aea-en.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-uk-mill-en.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-au-mill.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>--}}
{{--	<script src="{{ asset('assets2/js/index2.js') }}"></script>--}}
	<!-- App JS -->
	<script src="{{ asset('assets2/js/app.js') }}"></script>
    <script src="{{ asset('assets2/js/blockUI.js') }}"></script>
    <script src="{{ asset('assets2/js/sweetalert2.min.js') }}"></script>

      <script>
        @if (session('success'))
            round_success_noti2();
        @endif

        @if (session('warning'))
            round_warning_noti2();
        @endif

        @if (session('danger'))
            round_error_noti2();
        @endif

        function round_success_noti2() {
        Lobibox.notify('success', {
            pauseDelayOnHover: true,
            size: 'mini',
            rounded: true,
            icon: 'bx bx-check-circle',
            delayIndicator: false,
            continueDelayOnInactiveTab: false,
            position: 'top right',
            msg: 'Operation Successfully!'
        });
      }

       function round_warning_noti2() {
            Lobibox.notify('warning', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                icon: 'bx bx-error',
                delayIndicator: false,
                continueDelayOnInactiveTab: false,
                position: 'top right',
                msg: 'Warning!'
            });
        }

        function round_error_noti2() {
            Lobibox.notify('error', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                icon: 'bx bx-x-circle',
                delayIndicator: false,
                continueDelayOnInactiveTab: false,
                position: 'top right',
                msg: 'Sorry Operation Failed!'
            });
        }

        function notifySuccess(message) {
            Lobibox.notify('success', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                icon: 'bx bx-check-circle',
                delayIndicator: false,
                continueDelayOnInactiveTab: false,
                position: 'top right',
                msg: message || 'Successfully!'
            });
        }

        function notifyError(message) {
            Lobibox.notify('error', {
                pauseDelayOnHover: true,
                size: 'mini',
                rounded: true,
                icon: 'bx bx-x-circle',
                delayIndicator: false,
                continueDelayOnInactiveTab: false,
                position: 'top right',
                msg: message || 'Sorry Operation Failed!'
            });
        }

        function loadingUI(){
            return `<div class="d-flex justify-content-center align-items-center">
                      <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                      </div>
                      <span class="ms-1">Just a moment</span>
                    </div>`;
        }
      </script>
 @yield('scripts')
</body>
</html>
