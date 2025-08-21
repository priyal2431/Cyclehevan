@extends('master_view')

@section('title', 'Your Wishlist')

@section('content')

<style>
  .wishlist-table {
    border: 1px solid #dee2e6;
  }

  .wishlist-table img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    padding: 4px;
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

    @php $wishlist = session('wishlist', []); @endphp

    @if($wishlist && count($wishlist) > 0)
      <div class="table-responsive">
        <table class="table wishlist-table table-bordered table-hover">
          <thead>
            <tr>
              <th>Product</th>
              <th>Details</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($wishlist as $id => $item)
              <tr>
                <td class="text-center">
                  <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}">
                  <div class="fw-bold mt-2">{{ $item['name'] }}</div>
                </td>
                <td>
                  {{ $item['description'] ?? 'No description available.' }}
                </td>
                <td class="fw-bold text-primary text-center">₹{{ number_format($item['price']) }}</td>
                <td>
                  <div class="wishlist-actions">
                    <!-- Add to Cart -->
                    <form action="{{ route('cart.add', $id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-link p-0 m-0">
                        <i class="fas fa-cart-plus" title="Add to Cart"></i>
                      </button>
                    </form>

                    <!-- Remove -->
                    <form action="{{ route('wishlist.remove', $id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-link p-0 m-0">
                        <i class="fas fa-trash-alt" title="Remove"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <p>Your wishlist is empty. <a href="{{ url('/home') }}">Continue shopping</a></p>
    @endif
  </div>
</section>

@endsection
