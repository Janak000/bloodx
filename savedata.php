<?php
require_once 'conn.php';

if (!$conn) {
    http_response_code(503);
    die('The database is not connected yet, so donor registration is unavailable.');
}

$name = trim($_POST['fullname'] ?? '');
$number = trim($_POST['mobileno'] ?? '');
$email = trim($_POST['emailid'] ?? '');
$age = (int) ($_POST['age'] ?? 0);
$gender = trim($_POST['gender'] ?? '');
$blood_group = trim($_POST['blood'] ?? '');
$address = trim($_POST['address'] ?? '');

if (!$name || !$number || !$blood_group) {
    http_response_code(400);
    die('Please fill in the required donor details.');
}

$stmt = $conn->prepare(
    "INSERT INTO donor_details
        (donor_name, donor_number, donor_mail, donor_age, donor_gender, donor_blood, donor_address)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('sssisss', $name, $number, $email, $age, $gender, $blood_group, $address);

if (!$stmt->execute()) {
    http_response_code(500);
    die('Could not save the donor. Please try again.');
}

$stmt->close();
header('Location: home.php?registered=1');
exit;
?>
