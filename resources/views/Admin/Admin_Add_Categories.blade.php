@extends('Admin.master_nav')

@section('title', 'Manage Categories')

@section('main_content')
<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4" style="background-color: #e6f2ff;">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold text-primary mb-0">Categories</h4>
                <button class="btn btn-success px-4 py-2 rounded" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Category
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle text-center mb-0" id="categoryTable">
                    <thead style="background-color: #5a9bd4;" class="text-white">
                        <tr>
                            <th>#</th>
                            <th><i class="bi "></i> Category Name</th>
                            <th><i class="bi "></i> Description</th>
                            <th><i class="bi "></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody style="background-color: #ffffff;">
                        <tr>
                            <td>1</td>
                            <td>City Bikes</td>
                            <td>Ideal for daily urban commuting.</td>
                            <td>
                                <button class="btn btn-warning me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editCategoryModal"
                                    onclick="fillEditModal(1, 'City Bikes', 'Ideal for daily urban commuting.')">Edit
                                </button>
                                <button class="btn btn-danger" onclick="deleteRow(this)">Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- ======================= Add Modal ======================= -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('categories.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="form_type" value="add">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-folder-plus me-2"></i>Add Category</h5>
                <button type="button" class="btn-close " data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('form_type') === 'add' ? old('name') : '' }}" placeholder="Enter category name">
                    @error('name') @if (old('form_type') === 'add') <div class="invalid-feedback">{{ $message }}</div> @endif @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                        value="{{ old('form_type') === 'add' ? old('description') : '' }}" placeholder="Enter description">
                    @error('description') @if (old('form_type') === 'add') <div class="invalid-feedback">{{ $message }}</div> @endif @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success w-100" type="submit">
                    <i class="bi bi-plus-circle-fill me-1"></i> Save Category
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================= Edit Modal ======================= -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('categories.update') }}" class="modal-content">
            @csrf
            <input type="hidden" name="form_type" value="edit">
            <input type="hidden" name="category_id" id="editCategoryId" value="{{ old('category_id') }}">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="edit_name" id="editCategoryName" class="form-control @error('edit_name') is-invalid @enderror"
                        value="{{ old('form_type') === 'edit' ? old('edit_name') : '' }}" placeholder="Enter new name">
                    @error('edit_name') @if (old('form_type') === 'edit') <div class="invalid-feedback">{{ $message }}</div> @endif @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="edit_description" id="editCategoryDescription" class="form-control @error('edit_description') is-invalid @enderror"
                        value="{{ old('form_type') === 'edit' ? old('edit_description') : '' }}" placeholder="Enter new description">
                    @error('edit_description') @if (old('form_type') === 'edit') <div class="invalid-feedback">{{ $message }}</div> @endif @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success w-100" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Update Category
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript: Reopen Modals on Validation --}}
@if ($errors->any())
@if (old('form_type') === 'add')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        new bootstrap.Modal(document.getElementById('addCategoryModal')).show();
    });
</script>
@elseif (old('form_type') === 'edit')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
    });
</script>
@endif
@endif

{{-- Modal Prefill & Row Deletion --}}
<script>
    function fillEditModal(id, name, description) {
        document.getElementById('editCategoryId').value = id;
        document.getElementById('editCategoryName').value = name;
        document.getElementById('editCategoryDescription').value = description;
    }

    function deleteRow(button) {
        if (confirm("Are you sure you want to delete this category?")) {
            button.closest('tr').remove();
        }
    }
</script>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

{{-- Styles --}}
<style>
    .table th,
    .table td {
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: #e2f0ff;
    }

    .btn i {
        font-size: 1rem;
    }

    .modal-header .bi {
        font-size: 1.3rem;
    }

    .modal-content {
        border: 1px solid #b3d9ff;
    }
</style>
@endsection