@extends('master_view')

@section('title', $category->name . ' Bicycles')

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
        background-color: #fff;
        display: block;
    }
    .icon-btn {
        background: none;
        border: none;
        font-size: 1.2rem;
        margin-right: 8px;
        color: #333;
        cursor: pointer;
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
    .actions {
        margin-top: 10px;
    }
</style>

<section class="py-5">
    <div class="container">
        <h3 class="mb-4 fw-bold">{{ $category->name }}</h3>
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-6 col-lg-3">
                    <div class="product-card">
                        <a href="{{ url('/product/' . $product->id) }}">
                            <img src="{{ asset('images/' . $product->image) }}" 
                                 class="product-img" 
                                 alt="{{ $product->name }}">
                        </a>
                        <h5 class="mt-3">{{ $product->name }}</h5>
                        <p class="text-muted mb-1">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        <p class="text-primary fw-semibold">₹{{ number_format($product->price) }}</p>
                        <div class="product-info text-muted d-flex justify-content-between">
                            <span class="rating">★★★★☆</span>
                            <span>{{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                        </div>

                        <!-- Wishlist & Cart Icons -->
                        <div class="actions">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="icon-btn" title="Add to Cart">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </form>
                            <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="icon-btn" title="Add to Wishlist">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p>No products found in this category.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
