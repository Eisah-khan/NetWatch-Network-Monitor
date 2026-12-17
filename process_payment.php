<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    echo "Unauthorized access.";
    exit;
}

$email = $_SESSION['email'];
$stmt = $conn->prepare("SELECT Id FROM register WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) exit("User not found");

$user = $result->fetch_assoc();
$user_id = $user['Id'];

// Get data from AJAX post
$plan     = $_POST['plan'] ?? '';
$amount   = $_POST['amount'] ?? 0;
$username = $_POST['username'] ?? '';
$card_no  = $_POST['card_number'] ?? '';

// Only keep last 4 digits of card
$card_last4 = substr($card_no, -4);

// Determine subscription details & credit reward
switch ($plan) {
    case 'weekly':
        $days = 7;
        $limit = 10;
        $credit_reward = 10;
        break;
    case 'monthly':
        $days = 30;
        $limit = 100;
        $credit_reward = 50;
        break;
    case 'yearly':
        $days = 365;
        $limit = 1000;
        $credit_reward = 200;
        break;
    default:
        die("Invalid subscription type");
}

$start_date = date('Y-m-d');
$end_date = date('Y-m-d', strtotime("+$days days"));

// Save payment history
$stmt = $conn->prepare("INSERT INTO payment_history (user_id, plan, amount, cardholder_name, card_number_last4) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isdss", $user_id, $plan, $amount, $username, $card_last4);
$stmt->execute();

// Remove any old subscription
$conn->query("DELETE FROM subscriptions WHERE user_id = $user_id");

// Add new subscription
$stmt = $conn->prepare("INSERT INTO subscriptions (user_id, subscription_type, start_date, end_date, analyze_limit) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isssi", $user_id, $plan, $start_date, $end_date, $limit);
$stmt->execute();

// Reset analyze count
$conn->query("UPDATE register SET analyze_count = 0 WHERE Id = $user_id");

// **Increase credit points**
$conn->query("UPDATE register SET credit_points = credit_points + $credit_reward WHERE Id = $user_id");

echo "success";
?>