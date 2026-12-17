<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.');
    window.location.href = 'login.php';</script>";
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = (int)$_SESSION['user_id'];

// Fetch user details
$sql = "SELECT * FROM register WHERE Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$user) {
    echo "<script>alert('User not found.');
    window.location.href = 'login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            padding: 40px 0;
        }
        .profile-form {
            max-width: 540px;
            margin: 3rem auto 0 auto;
            background: #fff;
            padding: 38px 28px 32px 28px;
            border-radius: 21px;
            box-shadow: 0 8px 32px rgba(102,126,234,0.11);
            animation: fadeInUp 1.1s;
        }
        .profile-img {
            border-radius: 50%;
            width: 104px;
            height: 104px;
            object-fit: cover;
            margin-bottom: 10px;
            box-shadow: 0 2px 14px 0 rgba(102,126,234,0.13);
            border: 2px solid #764ba2;
        }
        .btn-primary {
            background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
            border: none;
            font-weight: 600;
            font-size: 1.09rem;
            border-radius: 10px;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }
        .form-label {
            color: #764ba2;
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        .form-control {
            border-radius: 8px;
            border: 1.5px solid #eaecef;
            font-weight: 500;
            font-size: 1.08rem;
            transition: box-shadow 0.18s;
        }
        .form-control:focus {
            box-shadow: 0 2px 16px 0 rgba(102, 126, 234, 0.13);
            border-color: #764ba2;
        }
        h3.text-center {
            font-weight: 800;
            letter-spacing: .04em;
            color: #764ba2;
            margin-bottom: 30px;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(32px);}
            to   { opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-form">
        <h3 class="text-center mb-4">Update Your Profile</h3>
        <form method="POST" action="update_profile.php" enctype="multipart/form-data">
            <div class="mb-3 text-center">
                <img src="uploads/<?= !empty($user['ProfilePic']) ? htmlspecialchars($user['ProfilePic']) : 'default.png' ?>" alt="Profile Picture" class="profile-img">
                <div class="form-text">Current Profile Picture</div>
                <input type="file" name="profile_pic" class="form-control mt-2">
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($user['Username']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user['Email']) ?>" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- SweetAlert and Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['profile_updated']) && $_SESSION['profile_updated']): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Profile Updated',
        text: 'Your profile has been successfully updated!',
        confirmButtonColor: '#3085d6'
    }).then(() => {
        window.location.href = 'maindashboard.php';
    });
</script>
<?php unset($_SESSION['profile_updated']); endif; ?>

</body>
</html>