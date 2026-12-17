<?php
session_start();
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netwatch";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}
if (!isset($_SESSION['email'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}
$email = $_SESSION['email'];
$result = $conn->query("SELECT Id FROM register WHERE Email = '$email'");
if ($result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
    exit;
}
$row = $result->fetch_assoc();
$user_id = $row['Id'];

if (empty($_POST['url']) || empty($_POST['name'])) {
    echo json_encode(['status' => 'error', 'message' => 'Name and URL are required']);
    exit;
}

$name = $conn->real_escape_string($_POST['name']);
$url = $conn->real_escape_string($_POST['url']);
$desc = $conn->real_escape_string($_POST['description'] ?? '');
$target_country = $conn->real_escape_string($_POST['target_country'] ?? '');
$target_industry = $conn->real_escape_string($_POST['target_industry'] ?? '');
$device_type = $conn->real_escape_string($_POST['device_type'] ?? '');

if (empty($target_country) || empty($target_industry)) {
    echo json_encode(['status' => 'error', 'message' => 'Target country and industry are required']);
    exit;
}

// Check if website already exists
$check = $conn->query("SELECT * FROM websites WHERE Id = '$user_id' AND url = '$url'");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'This website URL already exists for your account']);
    exit;
}

// Insert into websites table with device_type
$insert = $conn->query("INSERT INTO websites (Id, name, url, description, target_country, target_industry, device_type, approved) 
VALUES ('$user_id', '$name', '$url', '$desc', '$target_country', '$target_industry', '$device_type', 0)");

if ($insert) {
    echo json_encode(['status' => 'success', 'message' => 'Website added successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to add website']);
}
?>