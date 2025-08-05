<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$search = $_GET['search'] ?? '';

// Fetch all future events
$stmt = $conn->prepare("SELECT * FROM events WHERE reg_deadline >= CURDATE() AND (event_name LIKE ? OR event_type LIKE ?) ORDER BY date ASC");
$searchParam = "%" . $search . "%";
$stmt->bind_param("ss", $searchParam, $searchParam);
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get all event_ids where user is already registered
$reg_stmt = $conn->prepare("SELECT event_id FROM registrations WHERE user_id = ?");
$reg_stmt->bind_param("i", $user_id);
$reg_stmt->execute();
$reg_result = $reg_stmt->get_result();
$registered_ids = [];
while ($row = $reg_result->fetch_assoc()) {
    $registered_ids[] = $row['event_id'];
}

// Handle Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = $_POST['event_id'];
    $action = $_POST['action'];

    if ($action === 'register') {
        // Fetch event name
        $event_stmt = $conn->prepare("SELECT event_name FROM events WHERE id = ?");
        $event_stmt->bind_param("i", $event_id);
        $event_stmt->execute();
        $event_data = $event_stmt->get_result()->fetch_assoc();
        $event_name = strtoupper(substr(preg_replace("/[^A-Za-z]/", '', $event_data['event_name']), 0, 3));
        $event_code = $event_name ?: "EVE";
        $date_code = date("dm");

        // Find next serial
        $serial = 1;
        while (true) {
            $reg_code = $event_code . $date_code . str_pad($serial, 3, '0', STR_PAD_LEFT);
            $check_stmt = $conn->prepare("SELECT id FROM registrations WHERE registration_code = ?");
            $check_stmt->bind_param("s", $reg_code);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows === 0) break;
            $serial++;
        }

        // Register
        $insert = $conn->prepare("INSERT INTO registrations (user_id, event_id, registration_code) VALUES (?, ?, ?)");
        $insert->bind_param("iis", $user_id, $event_id, $reg_code);
        $insert->execute();

    } elseif ($action === 'withdraw') {
        $del_stmt = $conn->prepare("DELETE FROM registrations WHERE user_id = ? AND event_id = ?");
        $del_stmt->bind_param("ii", $user_id, $event_id);
        $del_stmt->execute();
    }

    header("Location: find_events.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find Events | Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
        }
        .container-box {
            max-width: 1000px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        .event-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            overflow: hidden;
        }
        .event-poster {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }
        .btn-group .btn {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container container-box">
        <h2 class="mb-4">🎯 Find Events</h2>
        <form class="mb-4 d-flex" method="GET">
            <input type="text" name="search" class="form-control me-2" placeholder="Search events..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary" type="submit">Search</button>
        </form>

        <?php if (empty($events)): ?>
            <div class="alert alert-warning">No upcoming events found.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $event): ?>
                    <div class="col-md-6">
                        <div class="card event-card">
                            <img src="<?= $event['poster'] ?: 'assets/logo.png' ?>" class="event-poster" alt="Poster">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($event['event_name']) ?></h5>
                                <p><strong>Date:</strong> <?= $event['date'] ?></p>
                                <p><strong>Type:</strong> <?= $event['event_type'] ?></p>
                                <form method="POST" class="btn-group w-100" role="group">
                                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                                    <a href="view_events.php?id=<?= $event['id'] ?>" class="btn btn-outline-dark">View</a>
                                    <?php if (in_array($event['id'], $registered_ids)): ?>
                                        <input type="hidden" name="action" value="withdraw">
                                        <button class="btn btn-outline-danger" onclick="return confirm('Withdraw from this event?')">Withdraw</button>
                                    <?php else: ?>
                                        <input type="hidden" name="action" value="register">
                                        <button class="btn btn-outline-success">Register</button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
    <div class="mt-4 text-end">
        <a href="s_events_dashboard.php" class="btn btn-secondary">Back</a>
    </div>
    </div>
</body>
</html>
