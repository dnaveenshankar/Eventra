<?php
include 'db.php';

// Check if registration code and event_id are passed
if (!isset($_GET['code']) || !isset($_GET['event_id'])) {
    echo "❌ Registration code or event ID missing.";
    exit;
}

$code = $_GET['code'];
$event_id = $_GET['event_id'];

// Prepare and run query
$stmt = $conn->prepare("UPDATE registrations SET attendance = 'PRESENT' WHERE registration_code = ? AND event_id = ?");
$stmt->bind_param("si", $code, $event_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Attendance marked PRESENT for $code (Event ID: $event_id)";
} else {
    echo "❌ Invalid code or event mismatch.";
}
?>
