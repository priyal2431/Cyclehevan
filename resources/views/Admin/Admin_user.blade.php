@extends('Admin.master_nav')

@section('title', 'Manage Users')

@section('main_content')
<style>
    body {
        background-color: #f0f2f5;
        font-family: 'Segoe UI', sans-serif;
    }

    h2 {
        font-weight: 700;
        margin-top: 50px;
        text-align: center;
        color: #2c3e50;
    }

    .order-table {
        background-color: #fff;
        border-radius: 15px;
        overflow-x: auto;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-top: 40px;
    }

    .order-table .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
    }

    .order-table table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .order-table th,
    .order-table td {
        padding: 16px;
        text-align: center;
        font-size: 15px;
        border-bottom: 1px solid #e1e1e1;
    }

    .order-table th {
        background: #4e54c8;
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1;
        font-weight: 600;
    }

    .form-control {
        font-size: 14px;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .btn-sm {
        font-size: 0.75rem;
        padding: 4px 10px;
        margin-left: 5px;
    }

    @media (max-width: 768px) {
        .order-table table {
            min-width: 100%;
        }

        .order-table .table-header {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>

<h2 class="mt-5">Manage Users</h2>
<div class="order-table mt-3">
    <div class="table-header">
        <div></div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Add User</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Role</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><img src="{{ asset('all_images/priyal.jpg') }}" class="user-img" style="height: 60px;" alt="User"></td>
                <td>priyal</td>
                <td>antala</td>
                <td>Male</td>
                <td>priyal@gmail..com</td>
                <td>9876543210</td>
                <td>Admin</td>
                <td>Active</td>
                <td>
                    <button class="btn btn-warning btn-sm editBtn"
                        data-id="1"
                        data-firstname="Priyal"
                        data-lastname="Antala"
                        data-gender="Male"
                        data-email="priyal@example.com"
                        data-mobile="9876543210"
                        data-role="Admin"
                        data-status="Active">Edit</button>
                    <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td><img src="{{ asset('all_images/priyal.jpg') }}" class="user-img" style="height: 60px;" alt="User"></td>
                <td>Shubham</td>
                <td>desai</td>
                <td>Male</td>
                <td>Shubham@gmail..com</td>
                <td>9876543210</td>
                <td>normal</td>
                <td>Active</td>
                <td>
                    <button class="btn btn-warning btn-sm editBtn"
                        data-id="2"
                        data-firstname="Shubham"
                        data-lastname="desai"
                        data-gender="Male"
                        data-email="Shubham@example.com"
                        data-mobile="9876543210"
                        data-role="normal"
                        data-status="Active">Edit</button>
                    <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                </td>
            </tr>
            <tr>
                <td>1</td>
                <td><img src="{{ asset('all_images/priyal.jpg') }}" class="user-img" style="height: 60px;" alt="User"></td>
                <td>shihans</td>
                <td>patel</td>
                <td>Male</td>
                <td>shihasn@gmail..com</td>
                <td>9876543210</td>
                <td>normal</td>
                <td>Active</td>
                <td>
                    <button class="btn btn-warning btn-sm editBtn"
                        data-id="1"
                        data-firstname="John"
                        data-lastname="Doe"
                        data-gender="Male"
                        data-email="john@example.com"
                        data-mobile="9876543210"
                        data-role="normal"
                        data-status="Active">Edit</button>
                    <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="form_type" value="add">

                <div class="modal-header">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="location.href='{{ route('users.index') }}'"></button>
                </div>

                <div class="modal-body">
                    @foreach (['FirstName', 'LastName', 'gender', 'email', 'mobile', 'role', 'status'] as $field)
                    <div class="mb-2">
                        <label class="form-label">{{ ucfirst($field) }}</label>
                        <input type="{{ $field === 'email' ? 'email' : 'text' }}" name="{{ $field }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field) }}">
                        @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    @endforeach

                    <div class="mb-2">
                        <label class="form-label">Profile Image</label>
                        <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror">
                        @error('profile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="location.href='{{ route('users.index') }}'">Cancel</button>
                    <button type="submit" class="btn btn-success">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editForm" action="" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="editUserId">

                    <div class="mb-3">
                        <label>First Name</label>
                        <input type="text" name="FirstName" id="editFirstName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Last Name</label>
                        <input type="text" name="LastName" id="editLastName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Gender</label>
                        <select name="gender" id="editgender" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" id="editemail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile" id="editmobile" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <input type="text" name="role" id="editrole" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="editstatus" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Current Image</label><br>
                        <img id="editPreview" src="" alt="Preview" width="80" class="rounded mb-2">
                        <input type="file" name="profile_image" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>


@if ($errors->any())
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const formType = '{{ old("form_type") }}';
        if (formType === 'edit') {
            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        } else {
            new bootstrap.Modal(document.getElementById('addUserModal')).show();
        }
    });
</script>
@endif

<script>
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('editUserId').value = this.dataset.id;
            document.getElementById('editFirstName').value = this.dataset.firstname;
            document.getElementById('editLastName').value = this.dataset.lastname;
            document.getElementById('editgender').value = this.dataset.gender;
            document.getElementById('editemail').value = this.dataset.email;
            document.getElementById('editmobile').value = this.dataset.mobile;
            document.getElementById('editrole').value = this.dataset.role;
            document.getElementById('editstatus').value = this.dataset.status;

            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        });
    });

    document.querySelectorAll('.deleteBtn').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm("Are you sure you want to delete this user?")) {
                this.closest('tr').remove(); // Example only, real delete should send request
            }
        });
    });
</script>
@endsection