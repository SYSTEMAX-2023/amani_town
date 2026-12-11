<!--end page-wrapper-->
		<!--start overlay-->
		<div class="overlay toggle-btn-mobile"></div>
		<!--end overlay-->
		<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
		<!--footer -->
		<div class="footer">
			<p class="mb-0"> {{ @$company->company_name }} @ {{ date('Y') }}  | Developed By : <a href="https://privatech.co.tz/" target="_blank">Privatech Solutions</a>
			</p>
		</div>
		<!-- end footer -->
	</div>
	<!--start switcher-->
	<div class="switcher-body" hidden>
		<button class="btn btn-primary btn-switcher shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling"><i class="bx bx-cog bx-spin"></i></button>
		<div class="offcanvas offcanvas-end shadow border-start-0 p-2" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasScrolling">
		  <div class="offcanvas-header border-bottom">
			<h5 class="offcanvas-title" id="offcanvasScrollingLabel">Theme Customizer</h5>
			<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
		  </div>
		  <div class="offcanvas-body">
			<h6 class="mb-0">Theme Variation</h6>
			<hr>
			<div class="form-check form-check-inline">
			  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="lightmode" value="option1" checked>
			  <label class="form-check-label" for="lightmode">Light</label>
			</div>
			<hr>
			<div class="form-check form-check-inline">
			  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="darkmode" value="option2">
			  <label class="form-check-label" for="darkmode">Dark</label>
			</div>
			<hr>
			<div class="form-check form-check-inline">
				<input class="form-check-input" type="radio" name="inlineRadioOptions" id="darksidebar" value="option3">
				<label class="form-check-label" for="darksidebar">Semi Dark</label>
			  </div>
			  <hr>
			 <div class="form-check form-check-inline">
				<input class="form-check-input" type="radio" name="inlineRadioOptions" id="ColorLessIcons" value="option3">
				<label class="form-check-label" for="ColorLessIcons">Color Less Icons</label>
			  </div>
		  </div>
		</div>
	   </div>
	   <!--end switcher-->
	<!-- JavaScript -->
	<!-- Bootstrap JS -->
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

	<!--Data Tables js-->
	<script src="{{ asset('assets2/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
	<script>
		$(document).ready(function () {
			//Default data table
			$('#example').DataTable({
                lengthChange: true,
                lengthMenu: [[10, 50, 100, -1], [10, 50, 100, "All"]],
            });
			$('#data-table').DataTable();
			$('#example3').DataTable();
			$('#plots-table').DataTable({
                lengthChange: true,
                lengthMenu: [[50, 100, 200, 400, 500, 1000, -1], [50, 100, 200, 400, 500, 1000, "All"]],
            });
			$('#contracts-table').DataTable();
			$('#kins-table').DataTable();
			$('#attachments-table').DataTable();
			var table = $('#example2').DataTable({
				lengthChange: false,
				buttons: ['copy', 'excel', 'pdf', 'print', 'colvis']
			});
			table.buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');
		});
	</script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const previewModal = document.getElementById('termPreviewModal');
        const previewBody = document.getElementById('termPreviewModalBody');

        // When a 'Preview' link opens the modal, Bootstrap sets relatedTarget on the event
        previewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const termId = button.getAttribute('data-bs-id');
            //alert(termId); return;
            if (!termId) {
                previewBody.innerHTML = '<div class="p-4 text-danger">No file specified.</div>';
                return;
            }

            // show spinner / loading
            previewBody.innerHTML = '<div class="text-center py-6">Loading preview…</div>';

            // fetch preview HTML
            const url = "{{ url('terms/preview') }}/" + encodeURIComponent(termId);

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                credentials: 'same-origin'
            })
                .then(function (res) {
                    if (!res.ok) throw new Error('Could not load preview: ' + res.status);
                    return res.text();
                })
                .then(function (html) {
                    previewBody.innerHTML = html;
                    const previewLabel  = document.getElementById('previewLabel');
                    const termName  = document.getElementById('termName').innerHTML ?? '[Document]';
                    previewLabel.innerHTML = `${termName}`;
                })
                .catch(function (err) {
                    console.error(err);
                    previewBody.innerHTML = '<div class="p-4 text-danger">Preview failed: ' + (err.message || 'Unknown') + '</div>';
                });
        });

        // Clear modal body when hidden (optional)
        previewModal.addEventListener('hidden.bs.modal', function () {
            previewBody.innerHTML = '';
        });
    });
</script>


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

    @if (session('error'))
        notifyError('{{ session('error') }}')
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

    function round_error_noti2(message) {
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

    function refreshingDashboard(){
        return `<div class="main-item">
                      <div class="static-background">
                        <div class="background-masker btn-divide-left"></div>
                      </div>

                      <div class="animated-background">
                        <div class="background-masker btn-divide-left"></div>
                      </div>
        <!--              <div class="css-dom"></div>-->
                </div>`;
    }
	</script>
@yield('scripts')
</body>

</html>
