@extends('guest_master')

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
<section class="hero-section text-center text-lg-start">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <h1 class="display-4 fw-bold">{{ $banner->title ?? 'Find Your Perfect Ride' }}</h1>
        <p class="lead text-muted">{{ $banner->subtitle ?? 'Explore stylish, durable, and high-performance bicycles for all your adventures.' }}</p>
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

<!-- Featured Cycles -->


  </div>
</section>

@endsection
