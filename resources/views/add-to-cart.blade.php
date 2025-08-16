@extends('master_view')

@section('title', 'Welcome to CycleHevan')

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

        <!-- Bike Item 1 -->
        <div class="cart-item d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <img src="{{ asset('images/city_bikes/city_1.png') }}" class="item-img me-3" alt="Urban Glide" />
            <div>
              <h5 class="mb-1">Urban Glide 3000</h5>
              <p class="text-muted mb-1">₹14,999</p>
              <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary quantity-btn">−</button>
                <input type="text" class="form-control mx-2 text-center" value="1" style="width: 50px;">
                <button class="btn btn-outline-secondary quantity-btn">+</button>
              </div>
            </div>
          </div>
          <button class="btn btn-outline-danger btn-sm">Remove</button>
        </div>

        <!-- Bike Item 2 -->
        <div class="cart-item d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <img src="{{ asset('images/mountain_bikes/MTB_1.png') }}" class="item-img me-3" alt="Mountain Xplorer" />
            <div>
              <h5 class="mb-1">Mountain Xplorer</h5>
              <p class="text-muted mb-1">₹17,999</p>
              <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary quantity-btn">−</button>
                <input type="text" class="form-control mx-2 text-center" value="1" style="width: 50px;">
                <button class="btn btn-outline-secondary quantity-btn">+</button>
              </div>
            </div>
          </div>
          <button class="btn btn-outline-danger btn-sm">Remove</button>
        </div>
        

        <!-- You can add more bike items similarly -->
      </div>

      <!-- Payment Summary -->
      <div class="col-md-4 mt-4 mt-md-0">
        <div class="payment-box">
          <h5 class="fw-bold mb-3">Payment Summary</h5>
          <ul class="list-unstyled mb-3">
            <li class="d-flex justify-content-between mb-2"><span>Urban Glide:</span><span>₹14,999</span></li>
            <li class="d-flex justify-content-between mb-2"><span>Mountain Xplorer:</span><span>₹17,999</span></li>
            <hr>
            <li class="d-flex justify-content-between fw-bold"><span>Total:</span><span>₹32,998</span></li>
          </ul>
          <button class="btn btn-primary w-100 mt-3">Proceed to Checkout</button>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
