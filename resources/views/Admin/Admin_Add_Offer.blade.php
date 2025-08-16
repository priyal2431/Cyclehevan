@extends('Admin.master_nav')
@section('title', 'Manage Offers')

@section('main_content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .card-style {
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 2rem;
    }

    .table thead {
        background-color: #0077b6;
        color: white;
    }

    .table tbody tr:hover {
        background-color: #f1f1f1;
        cursor: pointer;
    }

    .badge-success {
        background-color: #28a745;
    }

    .badge-danger {
        background-color: #dc3545;
    }

    .modal-header {
        background-color: #0077b6;
        color: white;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
</style>

<div class="container py-4">
    <div class="card-style">
        <h2 class="mb-4">Manage Offers</h2>

        <!-- Add Offer Button -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addOfferModal">Add Offer</button>

        <!-- Offers Table -->
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Product Count</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample Static Data -->
                    <tr>
                        <td>1</td>
                        <td>Summer Sale</td>
                        <td>Get 50% off on summer clothing</td>
                        <td>10</td>
                        <td>2025-08-01</td>
                        <td>2025-08-15</td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editOfferModal">Edit</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Offer Modal -->
<div class="modal fade @if ($errors->any() && old('_form') === 'add') show d-block @endif" id="addOfferModal" tabindex="-1" aria-labelledby="addOfferModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('offer.add') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_form" value="add">
            <div class="modal-header">
                <h5 class="modal-title" id="addOfferModalLabel">Add Offer</h5>
                <button type="button" class="btn-close" onclick="window.location='{{ url()->current() }}'"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="product_count" class="form-label">Product Count</label>
                    <input type="number" name="product_count" class="form-control @error('product_count') is-invalid @enderror" value="{{ old('product_count') }}">
                    @error('product_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}">
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}">
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Add Offer</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Offer Modal -->
<div class="modal fade @if ($errors->any() && old('_form') === 'edit') show d-block @endif" id="editOfferModal" tabindex="-1" aria-labelledby="editOfferModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('offer.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="id" value="{{ old('id', 1) }}"> <!-- Sample ID for edit -->
            <div class="modal-header">
                <h5 class="modal-title" id="editOfferModalLabel">Edit Offer</h5>
                <button type="button" class="btn-close" onclick="window.location='{{ url()->current() }}'"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', 'Summer Sale') }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', 'Get 50% off on summer clothing') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="product_count" class="form-label">Product Count</label>
                    <input type="number" name="product_count" class="form-control @error('product_count') is-invalid @enderror" value="{{ old('product_count', 10) }}">
                    @error('product_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', '2025-08-01') }}">
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-2">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', '2025-08-15') }}">
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Update Offer</button>
            </div>
        </form>
    </div>
</div>
@endsection
