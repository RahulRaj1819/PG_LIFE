<?php
// api/prebook.php – Pre-booking submission endpoint
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'redirect' => 'login', 'message' => 'Please login to pre-book.']);
    exit;
}

$user_id     = intval($_SESSION['user_id']);
$property_id = intval($_POST['property_id'] ?? 0);
$move_in     = trim($_POST['move_in_date'] ?? '');
$duration    = intval($_POST['duration_months'] ?? 1);
$message     = trim($_POST['message'] ?? '');

if (!$property_id || !$move_in) {
    echo json_encode(['success' => false, 'message' => 'Property and move-in date are required.']);
    exit;
}

// Validate date is in the future
if (strtotime($move_in) < strtotime('today')) {
    echo json_encode(['success' => false, 'message' => 'Move-in date must be today or in the future.']);
    exit;
}

try {
    // Ensure table exists (for existing DBs)
    $conn->exec("
        CREATE TABLE IF NOT EXISTS prebookings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            property_id INTEGER NOT NULL,
            move_in_date TEXT NOT NULL,
            duration_months INTEGER NOT NULL DEFAULT 1,
            message TEXT,
            status TEXT NOT NULL DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
        )
    ");

    // Check if user already has a pending/confirmed booking for this property
    $check = $conn->prepare("
        SELECT id FROM prebookings 
        WHERE user_id = ? AND property_id = ? AND status IN ('pending','confirmed')
    ");
    $check->execute([$user_id, $property_id]);
    if ($check->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You already have an active pre-booking for this property.']);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO prebookings (user_id, property_id, move_in_date, duration_months, message, status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([$user_id, $property_id, $move_in, $duration, $message]);

    $booking_id = $conn->lastInsertId();
    echo json_encode([
        'success'    => true,
        'booking_id' => $booking_id,
        'message'    => 'Pre-booking confirmed! The property manager will contact you soon.'
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Booking failed: ' . $e->getMessage()]);
}
