@extends('Admin.master_nav')

@section('title', 'City bikes')

@section('main_content')
<style>
    body {
        background-color: #f0f2f5;
        font-family: 'Segoe UI', sans-serif;
    }

    h2 {
        font-weight: 700;
        margin-top: 50px;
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

    .btn-sm {
        font-size: 0.75rem;
        padding: 4px 10px;
        margin-left: 5px;
    }

    @media (max-width: 768px) {
        .order-table .table-header {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>

<h2 class="mt-5">Manage Orders</h2>

<div class="order-table mt-3">
    <div class="table-header">
        <div></div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addOrderModal">+ Add Order</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>Sr.no</th>
                <th>image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            {{-- Sample Row --}}
            <tr>
                <td>1</td>
                <td><img src="all_images/1725943801.jpg" alt=""></td>
                <td>Bike</td>
                <td>Bike Description</td>
                <td>1000</td>
                <td>
                    <button class="btn btn-sm btn-warning editbtn"
                        data-name="Bike"
                        data-description="Bike Description"
                        data-price="1000"
                        data-bs-toggle="modal"
                        data-bs-target="#editOrderModal">Edit</button>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Add Order Modal -->
<div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="#" id="addOrderForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="addName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="addName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="addDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="addDescription" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addPrice" class="form-label">Price</label>
                        <input type="number" class="form-control" id="addPrice" name="price" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Order</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="#" id="editOrderForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="editName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editDescription" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editPrice" class="form-label">Price</label>
                        <input type="number" class="form-control" id="editPrice" name="price" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Order</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Populate Edit Modal from button data
    document.addEventListener("DOMContentLoaded", function () {
        const editButtons = document.querySelectorAll(".editbtn");
        editButtons.forEach(btn => {
            btn.addEventListener("click", function () {
                const name = this.dataset.name;
                const description = this.dataset.description;
                const price = this.dataset.price;

                document.getElementById("editName").value = name;
                document.getElementById("editDescription").value = description;
                document.getElementById("editPrice").value = price;
            });
        });
    });
</script>
@endsection
