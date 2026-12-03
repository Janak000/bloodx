<?php
require_once __DIR__ . '/../conn.php';
header('Content-Type: application/json');

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'The database is not connected yet.']);
    exit;
}

$hospital_id = $_POST['hospital_id'] ?? '';
$name = trim($_POST['name'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$date = trim($_POST['date'] ?? '');
$blood_group = trim($_POST['blood_group'] ?? '');
$user_id = $_POST['user_id'] ?? null;
$health = $_POST['health_questions'] ?? '';

if (!$hospital_id || !$name || !$contact || !$date || !$blood_group) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

if ($user_id) {
    $stmt = $conn->prepare(
        "INSERT INTO reservation (hospital_id, user_id, user_name, user_phone, reservation_date, blood_group, status)
         VALUES (?, ?, ?, ?, ?, ?, 'pending')"
    );
    $stmt->bind_param('iissss', $hospital_id, $user_id, $name, $contact, $date, $blood_group);
} else {
    $stmt = $conn->prepare(
        "INSERT INTO reservation (hospital_id, user_name, user_phone, reservation_date, blood_group, status)
         VALUES (?, ?, ?, ?, ?, 'pending')"
    );
    $stmt->bind_param('issss', $hospital_id, $name, $contact, $date, $blood_group);
}

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Could not prepare the reservation.']);
    exit;
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Donation scheduled.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not save the reservation.']);
}

$stmt->close();
$conn->close();
