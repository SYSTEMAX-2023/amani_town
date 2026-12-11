@include('system.header')
<br><br><br><br><br><br>
<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <div class="card radius-15">
            <div class="card-header">
                <h6>CREATE ACCOUNT TO MANAGE BOOKINGS
                    <small class="bx-pull-right">Already have account? <a href="{{ route('login') }}">Login</a> </small>
                </h6>
            </div>
            <div class="card-body">
                <div class="p-4 border rounded">
                    <form class="row g-3"  id="registerForm">
                        <div class="row g-2"><h6 class="text-uppercase">1. Applicant Details</h6></div>
                        <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                            <div class="col-md-6">
                                <label for="fname" class="form-label">First Name <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="fname" name="fname" placeholder="Enter first name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lname" class="form-label">Last Name <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter last name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="user_email" class="form-label">Email <sup class="text-danger">**</sup></label>
                                <input type="email" class="form-control" id="user_email"  name="email" placeholder="Enter email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter phone number" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nin" class="form-label">NIN (NIDA) <sup class="text-danger">**</sup></label>
                                <input type="number" class="form-control" id="nin" name="nin" placeholder="National Identification Number" required>
                            </div>
                            <div class="col-md-6">
                                <label for="attachment" class="form-label">ID Attachment:</label>
                                <input type="file" class="form-control" id="attachment" name="id_attachment" accept=".png, .jpg, .jpeg, .pdf, .svg">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="Enter physical address" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="region" class="form-label">Region <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="region" name="region" placeholder="Enter region" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="district" class="form-label">District <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="district" name="district" placeholder="Enter district" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="ward" class="form-label">Ward <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="ward" name="ward" placeholder="Enter ward" required>
                            </div>
{{--                            <div class="col-md-6 mb-2">--}}
{{--                                <label for="region" class="form-label">Region:</label>--}}
{{--                                <select class="form-control" id="region" name="region" required>--}}
{{--                                    <option value="">-- Select region --</option>--}}
{{--                                    @if($regions->count())--}}
{{--                                        @foreach($regions as $region)--}}
{{--                                            <option value="{{ $region->id }}">{{ $region->region_name }}</option>--}}
{{--                                        @endforeach--}}
{{--                                    @endif--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6 mb-2">--}}
{{--                                <label for="district" class="form-label">District:</label>--}}
{{--                                <select class="form-control" id="district" name="district" required>--}}

{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6 mb-2">--}}
{{--                                <label for="ward" class="form-label">Ward:</label>--}}
{{--                                <select class="form-control" id="ward" name="ward" required>--}}

{{--                                </select>--}}
{{--                            </div>--}}
                        </div>
                        <div class="row g-2"><h6 class="text-uppercase">2. Next of kin details</h6></div>
                        <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                            <h6 class="text-uppercase">First next of kin</h6>
                            <div class="col-md-6">
                                <label for="nok_name" class="form-label">Full Name <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="nok_name" name="nok_name" placeholder="Next of kin name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nok_relation" class="form-label">Relation <sup class="text-danger">**</sup></label>
                                <select class="form-control" id="nok_relation" name="nok_relation" required>
                                    <option value="" selected>-- select option --</option>
                                    <option value="Father">Father</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Guardian">Guardian</option>
                                    <option value="Sibling">Sibling</option>
                                    <option value="Relative">Relative</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="nok_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="nok_email"  name="nok_email" placeholder="Next of kin email">
                            </div>
                            <div class="col-md-6">
                                <label for="nok_phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                <input type="tel" class="form-control" id="nok_phone" name="nok_phone" placeholder="Next of kin phone" required>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="nok_address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="nok_address" name="nok_address" placeholder="Next of kin address" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                            <h6 class="text-uppercase">Second next of kin</h6>
                            <div class="col-md-6">
                                <label for="nok2_name" class="form-label">Full Name <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="nok2_name" name="nok2_name" placeholder="Next of kin name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nok2_relation" class="form-label">Relation <sup class="text-danger">**</sup></label>
                                <select class="form-control" id="nok2_relation" name="nok2_relation" required>
                                    <option value="" selected>-- select option --</option>
                                    <option value="Father">Father</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Guardian">Guardian</option>
                                    <option value="Sibling">Sibling</option>
                                    <option value="Relative">Relative</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="nok2_email" class="form-label">Email:</label>
                                <input type="email" class="form-control" id="nok2_email"  name="nok2_email" placeholder="Next of kin email">
                            </div>
                            <div class="col-md-6">
                                <label for="nok2_phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                <input type="tel" class="form-control" id="nok2_phone" name="nok2_phone" placeholder="Next of kin phone" required>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="nok2_address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                <input type="text" class="form-control" id="nok2_address" name="nok2_address" placeholder="Next of kin address" required>
                            </div>
                        </div>
                        {{--                    <div class="col-md-12">--}}
                        {{--                        <div class="form-check form-switch">--}}
                        {{--                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" required>--}}
                        {{--                            <label class="form-check-label" for="flexSwitchCheckChecked">I read and agree to Terms &amp; Conditions</label>--}}
                        {{--                        </div>--}}
                        {{--                    </div>--}}

                        <div class="col-4">
                            <button class="btn btn-success" type="submit"  style="width:100%">
                                <div id="loader_register" class=" spinner-border spinner-border-sm" role="status" style="visibility:hidden"> <span class="visually-hidden">Loading...</span>
                                </div> Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@section('scripts')
    <script>
        $(document).ready(function () {
            const $region   = $('#region');
            const $district = $('#district');
            const $ward     = $('#ward');

            const ROUTE_REGIONS   = '/regions';
            const ROUTE_DISTRICTS = (regionId)   => `/region/${regionId}/districts`;
            const ROUTE_WARDS     = (districtCode) => `/district/${districtCode}/wards`;

            // helper
            function resetSelect($el, placeholder){
                $el.empty().append(new Option(placeholder, '— Select Options —'));
            }

            // Load Regions on page load
            // $.getJSON(ROUTE_REGIONS, function(res){
            //     if(res.status === 'success'){
            //         resetSelect($region, '— Select Region —');
            //         res.data.map(region => {
            //             $region.append(`<option value="${region.id}">${region.region_name}</option>`);
            //         });
            //     }
            // });

            // On Region change -> load Districts
            $region.on('change', function(){
                const regionId = $(this).val();
                //alert('region change' + regionId); return
                resetSelect($district, '— Select District —');
                resetSelect($ward, '— Select Ward —');

                if(!regionId) return;

                $.getJSON(ROUTE_DISTRICTS(regionId), function(res){
                    if(res.status === 'success'){
                        resetSelect($district, '— Select District —');
                        $.each(res.data, function(_, district){
                            // NOTE: use district_code as value if wards API expects district_code
                            $district.append(new Option(district.district_name, district.district_code));
                        });
                    }
                });
            });

            // On District change -> load Wards
            $district.on('change', function(){
                const districtCode = $(this).val();
                resetSelect($ward, '— Select Ward —');

                if(!districtCode) return;

                $.getJSON(ROUTE_WARDS(districtCode), function(res){
                    if(res.status === 'success'){
                        resetSelect($ward, '— Select Ward —');
                        $.each(res.data, function(_, ward){
                            $ward.append(new Option(ward.ward_name, ward.id));
                        });
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#registerForm').on('submit', function (e) {
                e.preventDefault();
                //const form = $(this);
                let formData = new FormData(this);
                //alert(formData); return
                $.blockUI({ message: loadingUI() })
                $.ajax({
                    url: 'user_registration',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function (response) {
                        notifySuccess(response.message)

                        setTimeout(() => {
                            // if (response.user.user_type === 'staff') {
                            //     window.location.href = '/dashboard';
                            // } else {
                            window.location.href = 'verify_email';
                            // }
                        }, 1000);

                    },
                    error: function (xhr) {
                        notifyError(xhr.responseJSON?.message)
                    },
                    complete: function () {
                        $.unblockUI()
                    }
                });
            });
        });
    </script>
@endsection

@include('system.footer')
