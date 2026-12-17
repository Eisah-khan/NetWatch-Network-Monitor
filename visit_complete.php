<?php
session_start();
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netwatch";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_errno) {
    echo json_encode(['status'=>'error','message'=>'DB connection failed: '.$conn->connect_error]);
    exit;
}

// Get user_id from session (from email)
if (!isset($_SESSION['user_id'])) {
    if (!isset($_SESSION['email'])) {
        echo json_encode(['status'=>'error','message'=>'Not logged in']);
        exit;
    }
    $email = $conn->real_escape_string($_SESSION['email']);
    $result = $conn->query("SELECT Id FROM register WHERE Email = '$email'");
    if ($result && $result->num_rows) {
        $user_id = $result->fetch_assoc()['Id'];
    } else {
        echo json_encode(['status'=>'error','message'=>'User not found']);
        exit;
    }
} else {
    $user_id = $_SESSION['user_id'];
}

$website_id = intval($_POST['website_id']);
$owner_id = intval($_POST['owner_id']);
$duration = intval($_POST['duration']);

if(!$user_id || !$website_id || $user_id == $owner_id){
    echo json_encode(['status'=>'error','message'=>'Invalid visit data']);
    exit;
}

if($duration >= 20){
    // 1. Record visit
    $insert = $conn->query("INSERT INTO visits (website_id, visitor_id, visited_at, duration_seconds) VALUES ($website_id, $user_id, NOW(), $duration)");
    if (!$insert) {
        echo json_encode(['status'=>'error','message'=>'Visit insert failed: '.$conn->error]);
        exit;
    }

    // 2. Visitor: If first time, credit = 6, else +2
    $already = $conn->query("SELECT COUNT(*) as cnt FROM visits WHERE website_id = $website_id AND visitor_id = $user_id");
    if (!$already) {
        echo json_encode(['status'=>'error','message'=>'Query failed: '.$conn->error]);
        exit;
    }
    $count = $already->fetch_assoc()['cnt'];

    if($count == 1){ // first counted visit (the just inserted one)
        $update1 = $conn->query("UPDATE register SET credit_points = 6 WHERE Id = $user_id AND credit_points < 6");
        if (!$update1) {
            echo json_encode(['status'=>'error','message'=>'Credit update failed: '.$conn->error]);
            exit;
        }
    } else {
        $update2 = $conn->query("UPDATE register SET credit_points = credit_points + 2 WHERE Id = $user_id");
        if (!$update2) {
            echo json_encode(['status'=>'error','message'=>'Credit update failed: '.$conn->error]);
            exit;
        }
    }

    // 3. Website owner: -2 credits, +1 visit
    $update3 = $conn->query("UPDATE register SET credit_points = GREATEST(credit_points-2,0) WHERE Id = $owner_id");
    if (!$update3) {
        echo json_encode(['status'=>'error','message'=>'Owner credit update failed: '.$conn->error]);
        exit;
    }
    $update4 = $conn->query("UPDATE websites SET visits = visits + 1 WHERE web_id = $website_id");
    if (!$update4) {
        echo json_encode(['status'=>'error','message'=>'Website visits update failed: '.$conn->error]);
        exit;
    }

    echo json_encode(['status'=>'ok']);
} else {
    echo json_encode(['status'=>'error','message'=>'Visit less than 20 seconds']);
}
?>