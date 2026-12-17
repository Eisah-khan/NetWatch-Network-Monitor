<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netwatch";
$conn = new mysqli($servername, $username, $password, $dbname);

// --- Card Stats ---
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM register")->fetch_assoc()['total'];
$totalWebsites = $conn->query("SELECT COUNT(*) AS total FROM websites")->fetch_assoc()['total'];
$totalVisits = $conn->query("SELECT SUM(visits) AS total FROM websites")->fetch_assoc()['total'] ?? 0;
$approvedWebsites = $conn->query("SELECT COUNT(*) AS total FROM websites WHERE approved=1")->fetch_assoc()['total'];
$pendingWebsites = $conn->query("SELECT COUNT(*) AS total FROM websites WHERE approved=0")->fetch_assoc()['total'];
$rejectedWebsites = $conn->query("SELECT COUNT(*) AS total FROM websites WHERE approved=-1")->fetch_assoc()['total'];

// For filters and graphs
$countryList = [];
$res = $conn->query("SELECT DISTINCT target_country FROM websites WHERE approved=1");
while($row = $res->fetch_assoc()) $countryList[] = $row['target_country'];
$industryList = [];
$res = $conn->query("SELECT DISTINCT target_industry FROM websites WHERE approved=1");
while($row = $res->fetch_assoc()) $industryList[] = $row['target_industry'];

// For filtering
$country = isset($_GET['country']) ? $conn->real_escape_string($_GET['country']) : '';
$industry = isset($_GET['industry']) ? $conn->real_escape_string($_GET['industry']) : '';
$device = isset($_GET['device']) ? $conn->real_escape_string($_GET['device']) : '';

$where = "1=1";
if ($country) $where .= " AND w.target_country = '$country'";
if ($industry) $where .= " AND w.target_industry = '$industry'";
if ($device) $where .= " AND w.device_type = '$device'";

// For table: all websites with their total visitors
$websitesTable = [];
$sql = "SELECT w.web_id, w.name, w.url, w.target_country, w.target_industry, w.device_type, w.visits, r.Username 
        FROM websites w 
        JOIN register r ON w.Id = r.Id
        WHERE $where
        ORDER BY w.web_id DESC";
$res = $conn->query($sql);
while($row = $res->fetch_assoc()) $websitesTable[] = $row;

// For country, industry, device graphs
function countByField($conn, $field, $whereGraph="1=1") {
    $data = [];
    $sql = "SELECT $field AS f, COUNT(*) AS total FROM websites WHERE approved=1 AND $whereGraph GROUP BY $field";
    $res = $conn->query($sql);
    while($row = $res->fetch_assoc()) $data[$row['f']] = $row['total'];
    return $data;
}
$whereGraph = "1=1";
if ($country) $whereGraph .= " AND target_country = '$country'";
if ($industry) $whereGraph .= " AND target_industry = '$industry'";
if ($device) $whereGraph .= " AND device_type = '$device'";

$countryCounts = countByField($conn, 'target_country', $whereGraph);
$industryCounts = countByField($conn, 'target_industry', $whereGraph);
$deviceCounts = countByField($conn, 'device_type', $whereGraph);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            margin: 0;
            background: linear-gradient(120deg, #e0e7ff 0%, #f0f4f8 100%);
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
        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #232e52;
            margin-bottom: 6px;
            letter-spacing: 1.2px;
            text-shadow: 0 2px 16px #b6c5e0cc;
        }
        .dashboard-subtitle {
            color: #5d6d92;
            font-size: 1.19rem;
            margin-bottom: 32px;
        }
        .dashboard-cards {
            display: flex;
            gap: 32px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .dashboard-card {
            flex: 1;
            min-width: 220px;
            background: rgba(255,255,255,0.85);
            border-radius: 22px;
            box-shadow: 0 4px 26px 0 rgba(120,150,255,0.07), 0 1.5px 6px 0 rgba(60,72,90,0.05);
            padding: 32px 24px 22px 24px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
            transition: box-shadow 0.22s, transform 0.18s;
            cursor: pointer;
        }
        .dashboard-card:hover {
            box-shadow: 0 12px 34px 0 rgba(120,150,255,0.16), 0 4px 12px 0 rgba(60,72,90,0.07);
            transform: translateY(-3px) scale(1.035);
        }
        .dashboard-card .card-icon {
            font-size: 2.5rem;
            margin-bottom: 14px;
            color: #6574cd;
            background: linear-gradient(120deg,#a2b6f5,#6574cd 80%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .dashboard-card h3 {
            margin-bottom: 8px;
            font-size: 1.14rem;
            font-weight: 700;
            color: #4b5870;
        }
        .card-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 6px 0 13px;
            color: #232e52;
            letter-spacing: 1.5px;
        }
        .filters-glass {
            background: rgba(247,250,255,0.81);
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(52,72,120,0.05);
            padding: 17px 18px 10px 18px;
            margin-bottom: 33px;
            display: flex;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            border: 1.5px solid #e2e8f0;
        }
        .filters-glass label {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 1rem;
            color: #33395a;
        }
        .filters-glass select, .filters-glass button {
            padding: 8px 15px;
            border-radius: 8px;
            border: 1.1px solid #bfc9e0;
            font-size: 1rem;
            background: #f5f7fb;
        }
        .filters-glass button {
            background: linear-gradient(120deg,#6574cd 40%,#9db4f5 100%);
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 700;
        }
        .filters-glass button:hover {
            background: linear-gradient(120deg,#4053a9,#7c92d6 100%);
        }
        .dashboard-middle-row,
        .dashboard-lower-row {
            display: flex;
            gap: 32px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .dashboard-table,
        .dashboard-country-graph,
        .dashboard-industry-graph,
        .dashboard-device-graph {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(100,120,150,0.06);
            padding: 24px 20px;
            flex: 1;
            min-width: 320px;
            overflow-x: auto;
        }
        .dashboard-table table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 1.05rem;
            background: #f5f8ff;
            border-radius: 10px;
        }
        .dashboard-table th,
        .dashboard-table td {
            border-bottom: 1px solid #e9e9f2;
            padding: 10px 12px;
            text-align: left;
        }
        .dashboard-table th {
            background: #f2f6fe;
            color: #6574cd;
            font-weight: 700;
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
            margin-bottom: 18px;
            font-size: 1.16rem;
        }
        @media (max-width: 1100px) {
            .dashboard-cards, .dashboard-middle-row, .dashboard-lower-row { flex-direction: column; gap:18px;}
            .main-dashboard { padding: 18px 6vw;}
        }
        @media (max-width: 700px) {
            .main-dashboard { padding: 2vw 1vw;}
            .dashboard-title { font-size: 1.35rem;}
        }
    </style>
</head>
<body>
   <?php include "admin_header.php" ?>
    <div class="main-dashboard">
        <div class="dashboard-title">
            <i class="fa-solid fa-gauge-high"></i>Admin Dashboard 
        </div>
        <div class="dashboard-subtitle">
            Welcome Admin! Here’s a summary of analytics & activity.
        </div>
        <!-- Cards Section -->
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="card-icon"><i class="fa-solid fa-users"></i></div>
                <h3>Total Users</h3>
                <div class="card-value"><?= $totalUsers ?></div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fa-solid fa-layer-group"></i></div>
                <h3>Total Websites</h3>
                <div class="card-value"><?= $totalWebsites ?></div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fa-solid fa-eye"></i></div>
                <h3>Total Visitors</h3>
                <div class="card-value"><?= $totalVisits ?></div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fa-solid fa-check-circle"></i></div>
                <h3>Approved Websites</h3>
                <div class="card-value"><?= $approvedWebsites ?></div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                <h3>Pending Websites</h3>
                <div class="card-value"><?= $pendingWebsites ?></div>
            </div>
            <div class="dashboard-card">
                <div class="card-icon"><i class="fa-solid fa-ban"></i></div>
                <h3>Rejected Websites</h3>
                <div class="card-value"><?= $rejectedWebsites ?></div>
            </div>
        </div>
        <!-- Filters Glass Box -->
        <div class="filters-glass">
            <form method="get" id="dashboard-filters-form" style="display: flex; gap: 22px; flex-wrap: wrap;">
                <label>
                    <i class="fa-solid fa-earth-asia"></i> Country:
                    <select name="country">
                        <option value="">All</option>
                        <?php foreach($countryList as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>" <?php if($c == $country) echo "selected"; ?>><?= htmlspecialchars($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <i class="fa-solid fa-industry"></i> Industry:
                    <select name="industry">
                        <option value="">All</option>
                        <?php foreach($industryList as $i): ?>
                        <option value="<?= htmlspecialchars($i) ?>" <?php if($i == $industry) echo "selected"; ?>><?= htmlspecialchars($i) ?></option>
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
            <!-- All Websites Table -->
            <div class="dashboard-table">
                <h4><i class="fa-solid fa-list"></i> All Websites</h4>
                <table>
                    <thead>
                        <tr>
                            <th>Website Name</th>
                            <th>Owner</th>
                            <th>Country</th>
                            <th>Industry</th>
                            <th>Device</th>
                            <th>Total Visitors</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($websitesTable as $site): ?>
                        <tr>
                            <td><?= htmlspecialchars($site['name']); ?></td>
                            <td><?= htmlspecialchars($site['Username']); ?></td>
                            <td><?= htmlspecialchars($site['target_country']); ?></td>
                            <td><?= htmlspecialchars($site['target_industry']); ?></td>
                            <td><?= htmlspecialchars($site['device_type']); ?></td>
                            <td><?= (int)$site['visits']; ?></td>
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
    <?php include 'admin_footer.php'; ?>
    <script>
    var countryLabels = <?= json_encode(array_keys($countryCounts)) ?>;
    var countryData = <?= json_encode(array_values($countryCounts)) ?>;
    var industryLabels = <?= json_encode(array_keys($industryCounts)) ?>;
    var industryData = <?= json_encode(array_values($industryCounts)) ?>;
    var deviceLabels = <?= json_encode(array_keys($deviceCounts)) ?>;
    var deviceData = <?= json_encode(array_values($deviceCounts)) ?>;
    document.addEventListener('DOMContentLoaded', function() {
        // Country bar chart
        const countryBarChart = document.getElementById('countryBarChart').getContext('2d');
        new Chart(countryBarChart, {
            type: 'bar',
            data: {
                labels: countryLabels,
                datasets: [{
                    label: 'Websites',
                    data: countryData,
                    backgroundColor: ['#6574cd','#32c48d','#f5d142','#f88c6c','#E57373','#81C784','#FFD54F','#64B5F6']
                }]
            },
            options: { responsive: true, indexAxis: 'x', plugins:{legend:{display:false}},
                scales: { x: { grid: {display:false}}, y:{grid:{color:'#e9e9f2'}} }
            }
        });
        // Industry bar chart
        const industryBarChart = document.getElementById('industryBarChart').getContext('2d');
        new Chart(industryBarChart, {
            type: 'bar',
            data: {
                labels: industryLabels,
                datasets: [{
                    label: 'Websites',
                    data: industryData,
                    backgroundColor: ['#a2b6f5','#32c48d','#f5d142','#f88c6c','#E57373','#81C784','#FFD54F','#64B5F6']
                }]
            },
            options: { responsive: true, indexAxis: 'y', plugins:{legend:{display:false}},
                scales: { x: { grid: {display:false}}, y:{grid:{color:'#e9e9f2'}} }
            }
        });
        // Device pie chart
        const devicePieChart = document.getElementById('devicePieChart').getContext('2d');
        new Chart(devicePieChart, {
            type: 'pie',
            data: {
                labels: deviceLabels,
                datasets: [{
                    data: deviceData,
                    backgroundColor: ['#6574cd','#32c48d','#f5d142','#f88c6c','#E57373','#81C784','#FFD54F','#64B5F6']
                }]
            },
            options: { responsive: true, plugins:{legend:{position: "right" } } }
        });
    });
    </script>
</body>
</html>