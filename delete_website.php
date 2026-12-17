<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "netwatch");

if (!isset($_POST['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing ID']);
    exit;
}

$web_id = intval($_POST['id']);

// Pehle visits table se delete karein
$conn->query("DELETE FROM visits WHERE website_id = $web_id");

// Ab website delete karein (correct column name!)
$result = $conn->query("DELETE FROM websites WHERE web_id = $web_id");

if ($result) {
    echo json_encode(['status' => 'success', 'message' => 'Website deleted successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete website']);
}
?>