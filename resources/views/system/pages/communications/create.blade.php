@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Communication</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> create </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header"><h4 class="mb-3">Compose Bulk Email</h4></div>
                <div class="card-body">
                    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
                    <form method="POST" action="{{ route('communications.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="all_customers" name="all_customers" value="1">
                            <label class="form-check-label" for="all_customers">Send to <strong>All Customers</strong></label>
                            <div class="small text-muted">When enabled, the manual selection is ignored.</div>
                        </div>

                        <div class="mb-3" id="recipients_wrapper">
                            <label class="form-label">Recipients (Customers)</label>
                            <select id="recipient_ids" name="recipient_ids[]" class="form-select" multiple>
                            </select>
                            <small class="text-muted">Search by name/email.</small>
                            @error('recipient_ids') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input name="subject" class="form-control" required maxlength="200" value="{{ old('subject') }}">
                            @error('subject') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="body_html" id="body_html" class="form-control" rows="10" required>{{ old('body_html') }}</textarea>
{{--                            <small class="text-muted">Tip: integrate TinyMCE/Quill for WYSIWYG.</small>--}}
                            @error('body_html') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Attachments</label>
                            <input type="file" name="attachments[]" class="form-control" multiple>
                            <small class="text-muted">Up to 10 files, 10MB each.</small>
                            @error('attachments') <div class="text-danger small">{{ $message }}</div> @enderror
                            @error('attachments.*') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Schedule (optional)</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at') }}">
                        </div>

                        <button class="btn btn-primary">Queue Send</button>
                    </form>
                </div>
            </div>
            <!--end page-content-wrapper-->


@section('scripts')
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const $select = $('#recipient_ids').select2({
                            placeholder: 'Search customers…',
                            ajax: {
                                url: '{{ route('lookup.users') }}',
                                dataType: 'json',
                                delay: 250,
                                data: params => ({ q: params.term }),
                                processResults: data => ({ results: data }),
                                cache: true
                            },
                            width: '100%'
                        });

                        const allSwitch = document.getElementById('all_customers');
                        const wrap = document.getElementById('recipients_wrapper');
                        const toggleRecipients = () => {
                            wrap.style.opacity = allSwitch.checked ? .5 : 1;
                            $('#recipient_ids').prop('disabled', allSwitch.checked);
                        };
                        allSwitch.addEventListener('change', toggleRecipients);
                        toggleRecipients();
                    });
                </script>
@endsection
@include('system.pages.all_footer')
