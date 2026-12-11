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
        {{--            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">--}}
        {{--                <div class="breadcrumb-title pe-3">Plot Area</div>--}}
        {{--                <div class="ps-3">--}}
        {{--                    <nav aria-label="breadcrumb">--}}
        {{--                        <ol class="breadcrumb mb-0 p-0">--}}
        {{--                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>--}}
        {{--                            </li>--}}
        {{--                            <li class="breadcrumb-item active" aria-current="page"> Area Map </li>--}}
        {{--                        </ol>--}}
        {{--                    </nav>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>Import plots to {{ @$plotArea->name }} <a href="javascript:;" onclick="history.back()" class="btn btn-sm btn-secondary bx-pull-right"><i class="bx bx-arrow-back me-2"></i>Back </a> </h6>
                </div>
                <div class="card-body">
                    <div class="container py-4">
                        <div id="alert-success" class="alert alert-success d-none"></div>
                        <div id="alert-error" class="alert alert-danger d-none"></div>

                        <form id="upload-form" enctype="multipart/form-data" onsubmit="return false;">
                            @csrf
                            <input type="hidden" name="area_id" class="area_id" id="area_id" value="{{ @$plotArea->id }}" readonly>
                            <div class="mb-3">
                                <input type="file" id="kml_file" name="kml_file" class="form-control" accept=".kml,.kmz,.xml" required>
                                <div class="form-text">Accepted: .kml, .kmz</div>
                            </div>

                            <div id="progress-container" class="mb-3 d-none">
                                <div class="d-flex justify-content-between">
                                    <small id="progress-label" class="text-muted">Uploading…</small>
                                    <small id="progress-text" class="text-muted">0%</small>
                                </div>
                                <div class="progress" role="progressbar" aria-label="Upload progress" aria-valuemin="0" aria-valuemax="100">
                                    <div id="progress-bar" class="progress-bar" style="width:0%"></div>
                                </div>
                            </div>

                            <button id="btn-upload" class="btn btn-primary">
                                <span class="label">Upload & Import</span>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            </button>
                            {{--            <a href="{{ route('plots.index') }}" class="btn btn-outline-secondary">View Map</a>--}}
                        </form>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>
        <script>
            (function() {
                const fileInput = document.getElementById('kml_file');
                const btn = document.getElementById('btn-upload');
                const spinner = btn.querySelector('.spinner-border');
                const progressContainer = document.getElementById('progress-container');
                const progressBar = document.getElementById('progress-bar');
                const progressText = document.getElementById('progress-text');
                const progressLabel = document.getElementById('progress-label');
                const alertSuccess = document.getElementById('alert-success');
                const alertError = document.getElementById('alert-error');
                const plotArea = document.getElementById('area_id');

                function resetAlerts() {
                    alertSuccess.classList.add('d-none');
                    alertError.classList.add('d-none');
                    alertSuccess.textContent = '';
                    alertError.textContent = '';
                }

                function setBusy(on) {
                    btn.disabled = on;
                    spinner.classList.toggle('d-none', !on);
                }

                btn.addEventListener('click', function() {
                    resetAlerts();
                    if (!fileInput.files.length) {
                        alertError.textContent = 'Please select a KML/KMZ file.';
                        alertError.classList.remove('d-none');
                        return;
                    }

                    //alert(plotArea.value); return;

                    const fd = new FormData();
                    fd.append('_token', '{{ csrf_token() }}');
                    fd.append('area_id', plotArea.value);
                    fd.append('kml_file', fileInput.files[0]);

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', "{{ route('plots.import') }}", true);
                    xhr.setRequestHeader('Accept', 'application/json');

                    xhr.upload.onprogress = function(ev) {
                        if (!ev.lengthComputable) return;
                        const pct = Math.round((ev.loaded / ev.total) * 100);
                        progressContainer.classList.remove('d-none');
                        progressBar.style.width = pct + '%';
                        progressBar.setAttribute('aria-valuenow', pct);
                        progressText.textContent = pct + '%';
                        progressBar.classList.remove('bg-danger','bg-success'); // reset
                        progressLabel.textContent = 'Uploading…';
                    };

                    xhr.onloadstart = function() {
                        setBusy(true);
                        progressContainer.classList.remove('d-none');
                        progressBar.style.width = '0%';
                        progressText.textContent = '0%';
                        progressBar.classList.remove('bg-danger','bg-success');
                        progressLabel.textContent = 'Uploading…';
                    };

                    xhr.onerror = function() {
                        setBusy(false);
                        progressBar.classList.add('bg-danger');
                        progressLabel.textContent = 'Upload failed';
                        alertError.textContent = 'Network error while uploading. Please try again.';
                        alertError.classList.remove('d-none');
                    };

                    xhr.upload.onload = function() {
                        progressLabel.textContent = 'Importing on server…';
                    };

                    xhr.onload = function() {
                        setBusy(false);
                        let res = {};
                        try { res = JSON.parse(xhr.responseText || '{}'); } catch(e) {}
                        if (xhr.status >= 200 && xhr.status < 300 && res.ok) {
                            progressBar.classList.add('bg-success');
                            progressLabel.textContent = 'Upload complete';
                            alertSuccess.textContent = res.message || 'Imported successfully.';
                            alertSuccess.classList.remove('d-none');
                            //setTimeout(() => { window.location.href = res.redirect || "{/{ route('plots.index') }}"; }, 800);
                        } else {
                            const msg = res.message || (res.errors ? Object.values(res.errors).flat().join('\n') : 'Upload failed.');
                            progressBar.classList.add('bg-danger');
                            progressLabel.textContent = 'Upload failed';
                            alertError.textContent = msg;
                            alertError.classList.remove('d-none');
                        }
                    };

                    xhr.send(fd);
                });
            })();
        </script>
@include('system.pages.all_footer')

