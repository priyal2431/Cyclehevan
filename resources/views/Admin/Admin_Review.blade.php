@extends('Admin.master_nav')

@section('title', 'Customer Reviews')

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

    <h2 class="mt-5">Customer Reviews</h2>
    <div class="order-table mt-3">
        <div class="table-header">
        </div>
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>User Name</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
            <td>#101</td>
            <td>Rahul Mehta</td>
            <td>★★★★☆</td>
            <td>Great quality product, loved it!</td>
            <td>2025-07-20</td>
            <td>
                <button class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>
        <tr>
            <td>#102</td>
            <td>Anita Shah</td>
            <td>★★★☆☆</td>
            <td>Good, but delivery was late.</td>
            <td>2025-07-19</td>
            <td>
                <button class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>
        <tr>
            <td>#103</td>
            <td>Vikram Patel</td>
            <td>★★★★★</td>
            <td>Perfect fit, highly recommend!</td>
            <td>2025-07-18</td>
            <td>
                <button class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>
        <tr>
            <td>#104</td>
            <td>Neha Desai</td>
            <td>★★☆☆☆</td>
            <td>Not as described, poor fabric.</td>
            <td>2025-07-17</td>
            <td>
                <button class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>
            </tbody>
        </table>
    </div>
@endsection