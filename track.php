<?php
$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_GET['website_url'])) exit;
$website_url = urldecode($_GET['website_url']);
$ip = $_SERVER['REMOTE_ADDR'];
$ua = $_SERVER['HTTP_USER_AGENT'];

// Determine real/fake traffic
$status = (stripos($ua, 'bot') === false && stripos($ua, 'curl') === false) ? 'real' : 'fake';

// Get website_id from websites table
$stmt = $conn->prepare("SELECT web_id FROM websites WHERE url = ?");
$stmt->bind_param("s", $website_url);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $website_id = $row['web_id'];

    // Insert into traffic_logs
    $stmt = $conn->prepare("INSERT INTO traffic_logs (website_id, website_url, ip_address, user_agent, status)
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $website_id, $website_url, $ip, $ua, $status);
    $stmt->execute();
}

$conn->close();
?>
