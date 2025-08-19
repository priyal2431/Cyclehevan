@extends('master_view')

@section('title', 'Welcome to CycleHevan')

@section('content')

<style>
  .card-img-top {
    height: 180px;
    object-fit: contain;
    object-position: center;
    background-color: #fff;
    padding: 10px;
    border-radius: 8px;
  }

  .card {
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease-in-out;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .card-body {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .card-title {
    font-weight: 600;
    font-size: 1.1rem;
    margin-top: 0.8rem;
  }

  .btn-outline-primary {
    border-radius: 25px;
    padding: 6px 16px;
  }

  .hero-section {
    padding: 60px 0;
  }

  .hero-img {
    max-width: 100%;
    height: auto;
  }
</style>

<!-- Hero Section -->
<section class="hero-section text-center text-lg-start">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <h1 class="display-4 fw-bold">{{ $banner->title ?? 'Find Your Perfect Ride' }}</h1>
        <p class="lead text-muted">
          {{ $banner->subtitle ?? 'Explore stylish, durable, and high-performance bicycles for all your adventures.' }}
        </p>
        <a href="{{ $banner->button_link ?? url('/guest_city-bikes') }}"
          class="btn btn-primary btn-lg mt-3">
          {{ $banner->button_text ?? 'Browse Cycles' }}
        </a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="{{ $banner && $banner->image ? asset('images/'.$banner->image) : asset('images/undraw_bike-ride_ba0o.svg') }}"
          alt="Bike Image"
          class="hero-img">
      </div>
    </div>
  </div>
</section>

<!-- Categories Section -->
<!-- Categories Section -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Shop by Category</h2>
    <div class="row g-4">

      @forelse($categories as $category)
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 text-center p-3">
          <a href="{{ route('category.show', $category->slug) }}">
            <img src="{{ asset('images/' . $category->image) }}"
              alt="{{ $category->name }}"
              class="card-img-top">
          </a>
          <div class="card-body">
            <h5 class="card-title">{{ $category->name }}</h5>
            <p class="text-muted small">{{ Str::limit($category->description, 50) }}</p>
            <a href="{{ route('afterlogin.category.show', $category->slug) }}" class="btn btn-outline-primary mt-2">
              View Details
            </a>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12">
        <p class="text-center">No categories found.</p>
      </div>
      @endforelse

    </div>
  </div>
</section>
@endsection