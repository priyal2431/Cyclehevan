@extends('master_view')

@section('title', 'Welcome to CycleHevan')

@section('content')

<style>
  .card-img-top {
    height: 180px;
    object-fit: contain;
    object-position: center;
    background-color: #ffffffff;
    padding: 10px;
  }

  .card {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .card-body {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .card-title {
    font-weight: 600;
    font-size: 1.2rem;
  }
</style>

<!-- Hero Section -->
<section class="hero-section text-center text-lg-start py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <h1 class="display-4 fw-bold">Welcome Back to CycleVerse</h1>
        <p class="lead text-muted">Discover your next favorite ride or track your recent orders.</p>
        <a href="{{url('/city-bikes')}}" class="btn btn-primary btn-lg mt-3">Browse Bicycles</a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/undraw_bike-ride_ba0o.svg') }}" alt="Bike Illustration" class="img-fluid" style="max-height: 300px;">
      </div>
    </div>
  </div>
</section>

<!-- Featured Cycles -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Popular Bicycles</h2>
    <div class="row g-4">
      
      <div class="col-md-6 col-lg-3">
        <div class="card p-3">
          <img src="{{ asset('images/city_bikes/city_1.png') }}" class="card-img-top rounded" alt="Mountain Bike">
          <div class="card-body">
            <h5 class="card-title">Mountain Xplorer</h5>
            <p class="card-text text-muted">Built for rugged terrain and off-road adventures.</p>
            <a href="{{url('/view_product')}}" class="btn btn-outline-primary mt-2">View Details</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card p-3">
          <img src="{{ asset('images/mountain_bikes/MTB_1.png') }}" class="card-img-top rounded" alt="City Bike">
          <div class="card-body">
            <h5 class="card-title">Urban Glide</h5>
            <p class="card-text text-muted">Perfect for city commuting with comfort and speed.</p>
            <a href="{{url('/view_product')}}" class="btn btn-outline-primary mt-2">View Details</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card p-3">
          <img src="{{ asset('images/electric_bikes/EV_1.jpg') }}" class="card-img-top rounded" alt="Road Bike">
          <div class="card-body">
            <h5 class="card-title">Speedster Pro</h5>
            <p class="card-text text-muted">Engineered for high-speed performance and racing.</p>
            <a href="{{url('/view_product')}}" class="btn btn-outline-primary mt-2">View Details</a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card p-3">
          <img src="{{ asset('images/accessories/1.png') }}" class="card-img-top rounded" alt="Speed Bike">
          <div class="card-body">
            <h5 class="card-title">Trail Blazer</h5>
            <p class="card-text text-muted">Designed for thrill-seekers and trail lovers.</p>
            <a href="{{url('/view_product')}}" class="btn btn-outline-primary mt-2">View Details</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection