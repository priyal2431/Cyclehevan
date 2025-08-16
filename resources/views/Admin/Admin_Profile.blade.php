@extends('Admin.master_nav')

@section('title', 'Profile')

<style>
  .circle-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    border: 3px solid #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    display: block;
  }
</style>

@section('main_content')
<div class="container my-5">
  <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
    <div class="row g-0">
      <!-- Left Profile Image -->
      <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-4">
        <div class="text-center">
          <img src="{{ asset('All_images/priyal.jpg') }}" alt="Profile" class="circle-image mb-3">
          <h5 class="mb-0">Priyal Antala</h5>
          <p class="text-muted small">Laravel Developer</p>
        </div>
      </div>

      <div class="col-md-8 p-4">
        <h4 class="mb-4">Profile Information</h4>
        <div class="mb-2"><strong>Email:</strong> priyal@example.com</div>
        <div class="mb-2"><strong>Phone:</strong> 9876543210</div>
        <div class="mb-2"><strong>Bio:</strong> Laravel developer passionate about bikes!</div>

        <button class="btn btn-warning mt-4" data-bs-toggle="offcanvas" data-bs-target="#editProfileCanvas">
          ✏️ Edit Profile
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Offcanvas Edit Form -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editProfileCanvas">
  <div class="offcanvas-header">
    <h5>Edit Profile</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <form id="editForm" novalidate>
      <div class="mb-3 text-center">
        <img id="editPreview" src="{{ asset('All_images/priyal.jpg') }}" class="circle-image mb-2">
        <input type="file" class="form-control" id="profileImage" accept="image/*">
      </div>

      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" id="name" value="Priyal Antala" required>
        <div class="invalid-feedback">Please enter your name.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="email" value="priyal@example.com" required>
        <div class="invalid-feedback">Please enter a valid email.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" class="form-control" id="phone" value="9876543210" pattern="\d{10}" required>
        <div class="invalid-feedback">Enter a 10-digit phone number.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea class="form-control" id="bio" required>Laravel developer passionate about bikes!</textarea>
        <div class="invalid-feedback">Bio is required.</div>
      </div>

      <button type="submit" class="btn btn-success w-100">💾 Save Profile</button>
    </form>
  </div>
</div>

<script>
  // Image preview
  document.getElementById('profileImage').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
      document.getElementById('editPreview').src = URL.createObjectURL(file);
    }
  });

  // Bootstrap form validation
  document.getElementById('editForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    if (form.checkValidity()) {
      alert('✅ Profile updated successfully!');
      bootstrap.Offcanvas.getInstance(document.getElementById('editProfileCanvas')).hide();
    } else {
      form.classList.add('was-validated');
    }
  });
</script>
@endsection
