<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_events.php?error=Missing+event+ID");
    exit();
}

$event_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Step 1: Verify ownership
$stmt = $conn->prepare("SELECT poster FROM events WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: my_events.php?error=Event+not+found+or+unauthorized");
    exit();
}

$event = $result->fetch_assoc();
$poster = $event['poster'];

// Step 2: Delete event
$delete_stmt = $conn->prepare("DELETE FROM events WHERE id = ? AND user_id = ?");
$delete_stmt->bind_param("ii", $event_id, $user_id);

if ($delete_stmt->execute()) {
    // Step 3: Remove poster file if not the default
    if (!empty($poster) && $poster !== 'assets/logo.png' && file_exists($poster)) {
        unlink($poster);
    }

    header("Location: my_events.php?success=Event+deleted+successfully");
} else {
    header("Location: my_events.php?error=Failed+to+delete+event");
}
?>
