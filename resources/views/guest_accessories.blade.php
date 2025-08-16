@extends('guest_master')

@section('title', 'Welcome to CycleHevan')

@section('content')
<style>
    .product-card {
        background-color: #fff;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 30px;
        transition: box-shadow 0.3s ease-in-out;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        display: flex;
        flex-direction: column;

    }

    .product-card:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .product-img {
        border-radius: 10px;
        height: 190px;
        width: 100%;
        object-fit: contain;
        object-position: center;
        background-color: #ffffffff;
        display: block;
    }

    .icon-btn {
        background: none;
        border: none;
        font-size: 1.2rem;
        margin-right: 8px;
        color: #333;
    }

    .icon-btn:hover {
        color: #0d6efd;
    }

    .rating {
        color: #f4c150;
    }

    .product-info {
        font-size: 0.9rem;
    }
</style>


<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <h3 class="mb-4 fw-bold">Explore Bicycles</h3>
        <div class="row">

            <!-- Product Card: Urban Glide 3000 -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card">
                    <a href="{{url('/login')}}"><img src="{{ asset('images/accessories/1.png') }}" class="product-img" alt="Urban Glide 3000"></a>
                        <h5 class="mt-3">Urban Glide 3000</h5>
                        <p class="text-muted mb-1">City Bike | 7-Speed</p>
                        <p class="text-primary fw-semibold">₹14,999</p>
                        <div class="product-info text-muted d-flex justify-content-between">
                            <span class="rating">★★★★☆</span>
                            <span>In Stock</span>
                        </div>
                        <div class="mt-2">
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Cart"><i class="fas fa-cart-plus"></i></button></a>
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Wishlist"><i class="fas fa-heart"></i></button></a>
                        </div>
                </div>
            </div>

            <!-- Product Card: Speedster 2000 -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card">
                    <a href="{{url('/login')}}"><img src="{{ asset('images/accessories/2.jpg') }}" class="product-img" alt="Speedster 2000"></a>
                        <h5 class="mt-3">Speedster 2000</h5>
                        <p class="text-muted mb-1">Racing | 21-Speed</p>
                        <p class="text-primary fw-semibold">₹19,499</p>
                        <div class="product-info text-muted d-flex justify-content-between">
                            <span class="rating">★★★★★</span>
                            <span>Only 3 left</span>
                        </div>
                        <div class="mt-2">
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Cart"><i class="fas fa-cart-plus"></i></button></a>
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Wishlist"><i class="fas fa-heart"></i></button></a>
                        </div>
                </div>
            </div>

            <!-- Product Card: Road King 400 -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card">
                    <a href="{{url('/login')}}"><img src="{{ asset('images/accessories/3.jpg') }}" class="product-img" alt="Road King 400"></a>
                        <h5 class="mt-3">Road King 400</h5>
                        <p class="text-muted mb-1">Hybrid | Alloy Frame</p>
                        <p class="text-primary fw-semibold">₹18,999</p>
                        <div class="product-info text-muted d-flex justify-content-between">
                            <span class="rating">★★★★☆</span>
                            <span>In Stock</span>
                        </div>
                        <div class="mt-2">
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Cart"><i class="fas fa-cart-plus"></i></button></a>
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Wishlist"><i class="fas fa-heart"></i></button></a>
                        </div>
                </div>
            </div>

            <!-- Product Card: Mountain Beast X -->
            <div class="col-md-6 col-lg-3">
                <div class="product-card">
                    <a href="{{url('/login')}}"><img src="{{ asset('images/accessories/4.png') }}" class="product-img" alt="Mountain Beast X"></a>
                        <h5 class="mt-3">Mountain Beast X</h5>
                        <p class="text-muted mb-1">MTB | 18-Speed</p>
                        <p class="text-primary fw-semibold">₹22,799</p>
                        <div class="product-info text-muted d-flex justify-content-between">
                            <span class="rating">★★★☆☆</span>
                            <span>Limited</span>
                        </div>
                        <div class="mt-2">
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Cart"><i class="fas fa-cart-plus"></i></button></a>
                            <a href="{{url('/login')}}"><button class="icon-btn" title="Add to Wishlist"><i class="fas fa-heart"></i></button></a>
                        </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection