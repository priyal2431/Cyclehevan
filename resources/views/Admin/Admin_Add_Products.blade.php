@extends('Admin.master_nav')

@section('title', 'Add Product')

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
</style>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Products</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">+ Add Product</button>
</div>


<div class="order-table mt-3">
    <div class="table-header">
        <div></div>
        <!-- <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">Add Product</button>   -->
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Category</th>
                <th>Product</th>
                <th>Description</th>
                <th>Price (₹)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><img src="{{ asset('all_images/1725943801.jpg') }}" style="height: 60px;" class="rounded shadow-sm"></td>
                <td>City Bike</td>
                <td>Rider 3000</td>
                <td>best cycle on this range</td>
                <td>₹799</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        onclick="openEditModal(1, 'City Bike', 799, 'Rider 3000', 'best cycle on this range')">Edit</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td><img src="{{ asset('all_images/1726921044.jpg') }}" style="height: 60px;" class="rounded shadow-sm"></td>
                <td>Electric Bike</td>
                <td>Rider 3000</td>
                <td>best Electric cycle on this range</td>
                <td>₹899</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        onclick="openEditModal(2, 'Electric Bike', 899, 'Rider 3000', 'best Electric cycle on this range')">Edit</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                </td>
            </tr>
            <tr>
                <td>3</td>
                <td><img src="{{ asset('all_images/1726921053.jpg') }}" style="height: 60px;" class="rounded shadow-sm"></td>
                <td>Mountains Bike</td>
                <td>Rider 3000</td>
                <td>best Mountain cycle on this range</td>
                <td>₹999</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        onclick="openEditModal(3, 'Mountains Bike', 999, 'Rider 3000', 'best Mountain cycle on this range')">Edit</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                </td>
            </tr>
            <tr>
                <td>4</td>
                <td><img src="{{ asset('all_images/1726921094.jpg') }}" style="height: 60px;" class="rounded shadow-sm"></td>
                <td>Accessories</td>
                <td>hevan jacks</td>
                <td>hevan Jacks accessories</td>
                <td>₹1200</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        onclick="openEditModal(4, 'Accessories', 1200, 'hevan jacks', 'hevan Jacks accessories')">Edit</button>
                    <button class="btn btn-danger btn-sm">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- ADD PRODUCT MODAL -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content needs-validation" method="POST" action="{{ route('products.add') }}" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-2">
                <div class="col-md-12">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="productName" value="{{ old('productName') }}"
                        class="form-control @error('productName') is-invalid @enderror">
                    @error('productName') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price ₹</label>
                    <input type="number" name="productPrice" value="{{ old('productPrice') }}"
                        class="form-control @error('productPrice') is-invalid @enderror">
                    @error('productPrice') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" name="productDescription" value="{{ old('productDescription') }}"
                        class="form-control @error('productDescription') is-invalid @enderror">
                    @error('productDescription') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Select Category</label>
                    <select name="productCategory" class="form-select @error('productCategory') is-invalid @enderror">
                        <option value="" disabled selected>Select Category</option>
                        <option {{ old('productCategory') == 'City Bikes' ? 'selected' : '' }}>City Bikes</option>
                        <option {{ old('productCategory') == 'Mountain Bikes (MTB)' ? 'selected' : '' }}>Mountain Bikes (MTB)</option>
                        <option {{ old('productCategory') == 'Electric Bikes (e-Bikes)' ? 'selected' : '' }}>Electric Bikes (e-Bikes)</option>
                        <option {{ old('productCategory') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                    </select>
                    @error('productCategory') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Upload Product Image</label>
                    <input type="file" name="productFile" class="form-control @error('productFile') is-invalid @enderror">
                    @error('productFile') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT PRODUCT MODAL -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content needs-validation" method="POST" action="{{ route('products.update') }}" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="product_id" id="editProductId" value="{{ old('product_id') }}">

            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-2">
                <div class="col-md-12">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="productName" id="editName" class="form-control @error('productName') is-invalid @enderror"
                        value="{{ old('productName') }}" required>
                    @error('productName') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price ₹</label>
                    <input type="number" name="productPrice" id="editPrice" class="form-control @error('productPrice') is-invalid @enderror"
                        value="{{ old('productPrice') }}" required>
                    @error('productPrice') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" name="productDescription" id="editDescription"
                        class="form-control @error('productDescription') is-invalid @enderror" value="{{ old('productDescription') }}">
                    @error('productDescription') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Category</label>
                    <select name="productCategory" id="editCategory" class="form-select @error('productCategory') is-invalid @enderror" required>
                        <option disabled selected value="">Select Category</option>
                        <option {{ old('productCategory') == 'City Bikes' ? 'selected' : '' }}>City Bikes</option>
                        <option {{ old('productCategory') == 'Mountain Bikes (MTB)' ? 'selected' : '' }}>Mountain Bikes (MTB)</option>
                        <option {{ old('productCategory') == 'Electric Bikes (e-Bikes)' ? 'selected' : '' }}>Electric Bikes (e-Bikes)</option>
                        <option {{ old('productCategory') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                    </select>
                    @error('productCategory') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Upload Product Image</label>
                    <input type="file" name="productFile" class="form-control @error('productFile') is-invalid @enderror">
                    @error('productFile') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="modal-footer">
                <input type="submit" class="btn btn-primary w-100" value="Update Product">
            </div>
        </form>
    </div>
</div>


<script>
    function openEditModal(id, name, price, description, category) {
        document.getElementById('editProductId').value = id;
        document.getElementById('editName').value = name;
        document.getElementById('editPrice').value = price;
        document.getElementById('editDescription').value = description;
        document.getElementById('editCategory').value = category;

        var editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
        editModal.show();
    }

    @if($errors -> any() && old('product_id'))
    document.addEventListener("DOMContentLoaded", function() {
        new bootstrap.Modal(document.getElementById('editProductModal')).show();
    });
    @elseif($errors -> any())
    document.addEventListener("DOMContentLoaded", function() {
        new bootstrap.Modal(document.getElementById('addProductModal')).show();
    });
    @endif
</script>

@endsection