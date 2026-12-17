<?php
session_start();
$conn = new mysqli("localhost", "root", "", "netwatch");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$username = $_POST['username'];
$email = $_POST['email'];
$profile_pic = $_FILES['profile_pic']['name'];

// Handle profile picture upload
if (!empty($profile_pic)) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($profile_pic);
    move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);

    $stmt = $conn->prepare("UPDATE register SET Username=?, Email=?, ProfilePic=? WHERE ID=?");
    $stmt->bind_param("sssi", $username, $email, $profile_pic, $user_id);
} else {
    $stmt = $conn->prepare("UPDATE register SET Username=?, Email=? WHERE ID=?");
    $stmt->bind_param("ssi", $username, $email, $user_id);
}

if ($stmt->execute()) {
    $_SESSION['profile_updated'] = true;
    header("Location: profile.php");
    exit;
} else {
    echo "Error updating profile.";
}

$stmt->close();
$conn->close();

?>
