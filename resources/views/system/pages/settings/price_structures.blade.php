@include('system.pages.staff_header')
<style>
    /* Set the size of the map */
    #map {
        height: 100%;
        width: 100%;
    }
</style>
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

            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                        <h6>Set prices for application fee, and Square Meter (SQM) price</h6>
                    </div>
                    <form method="post" class="priceForm">
                        <div class="row g-2 mb-2">
                            <div class="col-md-12 p-2 shadow-sm rounded border border-1">
                                <label for="applicationFee" class="form-label">Application Fee</label>
                                <input type="number" class="form-control" name="application_fee" id="applicationFee" value="{{ optional($prices)->application_fee ?: 0 }}" placeholder="Application fee" min="1" step="0.01" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-12 p-2 shadow-sm rounded border border-1">
                                <label for="sqmPrice" class="form-label">Square Meter (SQM) Price</label>
                                <input type="number" class="form-control" name="price_per_sqm" id="sqmPrice" value="{{ optional($prices)->price_per_sqm ?: 0 }}" placeholder="SQM price" min="1" step="0.01" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-12 p-2 shadow-sm rounded border border-1">
                                <label for="currency" class="form-label">Currency [default TZS]</label>
                                <select class="form-control" name="currency" id="currency">
                                    <option value="TZS" selected>Tanzanian Shilling</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bx bx-save"></i> Save Prices
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!--end page-content-wrapper-->

            @section('scripts')
                <script>
                    $('.priceForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        //alert(formData); return
                        $.blockUI({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/price-structure/add',
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: formData,
                            success : function (response) {
                                if(response.status === 'success'){
                                    notifySuccess(response.message)
                                    window.location.reload();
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
