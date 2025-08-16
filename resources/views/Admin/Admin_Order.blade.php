@extends('Admin.master_nav')

@section('title', 'Manage Orders')

@section('main_content')
<style>
    body {
        background-color: #f0f2f5;
        font-family: 'Segoe UI', sans-serif;
    }


    .order-table {
        background-color: #fff;
        border-radius: 15px;
        overflow-x: auto;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-top: 40px;
    }

    .order-table .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
    }

    .order-table table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .order-table th,
    .order-table td {
        padding: 16px;
        text-align: center;
        font-size: 15px;
        border-bottom: 1px solid #e1e1e1;
    }

    .order-table th {
        background: #4e54c8;
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1;
        font-weight: 600;
    }

    .form-control {
        font-size: 14px;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;

        display: inline-block;
    }

    .btn-sm {
        font-size: 0.75rem;
        padding: 4px 10px;
        margin-left: 5px;
    }

    @media (max-width: 768px) {
        .order-table table {
            min-width: 100%;
        }

        .order-table .table-header {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>


<div class="order-table mt-3">
    <div class="table-header">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product Name</th>
                    <th>Email</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                    <th>Discount Applied</th>
                    <th>Payment Status</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Delivery Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD001</td>
                    <td>City Bike</td>
                    <td>priyal@example.com</td>
                    <td>2</td>
                    <td>₹9998</td>
                    <td>₹500</td>
                    <td><span class="badge bg-success">Paid</span></td>
                    <td>123 Main Road, A Block</td>
                    <td>Rajkot</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target=".edit-order-modal"
                            data-order-id="#ORD001"
                            data-product="City Bike"
                            data-email="priyal@example.com"
                            data-quantity="2"
                            data-amount="9998"
                            data-coupon="RIDE10"
                            data-discount="500"
                            data-payment="Paid"
                            data-address="123 Main Road, A Block"
                            data-city="Rajkot"
                            data-postal="360001"
                            data-delivery="Pending">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>#ORD002</td>
                    <td>mountains bikes</td>
                    <td>shubham@example.com</td>
                    <td>2</td>
                    <td>₹7898</td>
                    <td>₹500</td>
                    <td><span class="badge bg-warning">pending</span></td>
                    <td>123 Main Road, A Block</td>
                    <td>Rajkot</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target=".edit-order-modal"
                            data-order-id="#ORD001"
                            data-product="mountains bikes"
                            data-email="shubham@example.com"
                            data-quantity="2"
                            data-amount="9998"
                            data-coupon="RIDE10"
                            data-discount="500"
                            data-payment="Paid"
                            data-address="123 Main Road, A Block"
                            data-city="Rajkot"
                            data-postal="360001"
                            data-delivery="Pending">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>#ORD001</td>
                    <td>City Bike</td>
                    <td>priyal@example.com</td>
                    <td>2</td>
                    <td>₹9998</td>
                    <td>₹500</td>
                    <td><span class="badge bg-success">Paid</span></td>
                    <td>123 Main Road, A Block</td>
                    <td>Rajkot</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target=".edit-order-modal"
                            data-order-id="#ORD001"
                            data-product="City Bike"
                            data-email="priyal@example.com"
                            data-quantity="2"
                            data-amount="9998"
                            data-coupon="RIDE10"
                            data-discount="500"
                            data-payment="Paid"
                            data-address="123 Main Road, A Block"
                            data-city="Rajkot"
                            data-postal="360001"
                            data-delivery="Pending">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                    </td>
                </tr>

                <tr>
                    <td>#ORD001</td>
                    <td>City Bike</td>
                    <td>priyal@example.com</td>
                    <td>2</td>
                    <td>₹9998</td>
                    <td>₹500</td>
                    <td><span class="badge bg-success">Paid</span></td>
                    <td>123 Main Road, A Block</td>
                    <td>Rajkot</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target=".edit-order-modal"
                            data-order-id="#ORD001"
                            data-product="City Bike"
                            data-email="priyal@example.com"
                            data-quantity="2"
                            data-amount="9998"
                            data-coupon="RIDE10"
                            data-discount="500"
                            data-payment="Paid"
                            data-address="123 Main Road, A Block"
                            data-city="Rajkot"
                            data-postal="360001"
                            data-delivery="Pending">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                    </td>
                </tr>

                <tr>
                    <td>#ORD001</td>
                    <td>City Bike</td>
                    <td>priyal@example.com</td>
                    <td>2</td>
                    <td>₹9998</td>
                    <td>₹500</td>
                    <td><span class="badge bg-success">Paid</span></td>
                    <td>123 Main Road, A Block</td>
                    <td>Rajkot</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target=".edit-order-modal"
                            data-order-id="#ORD001"
                            data-product="City Bike"
                            data-email="priyal@example.com"
                            data-quantity="2"
                            data-amount="9998"
                            data-coupon="RIDE10"
                            data-discount="500"
                            data-payment="Paid"
                            data-address="123 Main Road, A Block"
                            data-city="Rajkot"
                            data-postal="360001"
                            data-delivery="Pending">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Add Order Modal -->
    <div class="modal fade add-order-modal" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf
                <input type="hidden" name="form_type" value="add">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <!-- Product Name -->
                            <div class="col-md-4">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="productName" class="form-control @if(old('form_type') == 'add' && $errors->has('productName')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('productName') : '' }}" placeholder="Product Name">
                                @if(old('form_type') == 'add' && $errors->has('productName'))
                                <div class="invalid-feedback">{{ $errors->first('productName') }}</div>
                                @endif
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @if(old('form_type') == 'add' && $errors->has('email')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('email') : '' }}" placeholder="Customer Email">
                                @if(old('form_type') == 'add' && $errors->has('email'))
                                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                                @endif
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-2">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control @if(old('form_type') == 'add' && $errors->has('quantity')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('quantity') : '' }}" placeholder="Qty">
                                @if(old('form_type') == 'add' && $errors->has('quantity'))
                                <div class="invalid-feedback">{{ $errors->first('quantity') }}</div>
                                @endif
                            </div>

                            <!-- Amount -->
                            <div class="col-md-4">
                                <label class="form-label">Amount</label>
                                <input type="number" name="amount" class="form-control @if(old('form_type') == 'add' && $errors->has('amount')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('amount') : '' }}" placeholder="₹ Amount">
                                @if(old('form_type') == 'add' && $errors->has('amount'))
                                <div class="invalid-feedback">{{ $errors->first('amount') }}</div>
                                @endif
                            </div>

                            <!-- Coupon Code -->
                            <div class="col-md-4">
                                <label class="form-label">Coupon Code</label>
                                <input type="text" name="coupon" class="form-control @if(old('form_type') == 'add' && $errors->has('coupon')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('coupon') : '' }}" placeholder="Coupon Code">
                                @if(old('form_type') == 'add' && $errors->has('coupon'))
                                <div class="invalid-feedback">{{ $errors->first('coupon') }}</div>
                                @endif
                            </div>

                            <!-- Discount -->
                            <div class="col-md-4">
                                <label class="form-label">Discount</label>
                                <input type="number" name="discount" class="form-control @if(old('form_type') == 'add' && $errors->has('discount')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('discount') : '' }}" placeholder="₹ Discount">
                                @if(old('form_type') == 'add' && $errors->has('discount'))
                                <div class="invalid-feedback">{{ $errors->first('discount') }}</div>
                                @endif
                            </div>

                            <!-- Payment Status -->
                            <div class="col-md-4">
                                <label class="form-label">Payment Status</label>
                                <select name="paymentStatus" class="form-select @if(old('form_type') == 'add' && $errors->has('paymentStatus')) is-invalid @endif">
                                    <option value="">Select</option>
                                    <option value="Paid" {{ old('form_type') == 'add' && old('paymentStatus') == 'Paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="Unpaid" {{ old('form_type') == 'add' && old('paymentStatus') == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                                    <option value="Failed" {{ old('form_type') == 'add' && old('paymentStatus') == 'Failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                                @if(old('form_type') == 'add' && $errors->has('paymentStatus'))
                                <div class="invalid-feedback">{{ $errors->first('paymentStatus') }}</div>
                                @endif
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control @if(old('form_type') == 'add' && $errors->has('address')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('address') : '' }}" placeholder="Full Address">
                                @if(old('form_type') == 'add' && $errors->has('address'))
                                <div class="invalid-feedback">{{ $errors->first('address') }}</div>
                                @endif
                            </div>

                            <!-- City -->
                            <div class="col-md-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control @if(old('form_type') == 'add' && $errors->has('city')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('city') : '' }}" placeholder="City">
                                @if(old('form_type') == 'add' && $errors->has('city'))
                                <div class="invalid-feedback">{{ $errors->first('city') }}</div>
                                @endif
                            </div>

                            <!-- Postal Code -->
                            <div class="col-md-3">
                                <label class="form-label">Postal Code</label>
                                <input type="text" name="postalCode" class="form-control @if(old('form_type') == 'add' && $errors->has('postalCode')) is-invalid @endif" value="{{ old('form_type') == 'add' ? old('postalCode') : '' }}" placeholder="Postal Code">
                                @if(old('form_type') == 'add' && $errors->has('postalCode'))
                                <div class="invalid-feedback">{{ $errors->first('postalCode') }}</div>
                                @endif
                            </div>

                            <!-- Delivery Status -->
                            <div class="col-md-6">
                                <label class="form-label">Delivery Status</label>
                                <select name="deliveryStatus" class="form-select @if(old('form_type') == 'add' && $errors->has('deliveryStatus')) is-invalid @endif">
                                    <option value="">Select</option>
                                    <option value="Pending" {{ old('form_type') == 'add' && old('deliveryStatus') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Shipped" {{ old('form_type') == 'add' && old('deliveryStatus') == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="Delivered" {{ old('form_type') == 'add' && old('deliveryStatus') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="Cancelled" {{ old('form_type') == 'add' && old('deliveryStatus') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @if(old('form_type') == 'add' && $errors->has('deliveryStatus'))
                                <div class="invalid-feedback">{{ $errors->first('deliveryStatus') }}</div>
                                @endif
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success w-40">Add Order</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- Edit Order Modal -->
<div class="modal fade edit-order-modal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('orders.update') }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="form_type" value="edit">
            <input type="hidden" name="order_id" id="editOrderId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="productName" class="form-control @if(old('form_type') == 'edit' && $errors->has('productName')) is-invalid @endif" id="editProductName" value="{{ old('form_type') == 'edit' ? old('productName', 'City Bike') : 'City Bike' }}" placeholder="Product Name">
                            @if(old('form_type') == 'edit' && $errors->has('productName'))
                            <div class="invalid-feedback">{{ $errors->first('productName') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @if(old('form_type') == 'edit' && $errors->has('email')) is-invalid @endif" id="editEmail" value="{{ old('form_type') == 'edit' ? old('email', 'priyal@example.com') : 'priyal@example.com' }}" placeholder="Customer Email">
                            @if(old('form_type') == 'edit' && $errors->has('email'))
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                            @endif
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control @if(old('form_type') == 'edit' && $errors->has('quantity')) is-invalid @endif" id="editQuantity" value="{{ old('form_type') == 'edit' ? old('quantity', 2) : 2 }}" placeholder="Qty">
                            @if(old('form_type') == 'edit' && $errors->has('quantity'))
                            <div class="invalid-feedback">{{ $errors->first('quantity') }}</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" class="form-control @if(old('form_type') == 'edit' && $errors->has('amount')) is-invalid @endif" id="editAmount" value="{{ old('form_type') == 'edit' ? old('amount', 9998) : 9998 }}" placeholder="₹ Amount">
                            @if(old('form_type') == 'edit' && $errors->has('amount'))
                            <div class="invalid-feedback">{{ $errors->first('amount') }}</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Coupon Code</label>
                            <input type="text" name="coupon" class="form-control @if(old('form_type') == 'edit' && $errors->has('coupon')) is-invalid @endif" id="editCoupon" value="{{ old('form_type') == 'edit' ? old('coupon', 'RIDE10') : 'RIDE10' }}" placeholder="Coupon Code">
                            @if(old('form_type') == 'edit' && $errors->has('coupon'))
                            <div class="invalid-feedback">{{ $errors->first('coupon') }}</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Discount</label>
                            <input type="number" name="discount" class="form-control @if(old('form_type') == 'edit' && $errors->has('discount')) is-invalid @endif" id="editDiscount" value="{{ old('form_type') == 'edit' ? old('discount', 500) : 500 }}" placeholder="₹ Discount">
                            @if(old('form_type') == 'edit' && $errors->has('discount'))
                            <div class="invalid-feedback">{{ $errors->first('discount') }}</div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Status</label>
                            <select name="paymentStatus" class="form-select @if(old('form_type') == 'edit' && $errors->has('paymentStatus')) is-invalid @endif" id="editPaymentStatus">
                                <option value="">Select</option>
                                <option {{ old('form_type') == 'edit' && old('paymentStatus', 'Paid') == 'Paid' ? 'selected' : '' }} value="Paid">Paid</option>
                                <option {{ old('form_type') == 'edit' && old('paymentStatus', 'Paid') == 'Unpaid' ? 'selected' : '' }} value="Unpaid">Unpaid</option>
                                <option {{ old('form_type') == 'edit' && old('paymentStatus', 'Paid') == 'Failed' ? 'selected' : '' }} value="Failed">Failed</option>
                            </select>
                            @if(old('form_type') == 'edit' && $errors->has('paymentStatus'))
                            <div class="invalid-feedback">{{ $errors->first('paymentStatus') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control @if(old('form_type') == 'edit' && $errors->has('address')) is-invalid @endif" id="editAddress" value="{{ old('form_type') == 'edit' ? old('address', '123 Main Road, A Block') : '123 Main Road, A Block' }}" placeholder="Full Address">
                            @if(old('form_type') == 'edit' && $errors->has('address'))
                            <div class="invalid-feedback">{{ $errors->first('address') }}</div>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control @if(old('form_type') == 'edit' && $errors->has('city')) is-invalid @endif" id="editCity" value="{{ old('form_type') == 'edit' ? old('city', 'Rajkot') : 'Rajkot' }}" placeholder="City">
                            @if(old('form_type') == 'edit' && $errors->has('city'))
                            <div class="invalid-feedback">{{ $errors->first('city') }}</div>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="postalCode" class="form-control @if(old('form_type') == 'edit' && $errors->has('postalCode')) is-invalid @endif" id="editPostalCode" value="{{ old('form_type') == 'edit' ? old('postalCode', '360001') : '360001' }}" placeholder="Postal Code">
                            @if(old('form_type') == 'edit' && $errors->has('postalCode'))
                            <div class="invalid-feedback">{{ $errors->first('postalCode') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Delivery Status</label>
                            <select name="deliveryStatus" class="form-select @if(old('form_type') == 'edit' && $errors->has('deliveryStatus')) is-invalid @endif" id="editDeliveryStatus">
                                <option value="">Select</option>
                                <option {{ old('form_type') == 'edit' && old('deliveryStatus', 'Pending') == 'Pending' ? 'selected' : '' }} value="Pending">Pending</option>
                                <option {{ old('form_type') == 'edit' && old('deliveryStatus', 'Pending') == 'Shipped' ? 'selected' : '' }} value="Shipped">Shipped</option>
                                <option {{ old('form_type') == 'edit' && old('deliveryStatus', 'Pending') == 'Delivered' ? 'selected' : '' }} value="Delivered">Delivered</option>
                                <option {{ old('form_type') == 'edit' && old('deliveryStatus', 'Pending') == 'Cancelled' ? 'selected' : '' }} value="Cancelled">Cancelled</option>
                            </select>
                            @if(old('form_type') == 'edit' && $errors->has('deliveryStatus'))
                            <div class="invalid-feedback">{{ $errors->first('deliveryStatus') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Update Order</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript for Modal Display and Dynamic Population -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Show modals based on form_type in old input
        @if($errors -> any())
        @if(old('form_type') == 'add')
        var addOrderModal = new bootstrap.Modal(document.querySelector('.add-order-modal'));
        addOrderModal.show();
        @elseif(old('form_type') == 'edit')
        var editOrderModal = new bootstrap.Modal(document.querySelector('.edit-order-modal'));
        editOrderModal.show();
        @endif
        @endif

        // Populate Edit Order modal dynamically
        document.querySelectorAll('.editBtn').forEach(button => {
            button.addEventListener('click', function() {
                const modal = document.querySelector('.edit-order-modal');
                const orderId = this.getAttribute('data-order-id');
                const email = this.getAttribute('data-email');
                const product = this.getAttribute('data-product');
                const discount = this.getAttribute('data-discount');
                const amount = this.getAttribute('data-amount');
                const paymentStatus = this.getAttribute('data-payment-status');
                const address = this.getAttribute('data-address');
                const city = this.getAttribute('data-city');
                const postal = this.getAttribute('data-postal');
                const deliveryStatus = this.getAttribute('data-delivery-status');

                // Set the hidden order_id field
                document.getElementById('editOrderId').value = orderId || '';

                // Populate form fields
                document.getElementById('editProductName').value = product || 'City Bike';
                document.getElementById('editEmail').value = email || 'priyal@example.com';
                document.getElementById('editQuantity').value = '2'; // Default or fetch dynamically if available
                document.getElementById('editAmount').value = amount ? amount.replace('₹', '') : '9998';
                document.getElementById('editCoupon').value = 'RIDE10'; // Default or fetch dynamically if available
                document.getElementById('editDiscount').value = discount ? discount.replace('%', '') : '500';
                document.getElementById('editPaymentStatus').value = paymentStatus || 'Paid';
                document.getElementById('editAddress').value = address || '123 Main Road, A Block';
                document.getElementById('editCity').value = city || 'Rajkot';
                document.getElementById('editPostalCode').value = postal || '360001';
                document.getElementById('editDeliveryStatus').value = deliveryStatus || 'Pending';

                // Show the modal
                var editOrderModal = new bootstrap.Modal(modal);
                editOrderModal.show();
            });
        });

        // Handle delete action
        document.querySelectorAll('.deleteBtn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm("Are you sure you want to delete this order?")) {
                    const row = this.closest('tr');
                    row.remove();
                }
            });
        });
    });
</script>
@endsection