
<?php

?>
<?php
 // <-- Add this
// Database connection
$conn = new mysqli("localhost", "root", "", "netwatch");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Default profile picture
$profile_pic = 'uploads/download.jpeg';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT ProfilePic FROM register WHERE Id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $pic_path = 'uploads/' . $row['ProfilePic'];
        if (!empty($row['ProfilePic']) && file_exists($pic_path)) {
            $profile_pic = $pic_path;
        }
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="NetWatch - Get free high-quality geo-targeted website traffic through our traffic exchange system. Join over 1M members.">
  <title>NetWatch</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons (for nav/profile icons) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
      font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
      letter-spacing: 0.01em;
    }
    .profile-image-circle {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0 2px 8px 0 rgba(102,126,234,0.13);
      border: 2px solid #fff;
      background: #fff;
    }
    .navbar-main {
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      box-shadow: 0 8px 16px rgba(102,126,234,0.09);
      border-bottom-left-radius: 24px;
      border-bottom-right-radius: 24px;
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
      transition: background-color 0.15s, color 0.15s;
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
    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 8px 32px 0 rgba(102,126,234,0.12);
      border: none;
      min-width: 165px;
    }
    .dropdown-item {
      font-weight: 600;
      color: #1c2d61;
      transition: background-color 0.15s, color 0.15s;
    }
    .dropdown-item:hover, .dropdown-item:focus {
      background: #764ba2;
      color: #fff;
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
      .dropdown-menu {
        min-width: 135px;
      }
    }
    .FlagImage[data-size=small] {
      height: 12px;
      width: 16px;
      margin-left: 10px;
    }
  </style>
</head>
<body>
<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-main">
  <div class="container-fluid">
    <a class="navbar-brand" href="maindashboard.php" title="NetWatch Home">
      <img src="./images/logo.png" alt="NetWatch Logo">
    </a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="User Menu">
          <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="User Profile" class="profile-image-circle me-1">
          <i class="bi bi-caret-down-fill text-white ms-1"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
          <li><a class="dropdown-item" href="History.php"><i class="bi bi-clock-history me-2"></i>History</a></li>
          <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
<!-- Secondary Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-secondary">
  <div class="container-fluid justify-content-center">
    <ul class="navbar-nav d-flex flex-row gap-4 mb-2 mb-lg-0">
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'maindashboard.php') echo ' active'; ?>" href="maindashboard.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'addwebiste.php') echo ' active'; ?>" href="addwebiste.php">Add Website</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'mywebiste.php') echo ' active'; ?>" href="mywebiste.php">Analyze Website</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo ' active'; ?>" href="about.php">About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo ' active'; ?>" href="contact.php">Contact Us</a>
      </li>
    </ul>
  </div>
</nav>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>