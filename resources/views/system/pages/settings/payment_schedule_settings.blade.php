@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Settings</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> Payment Schedules </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <form method="post" class="paymentScheduleSettingForm">
                <div class="card">
                    <div class="card-header">
                        <h6>Set up your payment schedule based on a specific area
                            <select name="area" class="form-select-sm bx-pull-right" id="plotArea" required>
                                <option value="" selected disabled>-- select area --</option>
                                @if($areas->count())
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}">{{ $area->name }} ({{ $area->address }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </h6>
                    </div>
                    <div class="card-body schedule_filters">

                    </div>
                </div>
            </form>

            <!--end page-content-wrapper-->

            @section('scripts')
                <script>

                    $('#plotArea').on('change', function () {
                        let areaId = $(this).val();
                        let cardBody = $('.schedule_filters');
                        if (areaId){
                            cardBody.html(refreshingDashboard());
                            cardBody.load(`/settings/payment-schedules/area/${areaId}/fetch-schedule_settings`)
                        }
                        else{
                            cardBody.html('');
                        }
                    })

                    $('.paymentScheduleSettingForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        //alert(formData); return
                        $.blockUI({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/payment-schedule/store',
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: formData,
                            success : function (response) {
                                if(response.status === 'success'){
                                    notifySuccess(response.message)
                                    //window.location.reload();
                                }
                            },
                            error: function (hxr) {
                                notifyError(hxr.responseJSON?.message)
                            },
                            complete:function () {
                                $.unblockUI();
                            }
                        })
                    })

                    $('.categoryPricesForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        //alert(formData); return
                        $.blockUI({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/category-price/store',
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: formData,
                            success : function (response) {
                                if(response.status === 'success'){
                                    notifySuccess(response.message)
                                    //window.location.reload();
                                }
                            },
                            error: function (hxr) {
                                notifyError(hxr.responseJSON?.message)
                            },
                            complete:function () {
                                $.unblockUI();
                            }
                        })
                    })
                </script>
@endsection
@include('system.pages.all_footer')
