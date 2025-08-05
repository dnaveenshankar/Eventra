<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch registered events + result data if available
$stmt = $conn->prepare("
    SELECT 
        r.registration_code, 
        r.attendance, 
        e.*, 
        res.winner, res.runner_up, res.special_mention 
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    LEFT JOIN results res ON res.event_id = e.id
    WHERE r.user_id = ?
    ORDER BY e.date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$registrations = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Events | Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f8;
        }
        .container-box {
            max-width: 960px;
            margin: 2rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }
        .event-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            overflow: hidden;
        }
        .event-poster {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-body {
            padding: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container container-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>🎫 Registered Events</h2>
            <a href="s_events_dashboard.php" class="btn btn-secondary">⬅️ Back</a>
        </div>

        <?php if (empty($registrations)): ?>
            <div class="alert alert-info">You haven't registered for any events yet.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($registrations as $index => $event): ?>
                    <div class="col-md-6">
                        <div class="card event-card">
                            <img src="<?= htmlspecialchars($event['poster'] ?: 'assets/logo.png') ?>" class="event-poster" alt="Event Poster">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($event['event_name']) ?></h5>
                                <p class="mb-1"><strong>Date:</strong> <?= $event['date'] ?></p>
                                <p class="mb-1"><strong>Type:</strong> <?= htmlspecialchars($event['event_type']) ?></p>
                                <p class="mb-1"><strong>Registration Code:</strong> <code><?= htmlspecialchars($event['registration_code']) ?></code></p>
                                <p class="mb-3"><strong>Attendance:</strong> <?= $event['attendance'] ?></p>

                                <a href="view_ticket.php?code=<?= urlencode($event['registration_code']) ?>" class="btn btn-outline-primary w-100 mb-2">🎟️ View Ticket</a>

                                <?php if (!empty($event['winner']) || !empty($event['runner_up']) || !empty($event['special_mention'])): ?>
                                    <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#resultModal<?= $index ?>">🏆 View Results</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Result Modal -->
                    <div class="modal fade" id="resultModal<?= $index ?>" tabindex="-1" aria-labelledby="resultModalLabel<?= $index ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title" id="resultModalLabel<?= $index ?>">🏆 Results - <?= htmlspecialchars($event['event_name']) ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Winner:</strong> <?= $event['winner'] ?: 'Not Declared' ?></p>
                                    <p><strong>Runner Up:</strong> <?= $event['runner_up'] ?: 'Not Declared' ?></p>
                                    <p><strong>Special Mention:</strong> <?= $event['special_mention'] ?: 'Not Declared' ?></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
