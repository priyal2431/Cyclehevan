@extends('master_view')

@section('title', 'Your Cart')

@section('content')
<style>
    .cart-item {
        border-bottom: 1px solid #ddd;
        padding-bottom: 15px;
        margin-bottom: 15px;
    }
    .item-img {
        width: 100px;
        height: auto;
        border-radius: 8px;
    }
    .quantity-btn {
        width: 36px;
        height: 36px;
        padding: 0;
    }
    .payment-box {
        border: 1px solid #ccc;
        border-radius: 12px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>

<!-- Cart Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Cart Items -->
            <div class="col-md-8">
                <h3 class="mb-4 fw-bold">Your Cart</h3>

                @php $cart = session('cart', []); @endphp

                @if($cart && count($cart) > 0)
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp

                        <div class="cart-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/' . $item['image']) }}" 
                                     class="item-img me-3" 
                                     alt="{{ $item['name'] }}" />
                                <div>
                                    <h5 class="mb-1">{{ $item['name'] }}</h5>
                                    <p class="text-muted mb-1">₹{{ number_format($item['price']) }}</p>
                                    
                                    <div class="d-flex align-items-center">
                                        <!-- Decrease Button -->
                                        <form action="{{ route('cart.decrease', $id) }}" method="post" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary quantity-btn">−</button>
                                        </form>

                                        <!-- Quantity Display -->
                                        <input type="text" 
                                               class="form-control mx-2 text-center" 
                                               value="{{ $item['quantity'] }}" 
                                               style="width: 50px;" readonly>

                                        <!-- Increase Button -->
                                        <form action="{{ route('cart.increase', $id) }}" method="post" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary quantity-btn">+</button>
                                        </form>

                                        <!-- Remove Button -->
                                        <form action="{{ route('cart.remove', $id) }}" method="post" class="d-inline ms-2">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>Your cart is empty. <a href="{{ url('/home') }}">Continue shopping</a></p>
                @endif
            </div>

            <!-- Payment Summary -->
            <div class="col-md-4 mt-4 mt-md-0">
                <div class="payment-box">
                    <h5 class="fw-bold mb-3">Payment Summary</h5>
                    @if($cart && count($cart) > 0)
                        <ul class="list-unstyled mb-3">
                            @foreach($cart as $id => $item)
                                <li class="d-flex justify-content-between mb-2">
                                    <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                                    <span>₹{{ number_format($item['price'] * $item['quantity']) }}</span>
                                </li>
                            @endforeach
                            <hr>
                            <li class="d-flex justify-content-between fw-bold">
                                <span>Total:</span>
                                <span>₹{{ number_format($total) }}</span>
                            </li>
                        </ul>
                        <button class="btn btn-primary w-100 mt-3">Proceed to Checkout</button>
                    @else
                        <p>No items to checkout.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
