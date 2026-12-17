<?php
header('Content-Type: application/json');

// Required fields check
if (isset($_POST['username'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $country = $_POST['country'] ?? null;
    $industry = $_POST['industry'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $plan_type = "free";
    $credits = 4;

    // Basic validations
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($country)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
        exit;
    }

    if ($password !== $confirm_password) {
        echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(['status' => 'error', 'message' => 'Password must be at least 6 characters.']);
        exit;
    }

    // Connect to DB
    $conn = new mysqli("localhost", "root", "", "netwatch");
    if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
        exit;
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM register WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
        exit;
    }

    // Encrypt password (base64 is not secure, consider password_hash() in real systems)
    $encoded = base64_encode($password);

    // Insert into DB (no ProfilePic)
    $insert = $conn->prepare("INSERT INTO register (Username, Email, Phone, Password, ConfirmPassword, Country, Industry, credit_points, plan_type)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$insert->bind_param("sssssssis", $username, $email, $phone, $encoded, $encoded, $country, $industry, $credits, $plan_type);
    if ($insert->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Successfully registered!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error saving data.']);
    }

    $stmt->close();
    $insert->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
}