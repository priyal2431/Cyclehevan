<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Icon Sidebar with Hover Effect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons (Optional for better icons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body, html {
      height: 100%;
      margin: 0;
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

    .sidebar {
      width: 80px;
      background-color: #343a40;
      color: white;
      transition: width 0.3s;
      overflow: hidden;
    }

    .sidebar:hover {
      width: 220px;
    }

    .sidebar .nav-link {
      color: white;
      white-space: nowrap;
      display: flex;
      align-items: center;
      padding: 12px 16px;
      transition: background-color 0.2s;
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

    .content {
      flex-grow: 1;
      padding: 20px;
      background-color: #f8f9fa;
    }

    footer {
      background-color: #f1f1f1;
      padding: 15px;
      text-align: center;
    }

    /* Navbar */
    .navbar-brand {
      margin-left: auto;
    }

    .navbar-toggler {
      margin-right: auto;
    }

    @media (max-width: 768px) {
      .main {
        flex-direction: column;
      }

      .sidebar {
        width: 100% !important;
      }

      .sidebar:hover .nav-link span {
        opacity: 1;
      }
    }
  </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <button class="navbar-toggler order-1" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand order-2 ms-auto" href="#">MySite</a>

    <div class="collapse navbar-collapse order-3 w-100" id="topNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Help</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Wrapper -->
<div class="wrapper">
  <div class="main">
    <!-- Icon Sidebar -->
    <div class="sidebar d-flex flex-column">
      <a href="#" class="nav-link"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      <a href="#" class="nav-link"><i class="bi bi-person"></i><span>Profile</span></a>
      <a href="#" class="nav-link"><i class="bi bi-gear"></i><span>Settings</span></a>
      <a href="#" class="nav-link"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>

    <!-- Main Content -->
    <div class="content">
      <h2>Welcome to the Dashboard</h2>
      <p>This layout uses an icon-only sidebar with hover-reveal effect, and includes a top navbar and footer.</p>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    &copy; <?php echo date("Y"); ?> My Website. All rights reserved.
  </footer>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
