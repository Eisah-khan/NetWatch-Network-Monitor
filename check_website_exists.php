<?php
header('Content-Type: application/json');

if (!isset($_POST['url']) || empty($_POST['url'])) {
    echo json_encode(['status' => 'error', 'message' => 'URL is required']);
    exit;
}

$url = $_POST['url'];

// Validate URL
if (!filter_var($url, FILTER_VALIDATE_URL)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid URL']);
    exit;
}

// Use cURL to check if website exists
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_NOBODY, true); // Only get header
curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode >= 200 && $httpCode < 400) {
    echo json_encode(['status' => 'exists']);
} else {
    echo json_encode(['status' => 'not_found']);
}
?>