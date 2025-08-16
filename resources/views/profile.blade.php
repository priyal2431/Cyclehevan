@extends('master_view')

@section('title', 'Welcome to CycleHevan')

@section('content')

<style>
  .profile-container {
    display: flex;
    flex-wrap: wrap;
    gap: 2rem;
    padding: 3rem 1rem;
    align-items: flex-start;
  }

  .profile-pic-container {
    position: relative;
    width: 180px;
    margin: auto;
  }

  .profile-pic {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid white;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  }

  input[disabled] {
    background-color: #f8f9fa !important;
    color: #495057;
  }
</style>

<!-- Profile Section -->
<div class="container profile-container">
  <!-- Profile Image -->
  <div class="profile-pic-container text-center">
    <img src="{{ asset('images/undraw_bike-ride_ba0o.svg') }}" alt="Profile" class="profile-pic">
  </div>

  <!-- Profile Info -->
  <div class="flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold mb-0">Profile Details</h3>
      <div>
        <button class="btn btn-secondary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
          <i class="fas fa-key me-1"></i>Change Password
        </button>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
          <i class="fas fa-pen me-1"></i>Edit Profile
        </button>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label"><i class="fas fa-user"></i> Full Name</label>
        <input type="text" class="form-control" value="Shihans Patel" disabled>

        <label class="form-label mt-3"><i class="fas fa-envelope"></i> Email</label>
        <input type="text" class="form-control" value="shihans.patel@example.com" disabled>

        <label class="form-label mt-3"><i class="fas fa-phone"></i> Phone</label>
        <input type="text" class="form-control" value="+91 9876543210" disabled>

        <label class="form-label mt-3"><i class="fas fa-key"></i> Password</label>
        <input type="password" class="form-control" value="********" disabled>
      </div>

      <div class="col-md-6">
        <label class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
        <input type="text" class="form-control" value="123 Park Street, Rajkot" disabled>

        <label class="form-label mt-3"><i class="fas fa-city"></i> City</label>
        <input type="text" class="form-control" value="Rajkot" disabled>

        <label class="form-label mt-3"><i class="fas fa-flag"></i> State</label>
        <input type="text" class="form-control" value="Gujarat" disabled>

        <label class="form-label mt-3"><i class="fas fa-map-pin"></i> PIN Code</label>
        <input type="text" class="form-control" value="360001" disabled>

        <label class="form-label mt-3"><i class="fas fa-venus-mars"></i> Gender</label>
        <input type="text" class="form-control" value="Male" disabled>
      </div>
    </div>
  </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Edit Profile</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('profile_form') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="shihans patel">
              @error('name') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">Email</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="shihans.patel@example.com">
              @error('email') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">Phone</label>
              <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="+91 9876543210">
              @error('phone') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">PIN Code</label>
              <input type="text" name="pin" class="form-control @error('pin') is-invalid @enderror" placeholder="123456">
              @error('pin') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">Gender</label>
              <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
              @error('gender') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="Your address">
              @error('address') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">City</label>
              <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" placeholder="City">
              @error('city') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">State</label>
              <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" placeholder="State">
              @error('state') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror

              <label class="form-label mt-3">Profile picture</label>
              <input type="file" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror">
              @error('profile_picture') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Apply Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Change Password Modal (Static) -->
<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content shadow">
      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title"><i class="fas fa-key me-2"></i>Change Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('profile.change_password') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="currentPassword" class="form-label">Current Password</label>
            <input type="password" id="currentPassword" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password">
            @error('current_password') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="newPassword" class="form-label">New Password</label>
            <input type="password" id="newPassword" name="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="Enter new password">
            @error('new_password') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror
          </div>
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm New Password</label>
            <input type="password" id="confirmPassword" name="confirm_password" class="form-control @error('confirm_password') is-invalid @enderror" placeholder="Re-enter new password">
            @error('confirm_password') <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div> @enderror
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-secondary" type="submit">Change Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

@if ($errors->has('current_password') || $errors->has('new_password') || $errors->has('confirm_password'))
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var passwordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
      passwordModal.show();
    });
  </script>
@elseif (
  $errors->has('name') || $errors->has('email') || $errors->has('phone') ||
  $errors->has('address') || $errors->has('city') || $errors->has('state') ||
  $errors->has('pin') || $errors->has('gender') || $errors->has('password') ||
  $errors->has('profile_picture')
)
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var editModal = new bootstrap.Modal(document.getElementById('editProfileModal'));
      editModal.show();
    });
  </script>
@endif



@endsection
