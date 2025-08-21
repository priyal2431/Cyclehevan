@extends('Admin.master_nav')

@section('title', 'Manage Users')

@section('main_content')

<style>
    body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
    h2 { font-weight: 700; margin-top: 20px; text-align: center; color: #2c3e50; }
    .order-table { background-color: #fff; border-radius: 15px; overflow-x: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 40px; }
    .order-table .table-header { display: flex; justify-content: space-between; align-items: center; padding: 16px; }
    .order-table table { width: 100%; min-width: 800px; border-collapse: collapse; }
    .order-table th, .order-table td { padding: 14px; text-align: center; font-size: 15px; border-bottom: 1px solid #e1e1e1; vertical-align: middle; }
    .order-table th { background: #4e54c8; color: #fff; position: sticky; top: 0; z-index: 1; font-weight: 600; }
    .user-img { height: 60px; width: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd; }
    .btn-sm { font-size: 0.75rem; padding: 4px 10px; margin-left: 3px; border-radius: 6px; }
</style>

<h2>Manage Users</h2>

<div class="order-table mt-3">
    <div class="table-header">
        <div></div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Add User</button>
    </div>

    @if(session('success'))
    <div class="alert alert-success m-3">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Image</th><th>Name</th><th>Email</th>
                <th>Mobile</th><th>User Type</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>
                    <img src="{{ $user->profile_photos ? asset('all_images/'.$user->profile_photos) : asset('all_images/default.png') }}" class="user-img" alt="User">
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->mobile }}</td>
                <td>{{ ucfirst($user->user_type) }}</td>
                <td>
                    <span class="badge bg-{{ $user->is_verified ? 'success' : 'secondary' }}">
                        {{ $user->is_verified ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm editBtn"
                        data-id="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-mobile="{{ $user->mobile }}"
                        data-user_type="{{ $user->user_type }}"
                        data-status="{{ $user->is_verified ? 'Active' : 'Inactive' }}">
                        Edit
                    </button>
                    <form action="{{ route('users.destroy',$user->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete user?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Add User Modal --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                            value="{{ old('mobile') }}">
                        @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">User Type</label>
                        <select name="user_type" class="form-select @error('user_type') is-invalid @enderror">
                            <option value="admin" {{ old('user_type')=='admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('user_type')=='user' ? 'selected' : '' }}>User</option>
                            <option value="manager" {{ old('user_type')=='manager' ? 'selected' : '' }}>Manager</option>
                        </select>
                        @error('user_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="Active" {{ old('status')=='Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status')=='Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="profile_photos"
                            class="form-control @error('profile_photos') is-invalid @enderror">
                        @error('profile_photos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit User Modal --}}
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editUserId" value="{{ old('id') }}">
                    <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="editName"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="editEmail"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" readonly>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" id="editMobile"
                            class="form-control @error('mobile') is-invalid @enderror"
                            value="{{ old('mobile') }}">
                        @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">User Type</label>
                        <select name="user_type" id="editUserType"
                            class="form-select @error('user_type') is-invalid @enderror">
                            <option value="admin" {{ old('user_type')=='admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('user_type')=='user' ? 'selected' : '' }}>User</option>
                            <option value="manager" {{ old('user_type')=='manager' ? 'selected' : '' }}>Manager</option>
                        </select>
                        @error('user_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="status" id="editStatus"
                            class="form-select @error('status') is-invalid @enderror">
                            <option value="Active" {{ old('status')=='Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status')=='Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="profile_photos"
                            class="form-control @error('profile_photos') is-invalid @enderror">
                        @error('profile_photos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Auto reopen Add/Edit User moda l on validation error --}}
@if($errors->any())
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('modal') == 'add')
            new bootstrap.Modal(document.getElementById('addUserModal')).show();
        @elseif(session('modal') == 'edit')
            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        @endif
    });
</script>
@endif

<script>
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            document.getElementById('editUserId').value = id;
            document.getElementById('editName').value = this.dataset.name;
            document.getElementById('editEmail').value = this.dataset.email;
            document.getElementById('editMobile').value = this.dataset.mobile;
            document.getElementById('editUserType').value = this.dataset.user_type;
            document.getElementById('editStatus').value = this.dataset.status;
            document.getElementById('editForm').action = "/admin/users/update/" + id;
            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        });
    });
</script>

@endsection
