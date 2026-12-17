<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// DB Connection
$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Total users
$total_users = $conn->query("SELECT COUNT(*) as total FROM register")->fetch_assoc()['total'];

// All users
$users = $conn->query("SELECT Id, Username, Email FROM register");

// Helper: Initials for avatar
function userInitials($name) {
    $parts = explode(' ', trim($name));
    return strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : ''));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Users Overview</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      min-height: 100vh;
    }
    .main-dashboard {
      max-width: 1360px;
      margin: 36px auto 36px auto;
      padding: 38px 28px 36px 28px;
      border-radius: 32px;
      background: rgba(255,255,255,0.58);
      box-shadow: 0 16px 48px 0 rgba(52,72,120,0.13), 0 1.5px 12px 0 rgba(60,72,90,0.11);
      backdrop-filter: blur(6px);
      position: relative;
    }
    .header {
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      color: white;
      padding: 38px 0 16px 0;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.07);
      border-bottom-left-radius: 24px;
      border-bottom-right-radius: 24px;
      margin-bottom: 0;
    }
    .user-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
      gap: 35px;
      margin-top: 30px;
    }
    .user-card {
      background: #fff;
      border-radius: 22px;
      padding: 30px 28px 22px 28px;
      box-shadow: 0 8px 32px rgba(102,126,234,0.11);
      min-width: 270px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      position: relative;
      border-left: 7px solid #10c2dd;
      transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }
    .user-card:hover {
      transform: translateY(-7px) scale(1.022);
      box-shadow: 0 14px 32px rgba(16,194,221,0.17);
      border-left: 7px solid #764ba2;
    }
    .user-header {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 5px;
    }
    .user-avatar {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background: linear-gradient(120deg,#a2b6f5 50%,#6574cd 100%);
      color: #fff;
      font-size: 1.44rem;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 1px 9px #6574cd1b;
      border: 2px solid #fff;
    }
    .username {
      font-size: 1.36rem;
      font-weight: 800;
      color: #764ba2;
      margin-bottom: 2px;
      letter-spacing: 0.04em;
    }
    .email {
      color: #10c2dd;
      font-size: 1.02rem;
      font-weight: 600;
      margin-bottom: 5px;
      word-break: break-all;
    }
    .website-list {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 10px;
    }
    .website-card {
      background-color: #f8f9fa;
      border-left: 4px solid #10c2dd;
      border-radius: 8px;
      padding: 15px 20px;
      min-width: 245px;
      flex: 1 1 240px;
      box-shadow: 0 2px 10px rgba(16,194,221,0.08);
      transition: box-shadow 0.18s, border-color 0.14s;
      position: relative;
      margin-bottom: 6px;
    }
    .website-card:hover {
      box-shadow: 0 6px 20px rgba(16,194,221,0.13);
      border-left: 4px solid #764ba2;
    }
    .website-name {
      font-weight: 700;
      color: #764ba2;
      font-size: 1.08rem;
      margin-bottom: 2px;
      letter-spacing: 0.015em;
      display: flex;
      align-items: center;
      gap: 7px;
    }
    .website-url {
      color: #10c2dd;
      text-decoration: none;
      font-size: 0.96rem;
      word-break: break-all;
      font-weight: 500;
      transition: color 0.15s;
    }
    .website-url:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    .website-date {
      font-size: 0.91rem;
      color: #a2a2a2;
      margin-top: 4px;
      font-style: italic;
    }
    .text-muted {
      color: #a3a3a3 !important;
      font-size: 1.01rem;
      margin-top: 8px;
    }
    .delete-btn {
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      border: none;
      color: #fff;
      font-weight: 700;
      font-size: 1.06rem;
      border-radius: 8px;
      box-shadow: 0 2px 10px 0 rgba(102, 126, 234, 0.10);
      transition: background 0.22s, box-shadow 0.22s, transform 0.14s;
      padding: 9px 0;
      width: 100%;
      margin-top: 18px;
      letter-spacing: 0.01em;
      display: flex; align-items: center; justify-content: center; gap: 6px;
    }
    .delete-btn:hover {
      background: linear-gradient(90deg, #764ba2 0%, #10c2dd 100%);
      box-shadow: 0 4px 18px #764ba230;
      transform: scale(1.03);
    }
    @media (max-width: 700px) {
      .main-dashboard { padding: 1.1em 0.7em 1em 0.7em;}
      .header { padding: 28px 0 10px 0; font-size: 1.07em;}
      .user-grid { gap: 16px;}
      .user-card { padding: 1.1em 0.7em 1em 0.7em; min-width: 0;}
      .website-list { flex-direction: column; gap: 7px;}
      .user-avatar { width: 38px; height: 38px; font-size: 1.08rem;}
      .username { font-size: 1.08rem;}
      .website-card { min-width: 0; }
    }
  </style>
</head>
<body>
<?php include("admin_header.php"); ?>

<div class="header">
  <h2 class="fw-bold" style="letter-spacing:.04em;">Registered Users</h2>
  <p class="mb-0 fs-5 fw-medium">Total Users: <?php echo $total_users; ?></p>
</div>

<div class="main-dashboard">
  <div class="user-grid">
    <?php while ($user = $users->fetch_assoc()): ?>
      <div class="user-card">
        <div class="user-header">
          <span class="user-avatar" title="<?php echo htmlspecialchars($user['Username']); ?>">
            <?php echo userInitials($user['Username']); ?>
          </span>
          <div>
            <div class="username"><?php echo htmlspecialchars($user['Username']); ?></div>
            <div class="email"><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($user['Email']); ?></div>
          </div>
        </div>

        <?php
          $uid = $user['Id'];
          $stmt = $conn->prepare("SELECT name, url, created_at FROM websites WHERE Id = ?");
          $stmt->bind_param("i", $uid);
          $stmt->execute();
          $websites = $stmt->get_result();
        ?>

        <?php if ($websites->num_rows > 0): ?>
          <div class="website-list">
            <?php while ($site = $websites->fetch_assoc()): ?>
              <div class="website-card">
                <div class="website-name"><i class="fa fa-globe"></i> <?php echo htmlspecialchars($site['name']); ?></div>
                <a href="<?php echo htmlspecialchars($site['url']); ?>" class="website-url" target="_blank"><?php echo htmlspecialchars($site['url']); ?></a>
                <div class="website-date"><i class="fa fa-calendar"></i> Added: <?php echo date("d M Y", strtotime($site['created_at'])); ?></div>
              </div>
            <?php endwhile; ?>
          </div>
        <?php else: ?>
          <p class="text-muted mt-3"><i class="fa fa-info-circle"></i> No websites added by this user.</p>
        <?php endif; ?>

        <?php $stmt->close(); ?>

        <form method="POST" action="delete_user.php" onsubmit="return confirm('Are you sure you want to delete this user?');">
          <input type="hidden" name="user_id" value="<?php echo $user['Id']; ?>">
          <button type="submit" class="delete-btn"><i class="fa fa-trash"></i> Delete User</button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>