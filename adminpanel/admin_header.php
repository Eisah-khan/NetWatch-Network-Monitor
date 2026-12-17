<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NetWatch Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    .navbar-main {
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      border-bottom-left-radius: 24px;
      border-bottom-right-radius: 24px;
      box-shadow: 0 8px 16px rgba(102,126,234,0.09);
      padding-top: 0.3rem;
      padding-bottom: 0.3rem;
    }
    .navbar-secondary {
      background: linear-gradient(90deg, #1c2d61 0%, #667eea 100%);
      border-bottom-left-radius: 18px;
      border-bottom-right-radius: 18px;
      box-shadow: 0 2px 8px rgba(76, 110, 245, 0.07);
      font-weight: 600;
      letter-spacing: 0.04em;
    }
    .navbar-brand img {
      height: 48px;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(102,126,234,0.12);
    }
    .navbar-nav .nav-link {
      color: #fff !important;
      font-size: 1.07rem;
      padding: 0.7rem 1.2rem;
      border-radius: 7px;
      transition: background 0.15s, color 0.15s;
      position: relative;
    }
    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
      background: #10c2dd;
      color: #fff !important;
      font-weight: 700;
    }
    .navbar-nav .nav-link:after {
      content: '';
      display: inline-block;
      margin-left: 0.4em;
      width: 7px;
      height: 7px;
      background: #fff;
      border-radius: 50%;
      opacity: 0.17;
      vertical-align: middle;
    }
    .navbar-nav .nav-link:last-child:after { display: none; }
    .btn-logout {
      background: #fff !important;
      color: #10c2dd !important;
      font-weight: 600;
      border-radius: 9px;
      padding: 7px 20px;
      margin-left: 5px;
      transition: box-shadow 0.15s, color 0.15s;
      box-shadow: 0 2px 10px rgba(102,126,234,0.09);
      border: none;
    }
    .btn-logout:hover {
      color: #fff !important;
      background: #10c2dd !important;
      border: none;
    }
    @media (max-width: 767px) {
      .navbar-main, .navbar-secondary {
        border-radius: 0;
      }
      .navbar-brand img {
        height: 36px;
      }
      .navbar-nav .nav-link {
        font-size: 1rem;
        padding: 0.5rem 1rem;
      }
    }
  </style>
</head>
<body>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-main">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php" title="NetWatch Admin Home">
      <img src="../images/logo.png" alt="NetWatch Logo">
    </a>
    <div class="d-flex ms-auto">
      <a href="admin_logout.php" class="btn btn-logout">Logout</a>
    </div>
  </div>
</nav>

<!-- Secondary Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-secondary">
  <div class="container-fluid justify-content-center">
    <ul class="navbar-nav d-flex flex-row gap-4 mb-2 mb-lg-0">
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php') echo ' active'; ?>" href="admin_dashboard.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'admin_website_approval.php') echo ' active'; ?>" href="admin_website_approval.php">Website Information</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'admin_user.php') echo ' active'; ?>" href="admin_user.php">User Information</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'admin_payments.php') echo ' active'; ?>" href="admin_payments.php">Payment Record</a>
      </li>
      
    </ul>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>