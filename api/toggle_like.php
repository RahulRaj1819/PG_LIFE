<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db_connect.php';

$response = [
    'success' => false,
    'is_logged_in' => true,
    'is_interested' => false,
    'interest_count' => 0,
    'message' => ''
];

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $response['is_logged_in'] = false;
    $response['message'] = 'Please login to add properties to your favourites.';
    echo json_encode($response);
    exit;
}

$user_id = $_SESSION['user_id'];
$property_id = isset($_POST['property_id']) ? intval($_POST['property_id']) : 0;

if ($property_id <= 0) {
    $response['message'] = 'Invalid property ID.';
    echo json_encode($response);
    exit;
}

try {
    // Check if property is currently liked
    $stmt = $conn->prepare("
        SELECT id FROM interested_users_properties 
        WHERE user_id = :user_id AND property_id = :property_id
    ");
    $stmt->execute(['user_id' => $user_id, 'property_id' => $property_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        // Unlike / remove favourite
        $del_stmt = $conn->prepare("
            DELETE FROM interested_users_properties 
            WHERE user_id = :user_id AND property_id = :property_id
        ");
        $del_stmt->execute(['user_id' => $user_id, 'property_id' => $property_id]);
        $is_interested = false;
        $message = 'Removed from favourites.';
    } else {
        // Like / add favourite
        $add_stmt = $conn->prepare("
            INSERT INTO interested_users_properties (user_id, property_id) 
            VALUES (:user_id, :property_id)
        ");
        $add_stmt->execute(['user_id' => $user_id, 'property_id' => $property_id]);
        $is_interested = true;
        $message = 'Added to your favourites!';
    }

    // Get updated interest count for this property
    $count_stmt = $conn->prepare("
        SELECT COUNT(*) as count FROM interested_users_properties 
        WHERE property_id = :property_id
    ");
    $count_stmt->execute(['property_id' => $property_id]);
    $count_row = $count_stmt->fetch();
    $interest_count = intval($count_row['count'] ?? 0);

    $response['success']        = true;
    $response['is_interested']  = $is_interested;
    $response['interest_count'] = $interest_count;
    $response['message']        = $message;

} catch (Exception $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
