
<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netwatch";
$conn = new mysqli($servername, $username, $password, $dbname);

$email = $_SESSION['email'];
$result = $conn->query("SELECT Id, Username, credit_points FROM register WHERE Email = '$email'");
$user = $result->fetch_assoc();
$user_id = $user['Id'];
$username = $user['Username'];
$my_credit_points = $user['credit_points'];

// Filters
$country = isset($_GET['country']) ? $conn->real_escape_string($_GET['country']) : '';
$industry = isset($_GET['industry']) ? $conn->real_escape_string($_GET['industry']) : '';
$device = isset($_GET['device']) ? $conn->real_escape_string($_GET['device']) : '';

// Website filters (only show websites whose owner's credit_points > 0, order by credit_points desc)
$where = "w.Id != '$user_id' AND w.approved = 1 AND r.credit_points > 0";
if ($country) $where .= " AND w.target_country = '$country'";
if ($industry) $where .= " AND w.target_industry = '$industry'";
if ($device) $where .= " AND w.device_type = '$device'";

// Other users' websites
$otherWebsites = [];
$sql = "SELECT w.web_id, w.name, w.url, w.target_country, w.target_industry, w.device_type, w.Id as owner_id, r.credit_points
        FROM websites w
        JOIN register r ON w.Id = r.Id
        WHERE $where
        ORDER BY r.credit_points DESC, w.web_id DESC
        LIMIT 100";
$res = $conn->query($sql);
while($row = $res->fetch_assoc()) {
    $otherWebsites[] = [
        'web_id' => $row['web_id'],
        'name' => $row['name'],
        'url' => $row['url'],
        'country' => $row['target_country'],
        'industry' => $row['target_industry'],
        'device' => $row['device_type'],
        'owner_id' => $row['owner_id'],
        'owner_credits' => $row['credit_points']
    ];
}

// Graph Data: Country
$countryCounts = [];
$q = "SELECT w.target_country, COUNT(*) as total
      FROM websites w
      JOIN register r ON w.Id = r.Id
      WHERE $where
      GROUP BY w.target_country";
$res2 = $conn->query($q);
while($row = $res2->fetch_assoc()) {
    $countryCounts[$row['target_country']] = $row['total'];
}

// Graph Data: Industry
$industryCounts = [];
$q = "SELECT w.target_industry, COUNT(*) as total
      FROM websites w
      JOIN register r ON w.Id = r.Id
      WHERE $where
      GROUP BY w.target_industry";
$res2 = $conn->query($q);
while($row = $res2->fetch_assoc()) {
    $industryCounts[$row['target_industry']] = $row['total'];
}

// Graph Data: Device
$deviceCounts = [];
$q = "SELECT w.device_type, COUNT(*) as total
      FROM websites w
      JOIN register r ON w.Id = r.Id
      WHERE $where
      GROUP BY w.device_type";
$res2 = $conn->query($q);
while($row = $res2->fetch_assoc()) {
    $deviceCounts[$row['device_type']] = $row['total'];
}

// User's own site stats
$sql = "SELECT SUM(visits) as total_visitors FROM websites WHERE Id = $user_id";
$res = $conn->query($sql);
$totalVisitors = $res->fetch_assoc()['total_visitors'] ?? 0;

$sql = "SELECT COUNT(DISTINCT website_id) as visited FROM visits WHERE visitor_id = $user_id";
$res = $conn->query($sql);
$websitesVisited = $res->fetch_assoc()['visited'] ?? 0;

$sql = "SELECT AVG(duration_seconds) as avg_time FROM visits WHERE visitor_id = $user_id";
$res = $conn->query($sql);
$avgSec = round($res->fetch_assoc()['avg_time'] ?? 0);
$avgVisitTime = $avgSec ? floor($avgSec/60) . "m " . ($avgSec%60) . "s" : "0m 0s";

// For dropdowns
$countryList = [];
$res = $conn->query("SELECT DISTINCT target_country FROM websites WHERE approved=1");
while($row = $res->fetch_assoc()) $countryList[] = $row['target_country'];
$industryList = [];
$res = $conn->query("SELECT DISTINCT target_industry FROM websites WHERE approved=1");
while($row = $res->fetch_assoc()) $industryList[] = $row['target_industry'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Main Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #e0ecff 50%, #fbeeff 100%);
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
            margin: 40px auto 40px auto;
            padding: 44px 38px 40px 38px;
            border-radius: 40px;
            background: rgba(255,255,255,0.55);
            box-shadow: 0 16px 64px 0 rgba(80,100,180,0.17), 0 2px 14px 0 rgba(60,72,90,0.07);
            backdrop-filter: blur(14px);
            position: relative;
        }
        .dashboard-title {
            font-size: 2.7rem;
            font-weight: 800;
            color: #2a345a;
            margin-bottom: 9px;
            letter-spacing: 1.3px;
            text-shadow: 0 2px 18px #b6c5e0cc;
        }
        .dashboard-subtitle {
            color: #6c7aad;
            font-size: 1.24rem;
            margin-bottom: 36px;
            font-weight: 500;
        }
        .dashboard-cards {
            display: flex;
            gap: 38px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }
        .dashboard-card {
            flex: 1;
            min-width: 240px;
            background: rgba(255,255,255,0.85);
            border-radius: 28px;
            box-shadow: 0 8px 36px 0 rgba(120,150,255,0.13), 0 2px 8px 0 rgba(60,72,90,0.05);
            padding: 36px 28px 25px 28px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
            transition: box-shadow 0.24s, transform 0.18s;
            cursor: pointer;
        }
        .dashboard-card:hover {
            box-shadow: 0 18px 40px 0 rgba(120,150,255,0.19), 0 10px 32px 0 rgba(60,72,90,0.12);
            transform: translateY(-4px) scale(1.045);
        }
        .dashboard-card .card-icon {
            font-size: 2.8rem;
            margin-bottom: 18px;
            background: linear-gradient(120deg,#a2b6f5,#6574cd 60%,#9be7d3 100%);
            color: #fff0;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 18px #a2b6f570);
            transition: filter 0.2s;
        }
        .dashboard-card:hover .card-icon {
            filter: drop-shadow(0 2px 18px #32c48d80);
        }
        .dashboard-card h3 {
            margin-bottom: 9px;
            font-size: 1.19rem;
            font-weight: 700;
            color: #4b5870;
            letter-spacing: 0.5px;
        }
        .card-value {
            font-size: 2.7rem;
            font-weight: bold;
            margin: 6px 0 12px;
            color: #232e52;
            letter-spacing: 1.9px;
        }
        .dashboard-card canvas {
            width: 100% !important;
            height: 40px !important;
            margin-top: 2px;
        }
        .filters-glass {
            background: rgba(247,250,255,0.85);
            border-radius: 21px;
            box-shadow: 0 2px 18px rgba(52,72,120,0.08);
            padding: 20px 22px 13px 22px;
            margin-bottom: 38px;
            display: flex;
            align-items: center;
            gap: 38px;
            flex-wrap: wrap;
            border: 1.5px solid #e2e8f0;
        }
        .filters-glass label {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 1.08rem;
            color: #33395a;
        }
        .filters-glass select, .filters-glass button {
            padding: 9px 18px;
            border-radius: 10px;
            border: 1.4px solid #bfc9e0;
            font-size: 1.05rem;
            background: #f5f7fb;
            transition: border 0.2s, box-shadow 0.2s;
        }
        .filters-glass select:focus {
            border-color: #6574cd;
            outline: none;
            box-shadow: 0 0 0 1.5px #a2b6f5;
        }
        .filters-glass button {
            background: linear-gradient(120deg,#6574cd 40%,#32c48d 100%);
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 800;
            letter-spacing: 0.2px;
            box-shadow: 0 2px 10px #a2b6f540;
            transition: background 0.28s, transform 0.18s, box-shadow 0.18s;
        }
        .filters-glass button:hover {
            background: linear-gradient(120deg,#4053a9,#32c48d 100%);
            transform: scale(1.05);
            box-shadow: 0 4px 18px #32c48d50;
        }
        .dashboard-middle-row,
        .dashboard-lower-row {
            display: flex;
            gap: 38px;
            margin-bottom: 38px;
            flex-wrap: wrap;
        }
        .dashboard-table,
        .dashboard-country-graph,
        .dashboard-industry-graph,
        .dashboard-device-graph {
            background: rgba(255,255,255,0.98);
            border-radius: 22px;
            box-shadow: 0 2px 18px rgba(100,120,150,0.09);
            padding: 32px 24px;
            flex: 1;
            min-width: 320px;
            overflow-x: auto;
        }
        .dashboard-table table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            font-size: 1.10rem;
            background: #f5f8ff;
            border-radius: 12px;
        }
        .dashboard-table th,
        .dashboard-table td {
            border-bottom: 1px solid #e9e9f2;
            padding: 12px 14px;
            text-align: left;
        }
        .dashboard-table th {
            background: #f2f6fe;
            color: #6574cd;
            font-weight: 800;
            letter-spacing: 0.3px;
        }
        .dashboard-table tr:last-child td {
            border-bottom: none;
        }
        .dashboard-table tr:hover td {
            background: #e9f1ff;
            transition: background 0.2s;
        }
        .dashboard-country-graph h4,
        .dashboard-industry-graph h4,
        .dashboard-device-graph h4,
        .dashboard-table h4 {
            margin-top: 0;
            color: #232e52;
            letter-spacing: 0.5px;
            margin-bottom: 22px;
            font-size: 1.21rem;
            font-weight: 700;
        }
        @media (max-width: 1100px) {
            .dashboard-cards, .dashboard-middle-row, .dashboard-lower-row { flex-direction: column; gap:22px;}
            .main-dashboard { padding: 18px 6vw;}
        }
        @media (max-width: 700px) {
            .main-dashboard { padding: 2vw 1vw;}
            .dashboard-title { font-size: 1.35rem;}
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <?php if ($my_credit_points <= 0): ?>
    <script>
    $(document).ready(function () {
        function showCreditAlert() {
           Swal.fire({
    icon: 'error',
    title: 'Credit Points Zero',
    html: "Now your website is <b>not visible to anyone</b>.<br>Upgrade your credit by payment or by visiting other websites.",
    showDenyButton: true,
    confirmButtonText: 'Go to Payment',
    denyButtonText: 'Visit to Earn',
    allowOutsideClick: false,
    allowEscapeKey: false
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'payment.php';
    }
    // If denied, just close alert and stay on page (user can visit/earn)
});
        }
        showCreditAlert();
        // setInterval(showCreditAlert, 120000); // Uncomment for repeated alert
    });
    </script>
    <?php endif; ?>

   <div class="main-dashboard">
        <div class="dashboard-title">
            <i class="fa-solid fa-gauge-high"></i><?php echo htmlspecialchars($username); ?>’s Dashboard 
        </div>
        <div class="dashboard-subtitle">
            Welcome, <?php echo htmlspecialchars($username); ?>! Here’s your analytics & activity.
        </div>
        <!-- Cards Section -->
        <div class="dashboard-cards">
            <div class="dashboard-card" style="box-shadow: 0 4px 28px 0 #a2b6f530;">
                <div class="card-icon"><i class="fa-solid fa-users"></i></div>
                <h3>Total Visitors</h3>
                <div class="card-value"><?php echo $totalVisitors; ?></div>
                <canvas id="visitorsMiniGraph"></canvas>
            </div>
            <div class="dashboard-card" style="box-shadow: 0 4px 28px 0 #32c48d30;">
                <div class="card-icon"><i class="fa-solid fa-globe"></i></div>
                <h3>Websites Visited</h3>
                <div class="card-value"><?php echo $websitesVisited; ?></div>
                <canvas id="visitedMiniGraph"></canvas>
            </div>
            <div class="dashboard-card" style="box-shadow: 0 4px 28px 0 #f5d14230;">
                <div class="card-icon"><i class="fa-solid fa-clock"></i></div>
                <h3>Avg. Visit Time</h3>
                <div class="card-value"><?php echo $avgVisitTime; ?></div>
                <canvas id="avgTimeMiniGraph"></canvas>
            </div>
            <div class="dashboard-card" style="box-shadow: 0 4px 28px 0 #f88c6c30;">
                <div class="card-icon"><i class="fa-solid fa-coins"></i></div>
                <h3>Credit Points</h3>
                <div class="card-value"><?php echo $my_credit_points; ?></div>
                <canvas id="creditMiniGraph"></canvas>
            </div>
        </div>

        <!-- Filters Glass Box -->
        <div class="filters-glass">
            <form method="get" id="dashboard-filters-form" style="display: flex; gap: 28px; flex-wrap: wrap;">
                <label>
                    <i class="fa-solid fa-earth-asia"></i> Country:
                    <select name="country">
                        <option value="">All</option>
                        <?php foreach($countryList as $c): ?>
                        <option value="<?php echo htmlspecialchars($c); ?>" <?php if($c == $country) echo "selected"; ?>><?php echo htmlspecialchars($c); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <i class="fa-solid fa-industry"></i> Industry:
                    <select name="industry">
                        <option value="">All</option>
                        <?php foreach($industryList as $i): ?>
                        <option value="<?php echo htmlspecialchars($i); ?>" <?php if($i == $industry) echo "selected"; ?>><?php echo htmlspecialchars($i); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <i class="fa-solid fa-mobile-screen"></i> Device:
                    <select name="device">
                        <option value="">All</option>
                        <option value="phone" <?php if($device=="phone") echo "selected"; ?>>Phone</option>
                        <option value="laptop" <?php if($device=="laptop") echo "selected"; ?>>Laptop</option>
                        <option value="tablet" <?php if($device=="tablet") echo "selected"; ?>>Tablet</option>
                    </select>
                </label>
                <button type="submit"><i class="fa-solid fa-filter"></i> Apply</button>
            </form>
        </div>

        <!-- Middle Section -->
        <div class="dashboard-middle-row">
            <!-- Other Websites Table -->
        <div class="dashboard-table">
            <h4><i class="fa-solid fa-list"></i> Other Websites</h4>
            <table>
                <thead>
                    <tr>
                        <th>Website Name</th>
                        <th>Website</th>
                        <th>Country</th>
                        <th>Industry</th>
                        <th>Device</th>
                        <th>Owner Credits</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($otherWebsites as $site): ?>
                  <tr>
                  <td><?= htmlspecialchars($site['name']) ?></td>
                  <td>
                    <a href="#"
                       class="visit-btn btn btn-sm btn-outline-primary ms-2"
                       data-url="<?= htmlspecialchars($site['url']) ?>"
                       data-webid="<?= $site['web_id'] ?>"
                       data-ownerid="<?= $site['owner_id'] ?>">
                      Visit Website
                    </a>
                  </td>
                  <td><?= htmlspecialchars($site['country']) ?></td>
                  <td><?= htmlspecialchars($site['industry']) ?></td>
                  <td><?= htmlspecialchars($site['device']) ?></td>
                  <td><?= htmlspecialchars($site['owner_credits']) ?></td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
         <!-- Country-wise Graph -->
            <div class="dashboard-country-graph">
                <h4><i class="fa-solid fa-flag"></i> Websites by Country</h4>
                <canvas id="countryBarChart"></canvas>
            </div>
        </div>

        <!-- Lower Section -->
        <div class="dashboard-lower-row">
            <!-- Industry Chart -->
            <div class="dashboard-industry-graph">
                <h4><i class="fa-solid fa-building"></i> Websites by Industry</h4>
                <canvas id="industryBarChart"></canvas>
            </div>
            <!-- Device Pie Chart -->
            <div class="dashboard-device-graph">
                <h4><i class="fa-solid fa-tablet-screen-button"></i> Device Type Distribution</h4>
                <canvas id="devicePieChart"></canvas>
            </div>
        </div>
                </div>

    <?php include 'footer.php'; ?>
<script>
var countryLabels = <?= json_encode(array_keys($countryCounts)) ?>;
var countryData = <?= json_encode(array_values($countryCounts)) ?>;
var industryLabels = <?= json_encode(array_keys($industryCounts)) ?>;
var industryData = <?= json_encode(array_values($industryCounts)) ?>;
var deviceLabels = <?= json_encode(array_keys($deviceCounts)) ?>;
var deviceData = <?= json_encode(array_values($deviceCounts)) ?>;
$(document).ready(function () {
$('.visit-btn').on('click', function(e){
    e.preventDefault();
    var url = $(this).data('url');
    if (!/^https?:\/\//i.test(url)) {
        url = 'https://' + url;
    }
    var webid = $(this).data('webid');
    var ownerid = $(this).data('ownerid');
    var win = window.open(url, "_blank");
    if (!win) {
        alert('Popup blocked! Please allow popups for this site.');
        return;
    }
    var start = Date.now();
    var seconds = 0;
    var timerInterval = null;

    Swal.fire({
        title: 'Stay on the website!',
        html: 'Time spent: <b><span id="visit-timer">0</span></b> seconds',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            // This will update every second
            timerInterval = setInterval(() => {
                seconds = Math.floor((Date.now() - start) / 1000);
                // Make sure the element exists before updating it
                var timerElem = document.getElementById('visit-timer');
                if(timerElem) timerElem.textContent = seconds;
            }, 1000);
        },
        willClose: () => {
            clearInterval(timerInterval);
        }
    });

    var closeCheck = setInterval(function(){
        if (win.closed) {
            clearInterval(closeCheck);
            Swal.close(); // Close the timer modal
            var duration = Math.floor((Date.now() - start) / 1000);
            if(duration >= 20){
                $.post('visit_complete.php', {
                    website_id: webid,
                    owner_id: ownerid,
                    duration: duration
                }, function(res){
                    if(res.status === 'ok'){
                        Swal.fire('Visit counted!','You earned credits.','success')
                        .then(()=>window.location.reload());
                    }else{
                        Swal.fire('Error',res.message || 'Could not record visit.','error');
                    }
                },'json');
            } else {
                Swal.fire('Stay at least 20 seconds!','Only visits of 20s+ are counted.','info');
            }
        }
    }, 800);
});

    // Card Mini Graphs (static, you can make them dynamic too if you want)
    new Chart(document.getElementById('visitorsMiniGraph').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                data: [12, 19, 3, 5, 2, 3, 7],
                backgroundColor: 'rgba(101,116,205,0.13)',
                borderColor: '#6574cd',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointRadius: 0
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: {display: false}, y: {display: false} } }
    });
    new Chart(document.getElementById('visitedMiniGraph').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                data: [6, 8, 2, 7, 4, 6, 5],
                backgroundColor: 'rgba(50,196,141,0.16)',
                borderColor: '#32c48d',
                borderWidth: 1.6
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: {display: false}, y: {display: false} } }
    });
    new Chart(document.getElementById('avgTimeMiniGraph').getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                data: [3, 4, 2, 5, 6, 3, 4],
                backgroundColor: 'rgba(245,209,66,0.19)',
                borderColor: '#f5d142',
                borderWidth: 2.2,
                fill: true,
                tension: 0.5,
                pointRadius: 0
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: {display: false}, y: {display: false} } }
    });
    new Chart(document.getElementById('creditMiniGraph').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                data: [1, 2, 1, 3, 2, 1, 2],
                backgroundColor: 'rgba(248,140,108,0.15)',
                borderColor: '#f88c6c',
                borderWidth: 1.4
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: {display: false}, y: {display: false} } }
    });

    // Dynamic Country Graph
    new Chart(document.getElementById('countryBarChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: countryLabels,
            datasets: [{
                label: 'Websites',
                data: countryData,
                backgroundColor: ['#6574cd','#32c48d','#f5d142','#f88c6c','#E57373','#81C784','#FFD54F','#64B5F6']
            }]
        },
        options: { responsive: true, indexAxis: 'x', plugins: { legend: {display: false} } }
    });

    // Dynamic Industry Graph
    new Chart(document.getElementById('industryBarChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: industryLabels,
            datasets: [{
                label: 'Websites',
                data: industryData,
                backgroundColor: ['#a2b6f5','#32c48d','#f5d142','#f88c6c','#E57373','#81C784','#FFD54F','#64B5F6']
            }]
        },
        options: { responsive: true, indexAxis: 'y', plugins: { legend: {display: false} } }
    });

    // Dynamic Device Graph
    new Chart(document.getElementById('devicePieChart').getContext('2d'), {
        type: 'pie',
        data: {
            labels: deviceLabels,
            datasets: [{
                data: deviceData,
                backgroundColor: ['#6574cd','#32c48d','#f5d142','#f88c6c','#E57373','#81C784','#FFD54F','#64B5F6']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: "right" } } }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>