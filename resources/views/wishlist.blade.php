@extends('master_view')

@section('title', 'Welcome to CycleHevan')

@section('content')

<style>
  .wishlist-table {
    border: 1px solid #dee2e6;
  }

  .wishlist-table img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    /* border: 1px solid #dee2e6; */
    padding: 4px;
    /* border-radius: 8px; */
    /* background-color: #fff; */
  }

  .wishlist-table th {
    background-color: #f8f9fa;
    font-weight: bold;
    text-align: center;
    vertical-align: middle;
  }

  .wishlist-table td {
    vertical-align: middle;
  }

  .wishlist-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
  }

  .wishlist-actions i {
    font-size: 1.2rem;
    cursor: pointer;
    transition: transform 0.2s;
  }

  .wishlist-actions i:hover {
    transform: scale(1.15);
  }

  .fa-cart-plus {
    color: #0d6efd;
  }

  .fa-trash-alt {
    color: #dc3545;
  }

  .stock-in {
    background-color: #d1e7dd;
    color: #0f5132;
    padding: 5px 5px;
    border-radius: 10px;
    font-weight: 500;
  }

  .stock-low {
    background-color: #fff3cd;
    color: #664d03;
    padding: 5px 5px;
    border-radius: 10px;
    font-weight: 500;
  }

  .stock-out {
    background-color: #f8d7da;
    color: #842029;
    padding: 5px 5px;
    border-radius: 10px;
    font-weight: 500;
  }
</style>

<section class="py-5">
  <div class="container">
    <h3 class="mb-4 fw-bold">Your Wishlist</h3>

    <div class="table-responsive">
      <table class="table wishlist-table table-bordered table-hover">
        <thead>
          <tr>
            <th>Product</th>
            <th>Details</th>
            <th>Stock</th>
            <th>Price</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Example Item 1 -->
          <tr>
            <td class="text-center">
              <img src="{{ asset('images/mountain_bikes/MTB_1.png') }}" alt="Speedster 2000">
              <div class="fw-bold mt-2">Speedster 2000</div>
            </td>
            <td>
              High-speed road bike with advanced gear system.
            </td>
            <td class="text-center">
              <span class="stock-in">In Stock</span>
            </td>
            <td class="fw-bold text-primary text-center">₹13,499</td>
            <td>
              <div class="wishlist-actions">
                <a href="{{url('/cart')}}"><i class="fas fa-cart-plus" title="Add to Cart"></i></a>
                <i class="fas fa-trash-alt" title="Remove"></i>
              </div>
            </td>
          </tr>

          <!-- Example Item 2 -->
          <tr>
            <td class="text-center">
              <img src="{{ asset('images/city_bikes/city_1.png') }}" alt="Road King 400">
              <div class="fw-bold mt-2">Road King 400</div>
            </td>
            <td>
              Comfortable cruiser ideal for long distances.
            </td>
            <td class="text-center">
              <span class="stock-low">Only 2 left</span>
            </td>
            <td class="fw-bold text-primary text-center">₹18,999</td>
            <td>
              <div class="wishlist-actions">
                <a href="{{url('/cart')}}"><i class="fas fa-cart-plus" title="Add to Cart"></i></a>
                <i class="fas fa-trash-alt" title="Remove"></i>
              </div>
            </td>
          </tr>

          <!-- Example Item 3 -->
          <tr>
            <td class="text-center">
              <img src="{{ asset('images/electric_bikes/EV_1.jpg') }}" alt="Urban Trekker">
              <div class="fw-bold mt-2">Urban Trekker</div>
            </td>
            <td>
              Durable mountain bike with urban styling.
            </td>
            <td class="text-center">
              <span class="stock-out">Out of Stock</span>
            </td>
            <td class="fw-bold text-primary text-center">₹16,999</td>
            <td>
              <div class="wishlist-actions">
                <a href="{{url('/cart')}}"><i class="fas fa-cart-plus" title="Add to Cart"></i></a>
                <i class="fas fa-trash-alt" title="Remove"></i>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

@endsection