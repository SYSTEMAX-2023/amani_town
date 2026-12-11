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
                            <li class="breadcrumb-item active" aria-current="page"> Price Structure </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <form method="post" class="appFeeForm">
                <div class="card">
                    <div class="card-header"><h6><span class="badge bg-secondary p-2 rounded shadow-sm"><small class="fw-semibold">STEP 1</small></span> Set your application fee</h6></div>
                    <div class="card-body">
                        <div class="row g-2 mb-2">
                            <div class="col-md-12 p-2 shadow-sm rounded border border-1">
                                <label for="applicationFee" class="form-label">Application Fee Amount [TZS]</label>
                                <input type="number" class="form-control" name="amount" id="applicationFee" value="{{ optional($applicationFee)->amount ?: 0 }}" placeholder="Application fee" min="1" step="0.01" required>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        @canPerm('pricing-structure.update|pricing-structure.create')
                        <button type="submit" class="btn btn-success">
                            <i class="bx bx-save"></i> Save Application Fee
                        </button>
                        @endcanPerm
                    </div>
                </div>
            </form>

            <form method="post" class="categoryPricesForm">
                <div class="card">
                    <div class="card-header">
                        <h6><span class="badge bg-secondary p-2 rounded shadow-sm"><small class="fw-semibold">STEP 2</small></span> Set Square meter (Sqm) price per each category (Land use)
                            <select name="area" class="form-select-sm bx-pull-right" id="plotArea" required>
                                <option value="" selected disabled>-- select area --</option>
                                @if($plotAreas->count())
                                    @foreach($plotAreas as $area)
                                        <option value="{{ $area->id }}">{{ $area->name }} ({{ $area->address }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </h6>
                    </div>
                    <div class="card-body pricing_filters">

                    </div>
                </div>
            </form>

            <!--end page-content-wrapper-->

            @section('scripts')
                <script>
                    $('#plotArea').on('change', function () {
                        let areaId = $(this).val();
                        let cardBody = $('.pricing_filters');
                        if (areaId){
                            cardBody.html(refreshingDashboard());
                            cardBody.load(`/settings/area/${areaId}/fetch-prices`)
                        }
                        else{
                            cardBody.html('');
                        }
                    })

                    $('.appFeeForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        //alert(formData); return
                        $.blockUI({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/app-fee/store',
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
