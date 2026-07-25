<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db_connect.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = trim($_POST['password'] ?? '');
$college   = trim($_POST['college'] ?? '');
$gender    = trim($_POST['gender'] ?? 'male');

// Form Validation
if (empty($full_name) || empty($phone) || empty($email) || empty($password)) {
    $response['message'] = 'Please fill in all required fields.';
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Please provide a valid email address.';
    echo json_encode($response);
    exit;
}

if (strlen($password) < 6) {
    $response['message'] = 'Password must be at least 6 characters long.';
    echo json_encode($response);
    exit;
}

try {
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        $response['message'] = 'An account with this email already exists.';
        echo json_encode($response);
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert user
    $insert_stmt = $conn->prepare("
        INSERT INTO users (full_name, phone, email, password, college, gender) 
        VALUES (:full_name, :phone, :email, :password, :college, :gender)
    ");
    $insert_stmt->execute([
        'full_name' => $full_name,
        'phone'     => $phone,
        'email'     => $email,
        'password'  => $hashed_password,
        'college'   => $college,
        'gender'    => $gender
    ]);

    $user_id = $conn->lastInsertId();

    // Start Session
    $_SESSION['user_id']   = $user_id;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['email']     = $email;

    $response['success'] = true;
    $response['message'] = 'Account created successfully! Logging you in...';
} catch (Exception $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
