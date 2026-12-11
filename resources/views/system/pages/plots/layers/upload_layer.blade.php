@include('system.pages.staff_header')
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
                    <h6>Upload Map Layer (KML/KMZ) <a href="javascript:;" onclick="history.back()" class="btn btn-sm btn-secondary bx-pull-right"><i class="bx bx-arrow-back me-2"></i>Back </a> </h6>
                </div>
                <div class="card-body">
                    <div class="container py-4">
                        <div id="alert-success" class="alert alert-success d-none"></div>
                        <div id="alert-error" class="alert alert-danger d-none"></div>

                        <form id="layer-upload-form" enctype="multipart/form-data" onsubmit="return false;">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Select Area</label>
                                <select id="area_id" name="area_id" class="form-select" required>
                                    <option value="">-- choose area --</option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Layer Type</label>
                                <select id="layer_type" name="layer_type" class="form-select" required>
                                    <option value="">-- select type --</option>
                                    <option value="road">Road / Boundary (Black Fill)</option>
                                    <option value="centerline">Center Line (White)</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="form-text">
                                    This determines the default color and style.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Layer Name (optional)</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Main Road Layer">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">KML / KMZ File</label>
                                <input type="file" id="kml_file" name="kml_file" class="form-control" accept=".kml,.kmz" required>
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
                                <span class="label">Upload & Save Layer</span>
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>
        @section('scripts')
            <script>
                (function() {
                    const form = document.getElementById('layer-upload-form');
                    const btn = document.getElementById('btn-upload');
                    const spinner = btn.querySelector('.spinner-border');
                    const progressContainer = document.getElementById('progress-container');
                    const progressBar = document.getElementById('progress-bar');
                    const progressText = document.getElementById('progress-text');
                    const progressLabel = document.getElementById('progress-label');
                    const alertSuccess = document.getElementById('alert-success');
                    const alertError = document.getElementById('alert-error');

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

                        const fd = new FormData(form);
                        if (!fd.get('kml_file') || !fd.get('area_id') || !fd.get('layer_type')) {
                            alertError.textContent = 'Please select area, layer type, and KML file.';
                            alertError.classList.remove('d-none');
                            return;
                        }

                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', "{{ route('layers.upload') }}", true);
                        xhr.setRequestHeader('Accept', 'application/json');

                        xhr.upload.onprogress = function(ev) {
                            if (!ev.lengthComputable) return;
                            const pct = Math.round((ev.loaded / ev.total) * 100);
                            progressContainer.classList.remove('d-none');
                            progressBar.style.width = pct + '%';
                            progressText.textContent = pct + '%';
                            progressBar.classList.remove('bg-danger','bg-success');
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

                        xhr.onload = function() {
                            setBusy(false);
                            let res = {};
                            try { res = JSON.parse(xhr.responseText || '{}'); } catch(e) {}
                            if (xhr.status >= 200 && xhr.status < 300 && res.ok) {
                                progressBar.classList.add('bg-success');
                                progressLabel.textContent = 'Upload complete';
                                alertSuccess.textContent = res.message || 'Layer saved successfully.';
                                alertSuccess.classList.remove('d-none');
                                form.reset();
                                setTimeout(() => {
                                    location.reload();
                                }, 1200);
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
@endsection
@include('system.pages.all_footer')

