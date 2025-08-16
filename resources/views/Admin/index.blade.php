@extends('Admin.master_nav')

@section('title', 'Dashboard')

@section('main_content')

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

    .card-custom {
        background: linear-gradient(135deg, #4e54c8, #8f94fb);
        color: white;
        border-radius: 18px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
    }

    .card-body {
        padding: 30px;
        text-align: center;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .card-text {
        font-size: 2.2rem;
        font-weight: 700;
    }

    .order-table {
        background-color: #fff;
        border-radius: 15px;
        overflow-x: auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-top: 40px;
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
        background-color: #4e54c8;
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
    }

    canvas {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 20px;
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 20px;
        }

        .card-text {
            font-size: 1.8rem;
        }

        canvas {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container py-5">
    <!-- Cards Section -->
    <div class="row g-4 mb-5">
        <div class="col-12 col-md-4">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="card-title">Total Sales 📈</div>
                    <div class="card-text">₹125,000</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="card-title">Users 👥</div>
                    <div class="card-text">1,542</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="card-title">Orders 🚚</div>
                    <div class="card-text">385</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    

    <!-- Order Table -->
    <h2 class="mt-5">Recent Orders</h2>
    <div class="order-table mt-3">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User Email</th>
                    <th>Product</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#1001</td>
                    <td>john@example.com</td>
                    <td>Cycle Helmet</td>
                    <td>10%</td>
                    <td>₹900</td>
                    <td>
                        <select class="form-control">
                            <option selected>Pending</option>
                            <option>Shipped</option>
                            <option>Delivered</option>
                            <option>Cancelled</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>#1002</td>
                    <td>jane@example.com</td>
                    <td>Gear Set</td>
                    <td>5%</td>
                    <td>₹2,350</td>
                    <td>
                        <select class="form-control">
                            <option>Pending</option>
                            <option selected>Shipped</option>
                            <option>Delivered</option>
                            <option>Cancelled</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>#1003</td>
                    <td>rohit@example.com</td>
                    <td>Cycle Tyres</td>
                    <td>0%</td>
                    <td>₹1,800</td>
                    <td>
                        <select class="form-control">
                            <option>Pending</option>
                            <option>Shipped</option>
                            <option selected>Delivered</option>
                            <option>Cancelled</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart Script -->
<script>
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Sales (in ₹)',
                data: [12000, 15000, 17000, 14000, 18000, 20000],
                fill: true,
                backgroundColor: 'rgba(78, 84, 200, 0.15)',
                borderColor: '#4e54c8',
                borderWidth: 2,
                tension: 0.3,
                pointBackgroundColor: '#4e54c8'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value;
                        }
                    }
                }
            }
        }
    });

    const userCtx = document.getElementById('userChart').getContext('2d');
    new Chart(userCtx, {
        type: 'doughnut',
        data: {
            labels: ['Admin', 'Customers', 'Vendors'],
            datasets: [{
                data: [10, 1200, 332],
                backgroundColor: ['#4e54c8', '#8f94fb', '#6366f1'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

@endsection
