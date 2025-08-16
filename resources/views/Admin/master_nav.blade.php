<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Admin Dashboard')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    -->
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body,
    html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main {
      flex: 1;
      display: flex;
    }

    /* Top Navbar */
    .navbar {
      background-color: #ffffff;
      border-bottom: 1px solid #dee2e6;
    }

    .navbar-brand {
      font-weight: bold;
      color: #0d6efd !important;
    }

    /* Sidebar */
    .sidebar {
      width: 80px;
      background: linear-gradient(to bottom, #e6f4fa, #d4f1f9);
      color: #333;
      transition: width 0.3s;
      overflow: hidden;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
    }

    .sidebar:hover {
      width: 220px;
    }

    .sidebar .nav-link {
      color: #333;
      white-space: nowrap;
      display: flex;
      align-items: center;
      padding: 12px 16px;
      transition: background-color 0.2s, color 0.2s;
      font-weight: 500;
    }

    .sidebar .nav-link i {
      font-size: 1.2rem;
      width: 30px;
      text-align: center;
    }

    .sidebar .nav-link span {
      opacity: 0;
      margin-left: 8px;
      transition: opacity 0.3s;
    }

    .sidebar:hover .nav-link span {
      opacity: 1;
    }

    .sidebar .nav-link:hover {
      background-color: #cfe8f9;
      color: #0d6efd;
    }

    .sidebar .nav-link.active {
      background-color: #0d6efd;
      color: white;
    }

    .content {
      flex-grow: 1;
      padding: 20px;
      background: linear-gradient(to bottom, #f4fbfe, #ffffff);
    }

    footer {
      background-color: #f1f1f1;
      padding: 15px;
      text-align: center;
      border-top: 1px solid #dee2e6;
    }

    /* Mobile View */
    @media (max-width: 768px) {
      .main {
        flex-direction: column;
      }

      .sidebar {
        position: absolute;
        top: 56px;
        left: 0;
        height: 100vh;
        width: 220px;
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        z-index: 1050;
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .sidebar .nav-link span {
        opacity: 1;
      }

      .overlay {
        position: fixed;
        top: 56px;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1040;
        display: none;
      }

      .overlay.show {
        display: block;
      }
    }
  </style>
</head>

<body>

  <!-- Top Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <button class="navbar-toggler" type="button" id="sidebarToggle">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand " href="#">CycleHevan</a>
      <ul class="navbar-nav d-none d-lg-flex">
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/profile') }}">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}">Logout</a></li>
      </ul>
    </div>
  </nav>

  <div class="wrapper">
    <!-- Overlay for mobile sidebar -->
    <div class="overlay" id="overlay"></div>

    <div class="main">
      <!-- Sidebar -->
      <div class="sidebar d-flex flex-column" id="sidebarMenu">
        <a href="{{ url('/admin/index') }}" class="nav-link"><i class="bi bi-house-fill"></i><span>Dashboard</span></a>
        <a href="{{ url('/admin/admin_user') }}" class="nav-link"><i class="bi bi-people-fill"></i><span>Users</span></a>
        <a href="{{ url('/admin/Add_Products') }}" class="nav-link"><i class="bi bi-box-seam"></i><span>Products</span></a>
        <a href="{{ url('/admin/orders') }}" class="nav-link"><i class="bi bi-cart3"></i><span>Orders</span></a>
        <a href="{{ url('/admin/review') }}" class="nav-link"><i class="bi bi-chat-left-text"></i><span>Reviews</span></a>
        <a href="{{ url('/admin/categories') }}" class="nav-link"><i class="bi bi-tags"></i><span>Add Category</span></a>
        <a href="{{ url('/admin/cart') }}" class="nav-link"><i class="bi bi-cart"></i><span>Cart</span></a>
        <a href="{{ url('/admin/profile') }}" class="nav-link"><i class="bi bi-person-lines-fill"></i><span>Profile</span></a>

        <a href="{{ url('/login') }}" class="nav-link">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
        </a>

      </div>

      <!-- Content -->
      <div class="content">
        @yield('main_content')
      </div>
    </div>

    <footer>
      &copy; {{ date('Y') }} CycleHevan. All rights reserved.
    </footer>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('overlay');

    sidebarToggle.addEventListener('click', () => {
      sidebarMenu.classList.toggle('show');
      overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', () => {
      sidebarMenu.classList.remove('show');
      overlay.classList.remove('show');
    });
  </script>
</body>

</html>