<?php
session_start();
$conn = new mysqli("localhost", "root", "", "netwatch");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// User info for summary card
$userQ = $conn->prepare("SELECT Username, credit_points FROM register WHERE Id = ?");
$userQ->bind_param("i", $userId);
$userQ->execute();
$userR = $userQ->get_result();
$userinfo = $userR->fetch_assoc();

// Visit History (user as a visitor)
$visitStmt = $conn->prepare("SELECT v.website_id, w.name, w.url, v.duration_seconds, w.created_at 
    FROM visits v
    JOIN websites w ON v.website_id = w.web_id
    WHERE v.visitor_id = ?
    ORDER BY w.created_at DESC LIMIT 20");
$visitStmt->bind_param("i", $userId);
$visitStmt->execute();
$visitResult = $visitStmt->get_result();

// Payment History (Detailed)
$payStmt = $conn->prepare("SELECT plan, amount, cardholder_name, card_number_last4, payment_date
    FROM payment_history WHERE user_id = ? ORDER BY payment_date DESC LIMIT 20");
$payStmt->bind_param("i", $userId);
$payStmt->execute();
$payResult = $payStmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>History & Activity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #e0ecff 60%, #fbeeff 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background-size: 200% 200%;
            animation: gradientMove 10s ease-in-out infinite;
        }
        @keyframes gradientMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
        .main-dashboard {
            width: 90vw;
            margin: 40px auto;
            padding: 34px 28px 32px 28px;
            border-radius: 32px;
            background: rgba(255,255,255,0.93);
            box-shadow: 0 12px 48px 0 rgba(80,100,180,0.14), 0 2px 14px 0 rgba(60,72,90,0.09);
            backdrop-filter: blur(12px);
            position: relative;
            max-width: 1100px;
        }
        .profile-card {
            background: linear-gradient(120deg,#6574cd 40%,#32c48d 100%);
            color: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 18px 0 #a2b6f520;
            padding: 26px 30px 18px 30px;
            margin-bottom: 34px;
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }
        .profile-info {
            flex: 1;
        }
        .profile-info h2 {
            font-weight: 900;
            margin: 0 0 3px 0;
            font-size: 2.1rem;
            letter-spacing: .04em;
        }
        .credit-pill {
            background: rgba(255,255,255,0.12);
            color: #fff;
            border-radius: 20px;
            font-size: 1.09em;
            padding: 7px 18px;
            font-weight: 700;
            letter-spacing: .02em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .history-section {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px #a2b6f51a;
            padding: 30px 20px 18px 20px;
            margin-bottom: 28px;
        }
        .history-title {
            font-size: 1.38rem;
            font-weight: bold;
            color: #10c2dd;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
            background: #f8f9fa;
            margin-bottom: 0;
        }
        .table thead th {
            font-weight: 700;
            letter-spacing: 0.03em;
            font-size: 1.03em;
        }
        .table-bordered > :not(caption) > * > * {
            border-width: 0 0 1.2px 0;
        }
        .alert-warning {
            border-radius: 10px;
            font-weight: 600;
            color: #856404;
            background: #fff3cd;
            border: none;
            margin-top: 12px;
        }
        @media (max-width: 700px) {
            .main-dashboard { padding: 1em 2vw 1em 2vw; }
            .profile-card { flex-direction: column; align-items: flex-start; gap: 14px; padding: 18px 10px 11px 10px;}
            .profile-info h2 { font-size: 1.15rem;}
            .history-section { padding: 18px 3px 13px 4px;}
            .history-title { font-size: 1.05em; }
            .table { font-size: 0.97em; }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="main-dashboard">
    <!-- User Profile/Summary Card -->
    <div class="profile-card mb-4">
        <div class="profile-info">
            <h2><i class="fa fa-user"></i> <?= htmlspecialchars($userinfo['Username']) ?></h2>
            <div class="credit-pill"><i class="fa-solid fa-coins"></i> Credits: <?= $userinfo['credit_points'] ?></div>
        </div>
        <div>
            <span style="font-size:1.03em;font-weight:500;">
                <i class="fa fa-history"></i> Account Activity History
            </span>
        </div>
    </div>

    <!-- Payment History (Detailed) -->
    <div class="history-section mb-4">
        <div class="history-title"><i class="fa-solid fa-credit-card"></i> Payment Details</div>
        <?php if ($payResult->num_rows > 0): ?>
            <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Cardholder</th>
                        <th>Card Last 4</th>
                        
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($row = $payResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['plan']) ?></td>
                            <td>$<?= $row['amount'] ?></td>
                            <td><?= htmlspecialchars($row['cardholder_name']) ?></td>
                            <td><?= htmlspecialchars($row['card_number_last4']) ?></td>
                            
                            <td><?= $row['payment_date'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No payment history found.</div>
        <?php endif; ?>
    </div>

    <!-- Website Visit Actions (as visitor) -->
    <div class="history-section mb-4">
        <div class="history-title"><i class="fa-solid fa-globe"></i> Your Website Visit History</div>
        <?php if ($visitResult->num_rows > 0): ?>
            <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-info">
                    <tr>
                        <th>#</th>
                        <th>Website</th>
                        <th>URL</th>
                        <th>Duration (s)</th>
                        <th>Visited At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($row = $visitResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><a href="<?= htmlspecialchars($row['url']) ?>" target="_blank"><?= htmlspecialchars($row['url']) ?></a></td>
                            <td><?= (int)$row['duration_seconds'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No recent website visits found.</div>
        <?php endif; ?>
    </div>

</div>

<?php include 'footer.php'; ?>
</body>
</html>