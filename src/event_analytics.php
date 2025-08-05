<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    echo "Unauthorized access";
    exit;
}

// Total Events Created
$eventStmt = $conn->prepare("SELECT COUNT(*) AS total_events FROM events WHERE user_id = ?");
$eventStmt->bind_param("i", $user_id);
$eventStmt->execute();
$eventResult = $eventStmt->get_result()->fetch_assoc();
$total_events = $eventResult['total_events'] ?? 0;

// Total Registrations for User's Events
$regStmt = $conn->prepare("
    SELECT COUNT(*) AS total_registrations 
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE e.user_id = ?
");
$regStmt->bind_param("i", $user_id);
$regStmt->execute();
$regResult = $regStmt->get_result()->fetch_assoc();
$total_registrations = $regResult['total_registrations'] ?? 0;

// Most Registered Event
$topEventStmt = $conn->prepare("
    SELECT e.event_name, COUNT(r.id) AS reg_count 
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE e.user_id = ?
    GROUP BY e.id 
    ORDER BY reg_count DESC 
    LIMIT 1
");
$topEventStmt->bind_param("i", $user_id);
$topEventStmt->execute();
$topEventResult = $topEventStmt->get_result()->fetch_assoc();
$top_event_name = $topEventResult['event_name'] ?? 'N/A';
$top_event_regs = $topEventResult['reg_count'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Analytics</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f5f5;
            padding: 30px;
        }
        .analytics-container {
            background-color: white;
            padding: 20px 40px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .analytics-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .metric {
            font-size: 1.3em;
            padding: 15px;
            margin-bottom: 15px;
            background: #e0eaff;
            border-left: 6px solid #4285f4;
            border-radius: 6px;
        }
        .back-btn {
            display: block;
            margin: 20px auto 0;
            text-align: center;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #4285f4;
            color: white;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background-color: #2a65c8;
        }
    </style>
</head>
<body>
    <div class="analytics-container">
        <h2>Your Event Analytics</h2>

        <div class="metric">📌 Total Events Created: <strong><?= $total_events ?></strong></div>
        <div class="metric">🧑‍🤝‍🧑 Total Registrations Across Your Events: <strong><?= $total_registrations ?></strong></div>
        <div class="metric">🏆 Most Registered Event: <strong><?= $top_event_name ?> (<?= $top_event_regs ?> registrations)</strong></div>

        <a href="c_events_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</body>
</html>
