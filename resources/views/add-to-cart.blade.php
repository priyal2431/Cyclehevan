@extends('master_view')

@section('title', "{{ $user_email }}'s Shopping Cart")

@section('content')

<style>
    .cart-item { border-bottom: 1px solid #ddd; padding-bottom: 15px; margin-bottom: 15px; }
    .item-img { width: 100px; border-radius: 8px; }
    .quantity-btn { width: 36px; height: 36px; padding: 0; }
    .payment-box { border: 1px solid #ccc; border-radius: 12px; padding: 20px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
</style>

<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">{{ $user_email }}'s Shopping Cart</h2>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Cart Items -->
            <div class="col-md-8">
                @if($cart_items->isEmpty())
                    <p>Your cart is empty.</p>
                @else
                    @foreach($cart_items as $item)
                        <div class="cart-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                @if($item->product_img)
                                    <img src="{{ asset('images/' . $item->product_img) }}" class="item-img me-3" alt="{{ $item->product_name }}">
                                @endif
                                <div>
                                    <h5 class="mb-1">{{ $item->product_name }}</h5>
                                    <p class="text-muted mb-1">₹{{ $item->product_price }}</p>

                                    <!-- Quantity Controls -->
                                    <div class="d-flex align-items-center">
                                        <!-- Decrease Button -->
                                        <form action="{{ route('cart.decrease', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary quantity-btn">−</button>
                                        </form>

                                        <input type="text" class="form-control mx-2 text-center"
                                               value="{{ $item->quantity }}" style="width: 50px;" readonly>

                                        <!-- Increase Button -->
                                        <form action="{{ route('cart.increase', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary quantity-btn">+</button>
                                        </form>
                                    </div>

                                    <small class="text-muted">Item Total: ₹{{ $item->product_price * $item->quantity }}</small>
                                </div>
                            </div>

                            <!-- Remove Button -->
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Remove</button>
                            </form>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Payment Summary -->
            <div class="col-md-4 mt-4 mt-md-0">
                @if(!$cart_items->isEmpty())
                    <div class="payment-box">
                        <h5 class="fw-bold mb-3">Payment Summary</h5>
                        <ul class="list-unstyled mb-3">
                            @foreach($cart_items as $item)
                                <li class="d-flex justify-content-between mb-2">
                                    <span>{{ $item->product_name }} x {{ $item->quantity }}</span>
                                    <span>₹{{ $item->product_price * $item->quantity }}</span>
                                </li>
                            @endforeach
                            <hr>
                            <li class="d-flex justify-content-between fw-bold">
                                <span>Total:</span>
                                <span>₹{{ $grand_total }}</span>
                            </li>
                        </ul>
                        <button class="btn btn-primary w-100 mt-3">Proceed to Checkout</button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
