@extends('master_view')

@section('title', 'Welcome to CycleHevan')

@section('content')

<style>
    .rating {
        color: #ffc107;
        font-size: 1.2rem;
    }

    .review-box {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }
</style>

<div class="container py-5">
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-5">
            <img src="{{ asset('images/city_bikes/city_1.png') }}" alt="Cycle Image" class="img-fluid">
        </div>

        <!-- Product Details -->
        <div class="col-md-7">
            <h2 class="fw-bold">SpeedX Roadster 300</h2>
            <p class="text-muted">Premium road cycle designed for speed and comfort. Ideal for city rides and fitness.</p>

            <h4 class="text-primary mb-3"><i class="bi bi-currency-rupee"></i>12,499</h4>

            <!-- Ratings -->
            <div class="mb-3">
                <span class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                </span>
                <small class="text-muted ms-2">(4.2 out of 5 - 98 ratings)</small>
            </div>

            <!-- Action Buttons -->
            <div class="mb-3">
                <a href="{{url('/cart')}}">
                    <button class="btn btn-success me-2"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                </a>
                <a href="{{url('/wishlist')}}">
                    <button class="btn btn-outline-secondary"><i class="bi bi-heart"></i> Add to Wishlist</button>
                </a>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-5">
        <h4 class="mb-4"><i class="bi bi-chat-dots-fill"></i> Customer Reviews</h4>

        <!-- Add Review Button -->
        <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#reviewModal">
            <i class="bi bi-pencil-square"></i> Write a Review
        </button>

        <!-- Review Boxes -->
        <div class="review-box">
            <strong><i class="bi bi-person-circle"></i> Shihans Patel</strong>
            <span class="rating ms-2">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star"></i>
            </span>
            <p class="mb-1 mt-2">Really smooth and stylish. Loved the ride quality!</p>
            <small class="text-muted"><i class="bi bi-calendar-event"></i> Reviewed on July 10, 2025</small>
        </div>

        <div class="review-box">
            <strong><i class="bi bi-person-circle"></i>nPriyal Patel</strong>
            <span class="rating ms-2">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
            </span>
            <p class="mb-1 mt-2">Excellent build and comfortable for long distances.</p>
            <small class="text-muted"><i class="bi bi-calendar-event"></i> Reviewed on July 14, 2025</small>
        </div>

        <div class="review-box">
            <strong><i class="bi bi-person-circle"></i> Shubham Patel</strong>
            <span class="rating ms-2">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star"></i>
                <i class="bi bi-star"></i>
            </span>
            <p class="mb-1 mt-2">Good cycle but seat could be more comfortable.</p>
            <small class="text-muted"><i class="bi bi-calendar-event"></i> Reviewed on July 15, 2025</small>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{route('review_form')}}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="reviewModalLabel"><i class="bi bi-chat-right-text"></i> Submit Your Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Name -->
                <div class="mb-3">
                    <label for="reviewerName" class="form-label">Your Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="reviewerName" placeholder="Enter Your Name">
                    @error('name')
                    <div class="invalid-feedback fst-italic small fw-bold">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Rating -->
                <div class="mb-3">
                    <label for="rating" class="form-label">Rating</label>
                    <select name="rating" class="form-select @error('rating') is-invalid @enderror" id="rating">
                        <option value="" disabled selected>Select rating</option>
                        <option value="5">★★★★★ (5)</option>
                        <option value="4">★★★★☆ (4)</option>
                        <option value="3">★★★☆☆ (3)</option>
                        <option value="2">★★☆☆☆ (2)</option>
                        <option value="1">★☆☆☆☆ (1)</option>
                    </select>
                    @error('rating')
                    <div class="invalid-feedback fst-italic small fw-bold">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Message -->
                <div class="mb-3">
                    <label for="message" class="form-label">Review</label>
                    <textarea name="message" rows="4" placeholder="Enter Your Review" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                    @error('message')
                    <div class="invalid-feedback fst-italic small fw-bold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Apply Changes</button>
            </div>
        </form>
    </div>
</div>

@if ($errors->any())
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new bootstrap.Modal(document.getElementById('reviewModal')).show();
    });
</script>
@endif

@endsection