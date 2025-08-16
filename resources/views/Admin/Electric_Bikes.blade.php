@extends('Admin.master_nav')

@section('title', 'Add Category')

@section('main_content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-4">
    <h2 class="mb-4">Electric Bikes (e-Bikes)</h2>

    <div class="row g-4">
        <!-- Bike 1 -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('all_images/1725943801.jpg') }}" class="card-img-top" alt="Volt Glide S1">
                <div class="card-body">
                    <h5 class="card-title">Volt Glide S1</h5>
                    <p class="card-text">A sleek e-bike with a 50km range and fast-charging battery for urban riders.</p>
                    <p class="fw-semibold text-primary">Price: ₹42,500</p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-warning w-45" data-bs-toggle="modal" data-bs-target="#editBikeModal1">Edit</button>
                        <button class="btn btn-danger w-45">Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bike 2 -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('all_images/1725943801.jpg') }}" class="card-img-top" alt="EcoCharge Pro">
                <div class="card-body">
                    <h5 class="card-title">EcoCharge Pro</h5>
                    <p class="card-text">Efficient power delivery with dual-mode assist and eco-friendly performance.</p>
                    <p class="fw-semibold text-primary">Price: ₹47,900</p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-warning w-45" data-bs-toggle="modal" data-bs-target="#editBikeModal1">Edit</button>
                        <button class="btn btn-danger w-45">Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bike 3 -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('all_images/1725943801.jpg') }}" class="card-img-top" alt="Thunderbolt E-X">
                <div class="card-body">
                    <h5 class="card-title">Thunderbolt E-X</h5>
                    <p class="card-text">Performance-focused e-bike with off-road tires and a rugged aluminum frame.</p>
                    <p class="fw-semibold text-primary">Price: ₹53,300</p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-warning w-45" data-bs-toggle="modal" data-bs-target="#editBikeModal1">Edit</button>
                        <button class="btn btn-danger w-45">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Bike Modal -->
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
            <input type="text" name="bike_name" id="bike_name" class="form-control @error('bike_name') is-invalid @enderror" value="{{ old('bike_name', 'Volt Glide S1') }}">
            @error('bike_name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', 'A sleek e-bike with a 50km range and fast-charging battery for urban riders.') }}</textarea>
            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="price" class="form-label">Price (in ₹)</label>
            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', '42500') }}">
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
