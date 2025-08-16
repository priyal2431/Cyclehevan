@extends('Admin.master_nav')

@section('title', 'Add Category')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    body {
        background: linear-gradient(to bottom right, #E6F9FC, #DDF3FA);
        font-family: 'Inter', sans-serif;
    }

    h2 {
        color: #1A1A1A;
        font-weight: 700;
    }

    .card {
        border: none;
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        font-weight: 600;
        color: #212529;
    }

    .card-text {
        color: #6C757D;
    }

    .btn-warning, .btn-danger {
        width: 48%;
    }

    .btn-primary, .btn-success {
        background-color: #007BFF;
        border: none;
        font-weight: 600;
    }

    .btn-primary:hover, .btn-success:hover {
        background-color: #0056d2;
    }

    .modal-header.bg-primary {
        background-color: #007BFF !important;
    }

    .btn-close {
        background-color: white;
        border-radius: 50%;
        opacity: 1;
    }
</style>
@endpush

@section('main_content')
<div class="container py-4">
    <h2 class="mb-4 text-center">Accessories</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('all_images/1725943801.jpg') }}" class="card-img-top" alt="Urban Flash Pro">
                <div class="card-body">
                    <h5 class="card-title">Urban Flash Pro</h5>
                    <p class="card-text">Designed for sleek city commuting with a lightweight frame and smooth gears.</p>
                    <p class="fw-semibold text-primary">Price: ₹9,499</p>
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editBikeModal1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                        <button class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('all_images/1725943801.jpg') }}" class="card-img-top" alt="Commuter Elite X">
                <div class="card-body">
                    <h5 class="card-title">Commuter Elite X</h5>
                    <p class="card-text">Perfect for long city routes with cushioned seats and shock absorbers.</p>
                    <p class="fw-semibold text-primary">Price: ₹11,299</p>
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editBikeModal1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                        <button class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('all_images/1725943801.jpg') }}" class="card-img-top" alt="Metro Speedster GT">
                <div class="card-body">
                    <h5 class="card-title">Metro Speedster GT</h5>
                    <p class="card-text">A premium gear cycle built for speed and comfort in bustling traffic.</p>
                    <p class="fw-semibold text-primary">Price: ₹13,750</p>
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editBikeModal1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                        <button class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Reusable Edit Modal --}}
<div class="modal fade @if($errors->any() && old('edit_mode')) show d-block @endif" id="editBikeModal1" tabindex="-1" aria-labelledby="editBikeModalLabel" aria-hidden="true" style="@if($errors->any() && old('edit_mode')) display:block; background-color: rgba(0,0,0,0.5); @endif">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('bikes.update', 1) }}">
            @csrf
            @method('POST')
            <input type="hidden" name="edit_mode" value="1">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Edit Bike</h5>
                    <a href="{{ url()->current() }}" class="btn-close" aria-label="Close"></a>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bike_name" class="form-label">Bike Name</label>
                        <input type="text" name="bike_name" id="bike_name" class="form-control @error('bike_name') is-invalid @enderror" value="{{ old('bike_name', 'Urban Flash Pro') }}">
                        @error('bike_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', 'Designed for sleek city commuting with a lightweight frame and smooth gears.') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Price (in ₹)</label>
                        <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', '9499') }}">
                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Update Bike</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
