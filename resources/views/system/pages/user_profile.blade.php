@include('system.pages.staff_header')

<div class="page-wrapper">
<!--page-content-wrapper-->
<div class="page-content-wrapper">
<div class="page-content">
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Setting</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">User Profile</li>
</ol>
</nav>
</div>
<div class="ms-auto">

</div>
</div>
<!--end breadcrumb-->
<div class="row">
<div class="col-xl-12 mx-auto">
<hr>
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user-circle me-1 font-22 text-primary"></i>
</div>
<h5 class="mb-0 text-primary">Profile Details</h5>
</div>
<hr>
<form class="row g-3" action="{{ route('update_profile') }}" method="post" enctype="multipart/form-data">
@csrf
<div class="col-md-12">
<label for="inputFirstName" class="form-label">First Name</label>
<input type="text" class="form-control" name="fname"  value="{{ @$user->fname }}"  required>
</div>

<div class="col-md-12">
<label for="inputFirstName" class="form-label">Last Name</label>
<input type="text" class="form-control" name="lname"  value="{{ @$user->lname }}"  required>
</div>
<div class="col-md-6"> 
<label for="inputLastName" class="form-label"> Phone Number</label>
<input type="number" class="form-control" name="phone"  value="{{ @$user->phone }}" required>
</div>

<div class="col-md-12">
<label for="inputEmail" class="form-label">Email</label>
<input type="email" class="form-control" name="email"  value="{{ @$user->email }}" required>
</div>
<div class="col-md-12">
<label for="inputEmail" class="form-label">Address</label>
<textarea class="form-control" name="address" placeholder="" rows="3" required>{{ @$user->address }}</textarea>
</div>
<div class="col-md-6" hidden>
<label for="inputPassword" class="form-label">Profile Image</label>
<input type="file" class="form-control" name="logo" accept="image/*" id="inputProductLogo"  onchange="previewImage(event)">
</div>
<div class="col-md-6" hidden><br>
<img id="imagePreview" src="{{ Storage::url($company->logo) }}" alt="Image Preview" style="max-width: 30%; height: auto;">
</div>



<div class="col-12">
<div class="form-check">
<input class="form-check-input" type="checkbox" id="gridCheck" required>
<label class="form-check-label" for="gridCheck">Check me out</label>
</div>
</div>
<div class="col-12">
<button type="submit" class="btn btn-primary px-5" >Update Details</button>
</div>
</form>
</div>
</div>

</div>
</div>
<!--end page-content-wrapper-->
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = function() {
            const image = document.getElementById('imagePreview');
            image.src = reader.result;
            image.style.display = 'block'; // Display the image once it's loaded
        }

        if (file) {
            reader.readAsDataURL(file); // Read the image file as a data URL
        }
    }
    
    
    // Function to preview the selected image
    function previewRowImage(event, menuId) {
        const file = event.target.files[0]; // Get the selected file
    
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
    
            reader.onload = function (e) {
                const preview = document.getElementById('imageRowPreview' + menuId); // Select the correct image preview
                preview.src = e.target.result; // Set the image preview to the selected file
            };
    
            reader.readAsDataURL(file); // Trigger the reader.onload function
        } else {
            alert('Please select a valid image file.');
        }
    }

 
</script>



@include('system.pages.all_footer')
