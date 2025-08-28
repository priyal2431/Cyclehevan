@extends('Admin.master_nav')

@section('title', 'Cart')

@section('main_content')

<style>
    body {
        background-color: #f0f2f5;
        font-family: 'Segoe UI', sans-serif;
    }

    h2 {
        font-weight: 700;
        margin-top: 20px;
        text-align: center;
        color: #2c3e50;
    }

    .order-table {
        background-color: #fff;
        border-radius: 15px;
        overflow-x: auto;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-top: 40px;
    }

    .order-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-table th,
    .order-table td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #e1e1e1;
    }

    .order-table th {
        background: #4e54c8;
        color: #fff;
        font-weight: 600;
    }

    .collapse-table th {
        background: #f8f9fa !important;
        color: #333 !important;
    }

    .btn-sm {
        font-size: 0.8rem;
        padding: 4px 8px;
    }
</style>

<h2 class="mt-2">Cart</h2>
<div class="order-table mt-3">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Email</th>
                <th>Total Amount (₹)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $i=1; 
                $overallTotal = 0; 
            @endphp
            @foreach($carts as $email => $items)
                @php
                    $grandTotal = $items->sum(fn($item) => $item->product_price * $item->quantity);
                    $overallTotal += $grandTotal;
                @endphp

                <!-- Parent Row -->
                <tr data-bs-toggle="collapse" data-bs-target="#userCart{{ $i }}" style="cursor: pointer;">
                    <td>{{ $i }}</td>
                    <td>{{ $email }}</td>
                    <td>₹{{ number_format($grandTotal, 2) }}</td>
                    <td><span class="text-primary">Click to View Products</span></td>
                </tr>

                <!-- Child Row (User’s Products) -->
                <tr class="collapse" id="userCart{{ $i }}">
                    <td colspan="4">
                        <table class="table table-sm collapse-table mb-0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Price (₹)</th>
                                    <th>Quantity</th>
                                    <th>Total (₹)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            @if($item->product_img)
                                                <img src="{{ asset('images/' . $item->product_img) }}" width="50" height="50">
                                            @endif
                                        </td>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->product_price }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->product_price * $item->quantity }}</td>
                                        <td>
                                            <!-- Edit -->
                                            <button class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editCartModal{{ $item->id }}">
                                                Edit
                                            </button>

                                            <!-- Delete -->
                                            <form action="{{ route('admin.cart.delete', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Remove</button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editCartModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.cart.update', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Cart Item</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label>Product Name</label>
                                                            <input type="text" name="product_name"
                                                                value="{{ $item->product_name }}"
                                                                class="form-control">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Price</label>
                                                            <input type="number" name="product_price" step="0.01"
                                                                value="{{ $item->product_price }}"
                                                                class="form-control">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Quantity</label>
                                                            <input type="number" name="quantity" min="1"
                                                                value="{{ $item->quantity }}"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success">Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
                @php $i++; @endphp
            @endforeach
        </tbody>

        <tfoot>
            <tr class="table-light fw-bold">
                <td colspan="2" class="text-end">Overall Grand Total:</td>
                <td colspan="2">₹{{ number_format($overallTotal, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
