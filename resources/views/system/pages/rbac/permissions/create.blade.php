@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="container">
                <h4 class="mb-3">Create Permission</h4>
                @include('system.pages.rbac.permissions.form', ['permission' => null, 'modules' => $modules])
            </div>
            <!--end page-content-wrapper-->
@include('system.pages.all_footer')
