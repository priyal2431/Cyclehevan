@extends('Admin.master_nav')

@section('title', 'Manage Products')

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
        font-weight: 600;
        z-index: 1;
    }
    .order-table td.description-cell {
    max-width: 200px; /* adjust as needed */
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis
}


</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Products</h2>

    <form action="{{ route('products.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" value="{{ request('search') }}" 
               class="form-control me-2" placeholder="Search products...">
        <button type="submit" class="btn btn-outline-primary">Search</button>
    </form>

    <button class="btn btn-primary ms-3" data-bs-toggle="modal" data-bs-target="#addProductModal">+ Add Product</button>
</div>


@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif


<div class="order-table mt-3">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Category</th>
                <th>Product</th>
                <th>Description</th>
                <th>Stock</th>
                <th>Price (₹)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $product)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>
                    @if($product->image)
                    <img src="{{ asset('images/'.$product->image) }}" style="height:60px;" class="rounded shadow-sm">
                    @else
                    <span class="text-muted">No Image</span>
                    @endif
                </td>
                <td>{{ $product->category->name ?? 'N/A' }}</td>
                <td>{{ $product->name }}</td>
                <td class="description-cell" title="{{ $product->description }}">
    {{ $product->description }}
</td>

                <td>{{ $product->stock }}</td>
                <td>₹{{ number_format($product->price,2) }}</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        onclick="openEditModal({{ $product->id }}, '{{ $product->name }}', '{{ $product->price }}', '{{ $product->description }}', '{{ $product->category_id }}', '{{ $product->stock }}')">Edit</button>

                    <form action="{{ route('products.delete',$product->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted">No products found.</td>
            </tr>
            @endforelse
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
                    <input type="text" name="productName" value="{{ old('productName') }}" class="form-control @error('productName') is-invalid @enderror">
                    @error('productName') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price ₹</label>
                    <input type="number" name="productPrice" value="{{ old('productPrice') }}" class="form-control @error('productPrice') is-invalid @enderror">
                    @error('productPrice') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stock</label>
                    <input type="number" name="productstock" value="{{ old('productstock') }}" class="form-control @error('productstock') is-invalid @enderror">
                    @error('productstock') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <input type="text" name="productDescription" value="{{ old('productDescription') }}" class="form-control @error('productDescription') is-invalid @enderror">
                    @error('productDescription') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label">Select Category</label>
                    <select name="productCategory" class="form-select @error('productCategory') is-invalid @enderror">
                        <option value="" disabled selected>Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('productCategory')==$category->id ? 'selected':'' }}>{{ $category->name }}</option>
                        @endforeach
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
            <input type="hidden" name="product_id" id="editProductId">

            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-2">
                <div class="col-md-12">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="productName" id="editName" class="form-control @error('productName') is-invalid @enderror">
                    @error('productName') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price ₹</label>
                    <input type="number" name="productPrice" id="editPrice" class="form-control @error('productPrice') is-invalid @enderror">
                    @error('productPrice') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stock</label>
                    <input type="number" name="productstock" id="editStock" class="form-control @error('productstock') is-invalid @enderror">
                    @error('productstock') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <input type="text" name="productDescription" id="editDescription" class="form-control @error('productDescription') is-invalid @enderror">
                    @error('productDescription') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label">Select Category</label>
                    <select name="productCategory" id="editCategory" class="form-select @error('productCategory') is-invalid @enderror">
                        <option value="" disabled>Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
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
    function openEditModal(id, name, price, description, category_id, stock) {
        document.getElementById('editProductId').value = id;
        document.getElementById('editName').value = name;
        document.getElementById('editPrice').value = price;
        document.getElementById('editDescription').value = description;
        document.getElementById('editCategory').value = category_id;
        document.getElementById('editStock').value = stock;
        new bootstrap.Modal(document.getElementById('editProductModal')).show();
    }
    // Auto-open modal on validation errors
    @if($errors -> any() && old('product_id'))
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        new bootstrap.Modal(document.getElementById('editProductModal')).show();
    });
    </script>

    @elseif($errors -> any())
    document.addEventListener("DOMContentLoaded", function() {
        new bootstrap.Modal(document.getElementById('addProductModal')).show();
    });
    @endif
</script>

@endsection