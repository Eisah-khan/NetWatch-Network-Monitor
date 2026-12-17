<?php
session_start();
$conn = new mysqli("localhost", "root", "", "netwatch");

$userId = $_SESSION['user_id'] ?? null;
$webId = $_GET['web_id'] ?? null;

if (!$userId || !$webId) {
  die("Invalid access.");
}

// Get URL of the website
$webQuery = $conn->prepare("SELECT url FROM websites WHERE web_id = ?");
$webQuery->bind_param("i", $webId);
$webQuery->execute();
$webResult = $webQuery->get_result();
$website = $webResult->fetch_assoc();

if (!$website) {
  die("Website not found.");
}

$url = $website['url'];

// Log visit in user_visits table
$checkVisit = $conn->prepare("SELECT visit_count FROM user_visits WHERE user_id = ? AND web_id = ?");
$checkVisit->bind_param("ii", $userId, $webId);
$checkVisit->execute();
$result = $checkVisit->get_result();

if ($result->num_rows > 0) {
    // Already visited, update count
    $row = $result->fetch_assoc();
    $update = $conn->prepare("UPDATE user_visits SET visit_count = visit_count + 1 WHERE user_id = ? AND web_id = ?");
    $update->bind_param("ii", $userId, $webId);
    $update->execute();
} else {
    // First time visit
    $insert = $conn->prepare("INSERT INTO user_visits (user_id, web_id, visit_count) VALUES (?, ?, 1)");
    $insert->bind_param("ii", $userId, $webId);
    $insert->execute();
}

// Redirect to the website
header("Location: $url");
exit;
