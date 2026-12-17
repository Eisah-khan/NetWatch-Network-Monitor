<?php
session_start();
// Admin rights check (ensure only admin can access)
if (!isset($_SESSION["admin_id"])) {
    echo "<script>alert('Unauthorized access. Please login as admin.'); window.location.href = 'admin_login.php';</script>";
    exit;
}

$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Total payment amount received
$total_payment_result = $conn->query("SELECT SUM(amount) AS total_amount FROM payment_history");
$total_payment = $total_payment_result->fetch_assoc()['total_amount'] ?? 0;

// Users with payments & last payment info
$users_payment_result = $conn->query("
    SELECT r.Id, r.Username, r.Email, 
           MAX(p.plan) as latest_plan, 
           MAX(p.payment_date) as last_payment_date, 
           SUM(p.amount) as total_paid
    FROM register r
    JOIN payment_history p ON r.Id = p.user_id
    GROUP BY r.Id
    ORDER BY total_paid DESC
");

// All payment transactions (for admin audit)
$all_payments_result = $conn->query("
    SELECT p.*, r.Username, r.Email 
    FROM payment_history p
    JOIN register r ON r.Id = p.user_id
    ORDER BY p.payment_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Payment Summary</title>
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
    .section-title {
      font-size: 25px;
      font-weight: 700;
      margin-bottom: 22px;
      color: #764ba2;
      margin-top: 20px;
      letter-spacing: .04em;
    }
    .user-payments-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
      gap: 32px;
    }
    .payment-card {
      background: #fff;
      border-radius: 19px;
      padding: 26px 24px 18px 24px;
      box-shadow: 0 8px 32px rgba(102,126,234,0.10);
      margin-bottom: 12px;
      min-width: 260px;
      border-left: 6px solid #10c2dd;
      transition: box-shadow 0.18s, transform 0.18s, border-color 0.18s;
      position: relative;
    }
    .payment-card:hover {
      transform: translateY(-5px) scale(1.018);
      box-shadow: 0 14px 32px rgba(16,194,221,0.15);
      border-left: 6px solid #764ba2;
    }
    .username {
      font-size: 1.18rem;
      font-weight: 700;
      color: #764ba2;
      margin-bottom: 2px;
    }
    .email {
      color: #10c2dd;
      font-size: 1.01rem;
      font-weight: 500;
      margin-bottom: 10px;
      word-break: break-all;
    }
    .info-row {
      font-size: 15.5px;
      margin-top: 6px;
      color: #555;
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .badge-plan {
      font-size: 13px;
      background: linear-gradient(90deg, #10c2dd 0%, #764ba2 100%);
      color: white;
      padding: 5px 12px;
      border-radius: 20px;
      font-weight: 600;
      letter-spacing: .03em;
      box-shadow: 0 2px 8px 0 rgba(102, 126, 234, 0.10);
      margin-left: 7px;
    }
    .table-responsive {
      margin-top: 25px;
      border-radius: 13px;
      background: #fff;
      box-shadow: 0 3px 13px #667eea0f;
      padding: 0 0 18px 0;
    }
    .table thead {
      background: #eceafd;
      color: #3d2682;
      font-weight: 700;
      font-size: 1.01rem;
    }
    .table tbody tr:hover {
      background: #f0f6ff;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .credit-card {
      letter-spacing: 2px;
      font-size: 13px;
      color: #444;
      font-weight: 500;
    }
    @media (max-width: 700px) {
      .main-dashboard { padding: 1.1em 0.7em 1em 0.7em;}
      .header { padding: 28px 0 10px 0; font-size: 1.07em;}
      .section-title { font-size: 1.08rem; margin-top: 7px;}
      .user-payments-grid { gap: 13px;}
      .payment-card { padding: 1.1em 0.7em 1em 0.7em; min-width: 0; }
      .table-responsive { padding: 0; font-size: 0.98em;}
    }
  </style>
</head>
<body>

<?php include("admin_header.php"); ?>

<div class="header">
  <h2 class="fw-bold" style="letter-spacing:.04em;"><i class="fa-solid fa-credit-card"></i> Payment Overview</h2>
  <p class="mb-0 fs-5 fw-medium">Total Amount Received: <strong>$ <?php echo number_format($total_payment, 2); ?></strong></p>
</div>

<div class="main-dashboard">

  <div class="section-title"><i class="fa-solid fa-users"></i> Users With Payments</div>
  <div class="user-payments-grid mb-4">
    <?php while ($user = $users_payment_result->fetch_assoc()): ?>
      <div class="payment-card">
        <div class="username"><i class="fa fa-user"></i> <?php echo htmlspecialchars($user['Username']); ?></div>
        <div class="email"><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($user['Email']); ?></div>
        <div class="info-row"><strong>Total Paid:</strong> $<?php echo number_format($user['total_paid'], 2); ?></div>
        <div class="info-row">
          <strong>Latest Plan:</strong>
          <span class="badge-plan"><?php echo ucfirst($user['latest_plan']) ?: 'N/A'; ?></span>
        </div>
        <div class="info-row">
          <strong>Last Payment:</strong> <?php echo $user['last_payment_date'] ? date("d M Y", strtotime($user['last_payment_date'])) : 'N/A'; ?>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <div class="section-title"><i class="fa-solid fa-file-invoice-dollar"></i> All Payment Transactions</div>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>User</th>
          <th>Email</th>
          <th>Plan</th>
          <th>Amount</th>
          <th>Cardholder</th>
          <th>Card (Last 4)</th>
          <th>Payment Date</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while ($p = $all_payments_result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($p['Username']); ?></td>
            <td><?php echo htmlspecialchars($p['Email']); ?></td>
            <td><span class="badge-plan"><?php echo htmlspecialchars($p['plan']); ?></span></td>
            <td>$<?php echo number_format($p['amount'],2); ?></td>
            <td><?php echo htmlspecialchars($p['cardholder_name'] ?: 'N/A'); ?></td>
            <td class="credit-card"><?php echo htmlspecialchars($p['card_number_last4'] ?: '----'); ?></td>
            <td><?php echo $p['payment_date'] ? date("d M Y h:i a", strtotime($p['payment_date'])) : 'N/A'; ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>