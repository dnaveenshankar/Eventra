<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get all registrations for this user
$stmt = $conn->prepare("
    SELECT r.registration_code, r.attendance, e.*
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = ?
    ORDER BY e.date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tickets = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Tickets | Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f8;
        }
        .container-box {
            max-width: 960px;
            margin: 2rem auto;
            background: #ffffff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        .ticket-card {
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }
        .ticket-card:hover {
            transform: scale(1.01);
        }
        .event-poster {
            height: 180px;
            width: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container container-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>🎟️ My Tickets</h2>
            <a href="s_events_dashboard.php" class="btn btn-secondary">⬅️ Back</a>
        </div>

        <?php if (empty($tickets)): ?>
            <div class="alert alert-info">You haven't registered for any events yet.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($tickets as $ticket): ?>
                    <div class="col-md-6">
                        <div class="card ticket-card">
                            <img src="<?= htmlspecialchars($ticket['poster'] ?: 'assets/logo.png') ?>" class="event-poster" alt="Poster">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($ticket['event_name']) ?></h5>
                                <p class="mb-1"><strong>Date:</strong> <?= $ticket['date'] ?></p>
                                <p class="mb-1"><strong>Type:</strong> <?= htmlspecialchars($ticket['event_type']) ?></p>
                                <p class="mb-1"><strong>Registration Code:</strong> <code><?= $ticket['registration_code'] ?></code></p>
                                <p class="mb-3"><strong>Attendance:</strong> <?= $ticket['attendance'] ?></p>
                                <a href="view_ticket.php?code=<?= urlencode($ticket['registration_code']) ?>" class="btn btn-outline-primary w-100">🎫 View Ticket</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
