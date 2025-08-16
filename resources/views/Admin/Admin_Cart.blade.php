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
            margin-top: 50px;
            text-align: center;
            color: #2c3e50;
        }

        .order-table {
            background-color: #fff;
            border-radius: 15px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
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

        .order-table th, .order-table td {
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
            width: 120px;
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

    <h2 class="mt-5">Cart</h2>
    <div class="order-table mt-3">
        <div class="table-header">

        </div>
        <table>
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Email</th>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Total (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cartBody">
                <!-- Sample Cart Items -->
                <tr data-price="4999">
                    <td class="srno">1</td>
                    <td>priyal@example.com</td>
                    <td><img src="{{ asset('all_images/1725943801.jpg') }}" width="60" height="60"></td>
                    <td>City Bike</td>
                    <td class="price">4999</td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQty(this, -1)">-</button>
                        <span class="mx-2 qty">1</span>
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQty(this, 1)">+</button>
                    </td>
                    <td class="item-total">4999</td>
                    <td><button class="btn btn-sm btn-danger" onclick="removeItem(this)">Remove</button></td>
                </tr>
                <tr data-price="2999">
                    <td class="srno">2</td>
                    <td>riya@example.com</td>
                    <td><img src="{{ asset('all_images/1725943801.jpg') }}" width="60" height="60"></td>
                    <td>MTB Helmet</td>
                    <td class="price">2999</td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQty(this, -1)">-</button>
                        <span class="mx-2 qty">2</span>
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQty(this, 1)">+</button>
                    </td>
                    <td class="item-total">5998</td>
                    <td><button class="btn btn-sm btn-danger" onclick="removeItem(this)">Remove</button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="6" class="text-end">Total Amount:</td>
                    <td colspan="2" id="grandTotal">₹10,997</td>
                </tr>
    </tfoot>

    </tbody>

        </table>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        updateGrandTotal();
        updateSrNo();
    });

    function updateQty(btn, delta) {
        const row = btn.closest('tr');
        const qtyEl = row.querySelector('.qty');
        let qty = parseInt(qtyEl.textContent);
        qty = Math.max(1, qty + delta);
        qtyEl.textContent = qty;

        const price = parseInt(row.dataset.price);
        row.querySelector('.item-total').textContent = formatCurrency(price * qty);
        updateGrandTotal();
    }

    function removeItem(btn) {
        btn.closest('tr').remove();
        updateGrandTotal();
        updateSrNo();
    }

    function updateGrandTotal() {
        let grand = 0;
        document.querySelectorAll('#cartBody tr').forEach(row => {
            const price = parseInt(row.dataset.price);
            const qty = parseInt(row.querySelector('.qty').textContent);
            grand += price * qty;
        });
        document.getElementById('grandTotal').textContent = formatCurrency(grand);
        document.getElementById('emptyCartMsg').style.display = document.querySelectorAll('#cartBody tr').length === 0 ? 'block' : 'none';
    }

    function updateSrNo() {
        const rows = document.querySelectorAll('#cartBody tr');
        rows.forEach((row, index) => {
            row.querySelector('.srno').textContent = index + 1;
        });
    }

    function formatCurrency(amount) {
        return '₹' + amount.toLocaleString('en-IN');
    }
</script>
@endsection