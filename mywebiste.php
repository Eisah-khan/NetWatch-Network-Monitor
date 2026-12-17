<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_SESSION['email'])) {
    echo "Unauthorized access";
    exit;
}

$email = $_SESSION['email'];
$stmt = $conn->prepare("SELECT Id, Username, credit_points FROM register WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) exit("User not found");

$user = $result->fetch_assoc();
$user_id = $user['Id'];
$username = $user['Username'];
$credit_points = $user['credit_points'];

// Fetch user's websites
$stmt = $conn->prepare("SELECT web_id, name, url, description, created_at, approved, visits, target_country, target_industry, device_type 
    FROM websites WHERE Id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$websites = $stmt->get_result();

$websiteCount = $websites->num_rows;

// Calculate summary numbers
$approved = 0; $pending = 0; $rejected = 0; $totalVisits = 0;
$websites->data_seek(0);
$sites_arr = [];
while ($s = $websites->fetch_assoc()) {
    $sites_arr[] = $s;
    if ($s['approved'] == 1) $approved++;
    elseif ($s['approved'] == 0) $pending++;
    else $rejected++;
    $totalVisits += $s['visits'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Websites</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #e0ecff 50%, #fbeeff 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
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
        .dashboard-header {
            display: flex;
            align-items: center;
            gap: 20px;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .dashboard-header h2 {
            color: #764ba2;
            font-weight: 800;
            letter-spacing: .04em;
            margin-bottom: 0;
        }
        .credit-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(90deg, #32c48d 0%, #10c2dd 100%);
            color: #fff;
            border-radius: 30px;
            font-size: 1.1em;
            padding: 7px 25px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(50,196,141,.13);
        }
        .add-btn {
            background: linear-gradient(120deg,#6574cd 40%,#32c48d 100%);
            color: #fff;
            border: none;
            font-weight: 700;
            letter-spacing: 0.05em;
            border-radius: 10px;
            box-shadow: 0 2px 10px #a2b6f530;
            transition: background 0.22s, transform 0.14s;
        }
        .add-btn:hover {
            background: linear-gradient(120deg,#4053a9,#32c48d 100%);
            transform: scale(1.05);
        }
        .summary-cards {
            display: flex;
            gap: 28px;
            margin: 35px 0 32px 0;
            flex-wrap: wrap;
        }
        .summary-card {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 2px 14px #a2b6f51a, 0 1px 6px #32c48d0d;
            min-width: 210px;
            padding: 23px 30px 17px 30px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
        }
        .summary-card .card-title {
            color: #6574cd;
            font-weight: 700;
            font-size: 1.09em;
            margin-bottom: 0;
            letter-spacing: .025em;
        }
        .summary-card .card-value {
            font-size: 2.1em;
            font-weight: bold;
            color: #232e52;
            margin-bottom: 4px;
            margin-top: 2px;
        }
        .summary-card .card-icon {
            font-size: 1.55em;
            color: #32c48d;
            margin-bottom: 7px;
        }
        .website-list-section {
            margin-top: 18px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(370px, 1fr));
            gap: 27px;
        }
        .website-card {
            background: rgba(255,255,255,0.99);
            border-radius: 18px;
            box-shadow: 0 6px 16px rgba(120,150,255,0.10), 0 2px 7px rgba(60,72,90,0.04);
            padding: 28px 26px 18px 26px;
            display: flex;
            flex-direction: column;
            position: relative;
            min-height: 240px;
            transition: box-shadow 0.18s, transform 0.10s;
            margin-bottom: 15px;
        }
        .website-card:hover {
            box-shadow: 0 12px 32px rgba(101,116,205,0.10), 0 6px 20px rgba(50,196,141,0.08);
            transform: translateY(-2px) scale(1.018);
        }
        .site-title {
            font-size: 1.19em;
            font-weight: 700;
            color: #4053a9;
            margin-bottom: 7px;
        }
        .site-desc {
            color: #444a7c;
            margin-bottom: 11px;
        }
        .site-meta {
            font-size: .97em;
            color: #667eea;
            margin-bottom: 2px;
        }
        .site-meta span {
            margin-right: 14px;
            font-weight: 500;
            font-size: 0.98em;
        }
        .site-link {
            color: #10c2dd;
            text-decoration: underline;
            font-weight: 600;
            font-size: 1.01em;
        }
        .site-link:hover { color: #32c48d; }
        .site-status {
            position: absolute;
            top: 17px;
            right: 18px;
        }
        .badge-approved { background: #32c48d; }
        .badge-pending { background: #f5d142; color: #444; }
        .badge-unapproved { background: #e74c3c; color: #fff; }
        .site-stats-row {
            margin-top: 13px;
            display: flex;
            gap: 17px;
            font-size: .98em;
            align-items: center;
        }
        .ml-btn-group {
            margin-top: 18px;
            display: flex;
            gap: 12px;
        }
        .ml-section {
            margin-top: 10px;
            border-radius: 13px;
            background: #f6f8ff;
            box-shadow: 0 2px 10px #6574cd11;
            padding: 13px 12px 11px 12px;
            min-height: 100px;
        }
        .ml-section .ml-header {
            font-weight: 700;
            color: #764ba2;
            margin-bottom: 9px;
        }
        .ml-status {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .ml-charts-row {
            display: flex;
            gap: 15px;
        }
        .ml-chart-box {
            flex: 1;
            min-width: 160px;
            background: #fff;
            border-radius: 14px;
            padding: 9px 6px 6px 6px;
            min-height: 150px;
            margin-bottom: 10px;
        }
        .ml-flow-area {
            position: relative;
            height: 60px;
            border: 1px dashed #58a6ff;
            border-radius: 8px;
            margin-top: 8px;
            background: #eaf3ff;
        }
        .ml-packet {
            width: 14px; height: 14px; border-radius: 50%; position: absolute; animation: mlflow 4s linear forwards;
        }
        @keyframes mlflow {
            0% { left: 0; opacity: 1; }
            100% { left: 95%; opacity: 0; }
        }
        .delete-btn {
            position: absolute;
            bottom: 12px;
            right: 18px;
            font-size: 1.1em;
            border-radius: 7px;
        }
        .website-card.removing {
            animation: cardRemove 0.4s forwards;
        }
        @keyframes cardRemove {
            0% { opacity: 1; transform: scale(1);}
            100% { opacity: 0; transform: scale(0.94);}
        }
        @media (max-width: 991px) {
            .main-dashboard { padding: 10px 3vw; }
            .summary-cards { gap: 13px; }
            .cards-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="main-dashboard">
    <div class="dashboard-header mb-1">
        <h2><i class="fa fa-user"></i> <?= htmlspecialchars($username) ?>'s Websites</h2>
        <div class="credit-chip"><i class="fa-solid fa-coins"></i> Credits: <?= $credit_points ?></div>
        <a href="addwebiste.php" class="btn add-btn"><i class="fa fa-plus"></i> Add New Website</a>
    </div>
    <div class="summary-cards">
        <div class="summary-card">
            <div class="card-icon"><i class="fa-solid fa-layer-group"></i></div>
            <div class="card-title">Total</div>
            <div class="card-value"><?= $websiteCount ?></div>
        </div>
        <div class="summary-card">
            <div class="card-icon"><i class="fa-solid fa-check-circle"></i></div>
            <div class="card-title">Approved</div>
            <div class="card-value"><?= $approved ?></div>
        </div>
        <div class="summary-card">
            <div class="card-icon"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="card-title">Pending</div>
            <div class="card-value"><?= $pending ?></div>
        </div>
        <div class="summary-card">
            <div class="card-icon"><i class="fa-solid fa-ban"></i></div>
            <div class="card-title">Rejected</div>
            <div class="card-value"><?= $rejected ?></div>
        </div>
        <div class="summary-card">
            <div class="card-icon"><i class="fa-solid fa-eye"></i></div>
            <div class="card-title">Total Visits</div>
            <div class="card-value"><?= $totalVisits ?></div>
        </div>
    </div>

    <div class="website-list-section">
    <?php if (count($sites_arr) > 0): ?>
        <div class="cards-grid">
            <?php foreach ($sites_arr as $site): ?>
                <div class="website-card" id="web-row-<?= $site['web_id'] ?>" data-url="<?= htmlspecialchars($site['url']) ?>">
                    <div class="site-title"><?= htmlspecialchars($site['name']) ?></div>
                    <div class="site-status">
                        <?php if ($site['approved'] == 1): ?>
                            <span class="badge badge-approved"><i class="fa fa-check"></i> Approved</span>
                        <?php elseif ($site['approved'] == 0): ?>
                            <span class="badge badge-pending"><i class="fa fa-hourglass-half"></i> Pending</span>
                        <?php else: ?>
                            <span class="badge badge-unapproved"><i class="fa fa-times-circle"></i> Rejected</span>
                        <?php endif; ?>
                    </div>
                    <div class="site-desc"><?= htmlspecialchars($site['description']) ?></div>
                    <div class="site-meta">
                        <span><i class="fa fa-globe"></i> <?= htmlspecialchars($site['target_country']) ?: 'N/A' ?></span>
                        <span><i class="fa fa-industry"></i> <?= htmlspecialchars($site['target_industry']) ?: 'N/A' ?></span>
                        <span><i class="fa fa-mobile-alt"></i> <?= htmlspecialchars($site['device_type']) ?: 'N/A' ?></span>
                    </div>
                    <div><a href="<?= htmlspecialchars($site['url']) ?>" target="_blank" class="site-link"><i class="fa fa-external-link-alt"></i> Visit Website</a></div>
                    <div class="site-stats-row">
                        <div><i class="fa fa-calendar"></i> <?= date('d M Y, h:i a', strtotime($site['created_at'])) ?></div>
                        <div><i class="fa fa-eye"></i> <?= (int)$site['visits'] ?> visits</div>
                    </div>
                    <div class="ml-btn-group">
                        <button class="btn btn-outline-primary btn-sm ml-start-btn" data-id="<?= $site['web_id'] ?>"><i class="fa fa-play"></i> Start ML Scan</button>
                        <button class="btn btn-outline-secondary btn-sm ml-stop-btn" data-id="<?= $site['web_id'] ?>" disabled><i class="fa fa-stop"></i> Stop</button>
                    </div>
                    <div class="ml-section" id="ml-section-<?= $site['web_id'] ?>" style="display:none;">
                        <div class="ml-header">ML Traffic Classification</div>
                        <div class="ml-status" id="ml-status-<?= $site['web_id'] ?>">Status: <span class="text-warning">Idle</span></div>
                        <div class="ml-charts-row">
                            <div class="ml-chart-box">
                                <div><b>Normal</b>: <span id="normalCount-<?= $site['web_id'] ?>">0</span></div>
                                <div><b>Suspicious</b>: <span id="suspiciousCount-<?= $site['web_id'] ?>">0</span></div>
                                <div><b>Malicious</b>: <span id="maliciousCount-<?= $site['web_id'] ?>">0</span></div>
                            </div>
                            <div class="ml-chart-box">
                                <canvas id="barChart-<?= $site['web_id'] ?>" height="90"></canvas>
                                <canvas id="pieChart-<?= $site['web_id'] ?>" height="90"></canvas>
                            </div>
                        </div>
                        <div class="ml-flow-area" id="ml-flow-area-<?= $site['web_id'] ?>"></div>
                    </div>
                    <button class="btn btn-outline-danger delete-btn" data-id="<?= $site['web_id'] ?>" title="Delete"><i class="fa fa-trash"></i></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center mt-4">
            <b>Welcome <?= htmlspecialchars($username) ?>!</b><br>
            You have not added any websites yet.<br>
            <a href="addwebiste.php" class="fw-semibold text-primary">Add your first website!</a>
        </div>
    <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let mlSockets = {};
let mlData = {};

function initMLCharts(webId) {
    const barCtx = document.getElementById("barChart-" + webId).getContext("2d");
    const pieCtx = document.getElementById("pieChart-" + webId).getContext("2d");

    mlData[webId] = {
        normal: 0, suspicious: 0, malicious: 0,
        bar: new Chart(barCtx, {
            type: "bar",
            data: {
                labels: ["Normal", "Suspicious", "Malicious"],
                datasets: [{ label: "Packets", data: [0,0,0], backgroundColor: ["#28a745", "#ffc107", "#dc3545"] }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        }),
        pie: new Chart(pieCtx, {
            type: "doughnut",
            data: {
                labels: ["Normal", "Suspicious", "Malicious"],
                datasets: [{ data: [0,0,0], backgroundColor: ["#28a745", "#ffc107", "#dc3545"] }]
            },
            options: { responsive: true }
        })
    };
}

function updateMLCharts(webId) {
    const {normal, suspicious, malicious, bar, pie} = mlData[webId];
    bar.data.datasets[0].data = [normal, suspicious, malicious];
    pie.data.datasets[0].data = [normal, suspicious, malicious];
    bar.update();
    pie.update();
}

$(document).ready(function () {
    // Delete website logic
    $('.delete-btn').click(function () {
        const webId = $(this).data('id');
        const row = $('#web-row-' + webId);
        Swal.fire({
            title: 'Delete Website?',
            text: "Are you sure you want to remove this website? This cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('delete_website.php', { id: webId }, function (res) {
                    if (res.status === 'success') {
                        row.addClass('removing');
                        setTimeout(function() {
                            row.remove();
                            location.reload();
                        }, 400);
                        Swal.fire('Deleted!', 'Website has been removed.', 'success');
                    } else {
                        Swal.fire('Error!', res.message || 'Unable to delete website.', 'error');
                    }
                }, 'json');
            }
        });
    });

    // ML Scan: Start & Stop per card
    $(".ml-start-btn").click(function(){
        const webId = $(this).data("id");
        const url = $("#web-row-"+webId).attr("data-url");
        $(".ml-section").hide();
        $(".ml-stop-btn").prop("disabled", true);
        $(".ml-start-btn").prop("disabled", false);

        // Show ML section for this card, disable start
        $("#ml-section-"+webId).show();
        $(this).prop("disabled", true);
        $(".ml-stop-btn[data-id='"+webId+"']").prop("disabled",false);

        // Reset data
        if(!mlData[webId]) initMLCharts(webId);
        mlData[webId].normal = 0; mlData[webId].suspicious = 0; mlData[webId].malicious = 0;
        updateMLCharts(webId);
        $("#normalCount-"+webId).text("0");
        $("#suspiciousCount-"+webId).text("0");
        $("#maliciousCount-"+webId).text("0");
        $("#ml-flow-area-"+webId).empty();
        $("#ml-status-"+webId).html('Status: <span class="text-info">Connecting...</span>');

        // Close previous socket if any
        if(mlSockets[webId]) { mlSockets[webId].disconnect(); }

        let socket = io("http://localhost:5050");
        mlSockets[webId] = socket;

        socket.emit("start_capture", { site: url });
        socket.on("status", data => {
            $("#ml-status-"+webId).html("Status: "+data.msg);
        });
        socket.on("reset_data", () => {
            mlData[webId].normal = 0; mlData[webId].suspicious = 0; mlData[webId].malicious = 0;
            updateMLCharts(webId);
            $("#normalCount-"+webId).text("0");
            $("#suspiciousCount-"+webId).text("0");
            $("#maliciousCount-"+webId).text("0");
            $("#ml-flow-area-"+webId).empty();
        });
        socket.on("packet_data", (data) => {
            const type = data.classification;
            mlData[webId][type]++;
            $("#"+type+"Count-"+webId).text(mlData[webId][type]);
            updateMLCharts(webId);

            const dot = $("<div class='ml-packet'></div>");
            dot.css("top", Math.floor(Math.random() * 40 + 8) + "px");
            dot.css("background", {
                normal: "#28a745",
                suspicious: "#ffc107",
                malicious: "#dc3545"
            }[type]);
            $("#ml-flow-area-"+webId).append(dot);
            setTimeout(() => dot.remove(), 4000);
        });
        socket.on("invalid_site", (data) => {
            $("#ml-status-"+webId).html('Status: <span class="text-danger">'+data.error+'</span>');
        });
    });

    $(".ml-stop-btn").click(function(){
        const webId = $(this).data("id");
        $(".ml-start-btn[data-id='"+webId+"']").prop("disabled", false);
        $(this).prop("disabled", true);
        $("#ml-status-"+webId).html('Status: <span class="text-warning">Idle</span>');
        if(mlSockets[webId]) {
            mlSockets[webId].emit("stop_capture");
            mlSockets[webId].disconnect();
            delete mlSockets[webId];
        }
    });

    // Hide all ML sections initially
    $(".ml-section").hide();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


