<?php
$conn = new mysqli("localhost", "root", "", "netwatch");
if ($conn->connect_error) {
    die("Database error");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['web_id'], $_POST['action'])) {
    $web_id = (int)$_POST['web_id'];
    $action = $_POST['action'] === 'approve' ? 1 : -1;

    $update = $conn->prepare("UPDATE websites SET approved = ? WHERE web_id = ?");
    $update->bind_param("ii", $action, $web_id);
    if ($update->execute()) {
        header("Location: admin_website_approval.php?status=success");
    } else {
        header("Location: admin_website_approval.php?status=error");
    }
}
$conn->close();
?>
