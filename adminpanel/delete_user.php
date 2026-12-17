<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    echo "<script>alert('Unauthorized access. Please login as admin.'); window.location.href = 'admin_login.php';</script>";
    exit;
}

$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"])) {
    $user_id = intval($_POST["user_id"]);

    // Step 1: Get the user's website IDs
    $website_ids = [];
    $stmt = $conn->prepare("SELECT web_id FROM websites WHERE Id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $website_ids[] = $row["web_id"];
    }
    $stmt->close();

    // Step 2: Delete visits for each website
    if (!empty($website_ids)) {
        $placeholders = implode(',', array_fill(0, count($website_ids), '?'));
        $types = str_repeat('i', count($website_ids));
        $stmt_logs = $conn->prepare("DELETE FROM visits WHERE website_id IN ($placeholders)");
        $stmt_logs->bind_param($types, ...$website_ids);
        $stmt_logs->execute();
        $stmt_logs->close();
    }

    // Step 3: Delete the user's websites
    $stmt1 = $conn->prepare("DELETE FROM websites WHERE Id = ?");
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();
    $stmt1->close();

    // Step 4: Delete the user
    $stmt2 = $conn->prepare("DELETE FROM register WHERE Id = ?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $stmt2->close();

    echo "<script>alert('User deleted successfully.'); window.location.href = 'admin_dashboard.php';</script>";
    exit;
} else {
    echo "<script>alert('Invalid request.'); window.location.href = 'admin_dashboard.php';</script>";
}

$conn->close();
?>