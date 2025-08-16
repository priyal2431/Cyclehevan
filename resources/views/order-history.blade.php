@extends('master_view')

@section('title', 'Welcome to CycleHevan')

@section('content')

<style>
  .badge {
    font-size: 0.9rem;
    padding: 0.5em 0.75em;
    border-radius: 0.5rem;
  }

  .badge-delivered {
    background-color: #d1e7dd;
    color: #0f5132;
  }

  .badge-pending {
    background-color: #fff3cd;
    color: #664d03;
  }

  .badge-cancelled {
    background-color: #f8d7da;
    color: #842029;
  }

  .table td,
  .table th {
    vertical-align: middle;
  }

  .order-product-name {
    font-weight: 600;
    margin-top: 0.5rem;
  }
</style>

<section class="py-5">
  <div class="container">
    <h2 class="fw-bold mb-4">Your Order History</h2>

    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center shadow-sm">
        <thead class="table-light">
          <tr>
            <th scope="col">Product</th>
            <th scope="col">Details</th>
            <th scope="col">Order ID</th>
            <th scope="col">Date</th>
            <th scope="col">Quantity</th>
            <th scope="col">Price</th>
            <th scope="col">Status</th>
          </tr>
        </thead>
        <tbody>
          <!-- Order Row 1 -->
          <tr>
            <td>
              <img src="{{ asset('images/city_bikes/city_1.png') }}" alt="Bike" width="100" class="img-fluid" />
              <p class="order-product-name">Speedster 2000</p>
            </td>
            <td>High-speed road bike with advanced gear system.</td>
            <td><strong>#CV12345</strong></td>
            <td>2025-07-05</td>
            <td>1</td>
            <td>₹13,499</td>
            <td><span class="badge badge-delivered">Delivered</span></td>
          </tr>

          <!-- Order Row 2 -->
          <tr>
            <td>
              <img src="{{ asset('images/mountain_bikes/MTB_1.png') }}" alt="Bike" width="100" class="img-fluid" />
              <p class="order-product-name">Road King 400</p>
            </td>
            <td>Comfortable cruiser ideal for long distances.</td>
            <td><strong>#CV12357</strong></td>
            <td>2025-07-10</td>
            <td>2</td>
            <td>₹37,998</td>
            <td><span class="badge badge-pending">Pending</span></td>
          </tr>

          <!-- Order Row 3 -->
          <tr>
            <td>
              <img src="{{ asset('images/electric_bikes/EV_1.jpg') }}" alt="Bike" width="100" class="img-fluid" />
              <p class="order-product-name">Urban Trekker</p>
            </td>
            <td>Durable mountain bike with urban styling.</td>
            <td><strong>#CV12368</strong></td>
            <td>2025-07-12</td>
            <td>1</td>
            <td>₹16,999</td>
            <td><span class="badge badge-cancelled">Cancelled</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

@endsection
