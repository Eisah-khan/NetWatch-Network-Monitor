<?php
session_start();

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netwatch";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$loginError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $login_as = isset($_POST['login_as']) ? $_POST['login_as'] : 'user';

    if (empty($email) || empty($password)) {
        $loginError = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loginError = "Invalid email format.";
    } else {
        $encodedPassword = base64_encode($password);

        if ($login_as === "admin") {
            // Check admin table (change table/field names as per your admin table)
            $stmt = $conn->prepare("SELECT id, email FROM admin_users WHERE email = ? AND password = ?");
            $stmt->bind_param("ss", $email, $encodedPassword);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $admin = $result->fetch_assoc();
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                header("Location: adminpanel/admin_dashboard.php");
                exit;
            } else {
                $loginError = "Invalid email or password.";
            }
            $stmt->close();
        } else {
            // User login (as before)
            $stmt = $conn->prepare("SELECT Id, Email FROM register WHERE Email = ? AND Password = ?");
            $stmt->bind_param("ss", $email, $encodedPassword);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $_SESSION['user_id'] = $user['Id'];
                $_SESSION['email'] = $user['Email'];
                header("Location: maindashboard.php");
                exit;
            } else {
                $loginError = "Invalid email or password.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | NetWatch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body { background: linear-gradient(135deg, #667eea, #764ba2); min-height: 100vh; font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif; letter-spacing: 0.01em; display: flex; align-items: center; justify-content: center; }
    .login-card { background: #fff; padding: 37px 34px 32px 34px; border-radius: 20px; box-shadow: 0 8px 32px rgba(102,126,234,0.17); width: 100%; max-width: 410px; animation: fadeInUp 1.1s;}
    .login-card h2 { color: #764ba2; font-weight: 800; letter-spacing: 1px; margin-bottom: 1.7rem; text-shadow: 0 2px 12px rgba(118,75,162,0.09);}
    .form-label { color: #667eea; font-weight: 600; letter-spacing: 0.04em;}
    .form-control { border-radius: 8px; border: 1.5px solid #eaecef; font-weight: 500; font-size: 1.07rem; transition: box-shadow 0.18s;}
    .form-control:focus { box-shadow: 0 2px 16px 0 rgba(102, 126, 234, 0.13); border-color: #764ba2;}
    .btn-sky { background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%); border: none; color: #fff; font-weight: 700; font-size: 1.1rem; border-radius: 8px; box-shadow: 0 2px 10px 0 rgba(102, 126, 234, 0.10); transition: background 0.22s, box-shadow 0.22s; padding: 10px 0;}
    .btn-sky:hover, .btn-sky:focus { background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); box-shadow: 0 6px 24px 0 rgba(118, 75, 162, 0.18); color: #fff;}
    .sky-link { color: #10c2dd; text-decoration: none; font-weight: 600; transition: color 0.2s;}
    .sky-link:hover, .sky-link:focus { color: #764ba2; text-decoration: underline;}
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(32px);} to   { opacity: 1; transform: translateY(0);}}
    @media (max-width: 540px) { .login-card { padding: 1em 0.7em 1em 0.7em; min-width: 0; } }
  </style>
</head>
<body>

  <div class="login-card">
    <h2 class="text-center mb-4">Login</h2>
    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Login As</label>
        <select name="login_as" class="form-control" required>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn btn-sky w-100">Login</button>
      <div class="text-center mt-3">
        <a href="register.php" class="sky-link">Don't have an account? Sign up</a>
      </div>
    </form>
  </div>

<?php if (!empty($loginError)) : ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  Swal.fire({
    icon: 'error',
    title: 'Login Failed',
    text: '<?php echo $loginError; ?>',
    confirmButtonColor: '#764ba2'
  });
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>