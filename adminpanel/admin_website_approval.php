<?php
$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$query = "
    SELECT w.*, r.Username, r.Email
    FROM websites w
    JOIN register r ON w.Id = r.Id
    ORDER BY w.created_at DESC
";
$result = $conn->query($query);

function userInitials($name) {
    $parts = explode(' ', trim($name));
    return strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : ''));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Website Approval</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(120deg, #e0e7ff 0%, #f0f4f8 100%);
      min-height: 100vh;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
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
    .approval-header {
      font-size: 2.2rem;
      font-weight: 800;
      color: #4053a9;
      letter-spacing: .04em;
      margin-bottom: 36px;
      text-align: center;
      text-shadow: 0 1px 8px #a2b6f530;
    }
    .websites-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(370px, 1fr));
      gap: 32px;
    }
    .website-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 28px 0 rgba(60,72,90,0.08), 0 2px 8px 0 rgba(50,196,141,0.07);
      padding: 2.5rem 2rem 1.6rem 2rem;
      position: relative;
      min-height: 240px;
      display: flex;
      flex-direction: column;
      gap: 7px;
      overflow: hidden;
      border-left: 10px solid #f5d142;
      transition: box-shadow 0.13s, transform 0.12s, border-color 0.17s, background 0.13s;
    }
    .website-card.approved { border-left: 10px solid #32c48d; background: #f7fff9; }
    .website-card.rejected { border-left: 10px solid #e74c3c; background: #fff5f5; }
    .website-card.pending { border-left: 10px solid #f5d142; background: #fffbe5; }
    .website-card:hover {
      box-shadow: 0 18px 60px 0 rgba(101,116,205,0.13), 0 8px 28px 0 rgba(118, 75, 162, 0.11);
      transform: scale(1.015) translateY(-2px);
    }
    .status-badge {
      position: absolute;
      top: 18px;
      left: 18px;
      z-index: 2;
      padding: 5px 18px 5px 13px;
      border-radius: 17px 15px 17px 2px;
      font-weight: 700;
      font-size: 1.02rem;
      display: flex;
      align-items: center;
      gap: 8px;
      letter-spacing: 0.4px;
      box-shadow: 0 2px 7px #a2b6f513;
    }
    .status-approved { background: #32c48d; color: #fff; }
    .status-rejected { background: #e74c3c; color: #fff; }
    .status-pending  { background: #f5d142; color: #444; }
    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(120deg,#a2b6f5 50%,#6574cd 100%);
      color: #fff;
      font-size: 1.21rem;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 13px;
      box-shadow: 0 1px 7px #6574cd19;
      float: left;
    }
    .web-title {
      font-size: 1.22rem;
      font-weight: 800;
      color: #4053a9;
      margin-bottom: 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .web-url {
      color: #10c2dd;
      font-weight: 600;
      font-size: 1.07rem;
      text-decoration: underline;
      word-break: break-all;
    }
    .user-info {
      color: #555b75;
      font-size: 1.03rem;
      margin-bottom: 2px;
      display: flex;
      align-items: center;
      gap: 7px;
    }
    .user-info b { font-weight: 700; color: #4053a9;}
    .card-details {
      margin-left: 53px;
    }
    .card-actions {
      margin-top: 23px;
      display: flex;
      gap: 18px;
    }
    .btn-approve, .btn-reject {
      padding: 8px 28px;
      font-weight: 800;
      font-size: 1.08rem;
      border-radius: 8px;
      border: none;
      box-shadow: 0 2px 12px #a2b6f520;
      display: flex; align-items: center; gap: 8px;
      opacity: 0.98;
      transition: background 0.18s, transform 0.12s, opacity 0.17s;
    }
    .btn-approve {
      background: linear-gradient(90deg, #32c48d 0%, #6574cd 100%);
      color: #fff;
    }
    .btn-approve:hover { background: linear-gradient(90deg, #10c2dd 0%, #32c48d 100%); transform: scale(1.06);}
    .btn-reject {
      background: linear-gradient(90deg, #f5d142 0%, #e74c3c 100%);
      color: #fff;
    }
    .btn-reject:hover { background: linear-gradient(90deg, #e74c3c 0%, #f5d142 100%); transform: scale(1.06);}
    @media (max-width: 600px) {
      .main-dashboard { padding: 1.1rem 0.7rem 1rem 0.7rem;}
      .website-card { padding: 1.1rem 0.7rem 1rem 0.7rem;}
      .websites-grid { gap: 13px;}
      .card-details { margin-left: 0;}
      .user-avatar { margin-right: 7px; width:33px; height:33px; font-size: 1rem;}
      .web-title { font-size: 1.07rem;}
    }
  </style>
</head>
<body>
<?php include("admin_header.php"); ?>
  <div class="main-dashboard">
    <div class="approval-header">
      <i class="fa-solid fa-shield-halved"></i> Website Approval Panel
    </div>
    <?php if ($result->num_rows > 0): ?>
      <div class="websites-grid">
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php
          $statusClass = "pending";
          if ($row['approved'] == 1) $statusClass = "approved";
          elseif ($row['approved'] == -1) $statusClass = "rejected";
        ?>
        <div class="website-card <?= $statusClass ?>">
          <div class="status-badge status-<?= $statusClass ?>">
            <?php
              if ($row['approved'] == 1) echo '<i class="fa fa-check"></i> Approved';
              elseif ($row['approved'] == -1) echo '<i class="fa fa-times"></i> Rejected';
              else echo '<i class="fa fa-hourglass-half"></i> Pending';
            ?>
          </div>
          <div style="display:flex; align-items:center;">
            <span class="user-avatar" title="<?php echo htmlspecialchars($row['Username']); ?>">
              <?php echo userInitials($row['Username']); ?>
            </span>
            <div class="card-details w-100">
              <div class="web-title">
                <i class="fa-solid fa-globe"></i>
                <?php echo htmlspecialchars($row['name']); ?>
              </div>
              <a href="<?php echo htmlspecialchars($row['url']); ?>" class="web-url" target="_blank">
                <?php echo htmlspecialchars($row['url']); ?>
              </a>
            </div>
          </div>
          <div class="user-info">
            <i class="fa-solid fa-user"></i>
            <b><?php echo htmlspecialchars($row['Username']); ?></b> (<?php echo htmlspecialchars($row['Email']); ?>)
          </div>
          <div class="user-info">
            <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($row['target_country']); ?> |
            <i class="fa-solid fa-industry"></i> <?php echo htmlspecialchars($row['target_industry']); ?>
          </div>
          <div class="user-info">
            <i class="fa-solid fa-calendar"></i> <?php echo date("d M Y, h:i a", strtotime($row['created_at'])); ?>
          </div>
          <?php if ($row['approved'] == 0): ?>
            <form method="POST" action="approve_website_action.php" class="card-actions">
              <input type="hidden" name="web_id" value="<?php echo $row['web_id']; ?>">
              <button type="submit" name="action" value="approve" class="btn-approve" title="Approve this website">
                <i class="fa fa-check"></i> Approve
              </button>
              <button type="submit" name="action" value="reject" class="btn-reject" title="Reject this website">
                <i class="fa fa-times"></i> Reject
              </button>
            </form>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-info text-center">No websites found.</div>
    <?php endif; ?>
  </div>
<?php include("admin_footer.php"); ?>
</body>
</html>
<?php $conn->close(); ?>