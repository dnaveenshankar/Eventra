<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Update status if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id'], $_POST['status'])) {
    $event_id = intval($_POST['event_id']);
    $new_status = $_POST['status'];

    $updateStmt = $conn->prepare("UPDATE events SET status = ? WHERE id = ? AND user_id = ?");
    $updateStmt->bind_param("sii", $new_status, $event_id, $user_id);
    $updateStmt->execute();
}

// Fetch all events created by this user
$stmt = $conn->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Events | Enentra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f5;
        }

        .page-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
        }

        .container-box {
            max-width: 1000px;
            width: 100%;
            background: #ffffff;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            max-height: 90vh;
            overflow-y: auto;
        }

        .event-card {
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .event-poster {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .btn-group .btn {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="container-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">🎫 My Events</h2>
                <a href="c_events_dashboard.php" class="btn btn-secondary">⬅️ Back</a>
            </div>

            <?php if ($result->num_rows === 0): ?>
                <div class="alert alert-info">You have not created any events yet.</div>
            <?php else: ?>
                <div class="row g-4">
                    <?php while ($event = $result->fetch_assoc()): ?>
                        <div class="col-md-6">
                            <div class="card event-card">
                                <img src="<?= htmlspecialchars($event['poster'] ?? 'assets/logo.png') ?>" class="event-poster" alt="Poster">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($event['event_name']) ?></h5>
                                    <p class="card-text mb-1"><strong>Date:</strong> <?= $event['date'] ?></p>
                                    <p class="card-text mb-1"><strong>Type:</strong> <?= htmlspecialchars($event['event_type']) ?></p>
                                    <p class="card-text mb-2"><strong>Status:</strong> <?= htmlspecialchars($event['status']) ?></p>

                                    <div class="btn-group w-100" role="group">
                                        <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn btn-outline-primary">Edit</a>
                                        <a href="delete_event.php?id=<?= $event['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                                        <a href="view_event.php?id=<?= $event['id'] ?>" class="btn btn-outline-dark">View</a>
                                    </div>
                                    <div class="btn-group w-100 mt-2" role="group">
                                        <a href="view_registrations.php?event_id=<?= $event['id'] ?>" class="btn btn-outline-success">View Registrations</a>
                                        <a href="results.php?event_id=<?= $event['id'] ?>" class="btn btn-outline-warning">Results</a>
                                    </div>
                                    <div class="text-center mt-2">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#statusModal<?= $event['id'] ?>">Change Status</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Modal -->
                        <div class="modal fade" id="statusModal<?= $event['id'] ?>" tabindex="-1" aria-labelledby="statusModalLabel<?= $event['id'] ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="statusModalLabel<?= $event['id'] ?>">Change Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                                            <label class="form-label">Select new status:</label>
                                            <select name="status" class="form-select" required>
                                                <option value="Event Created" <?= $event['status'] == 'Event Created' ? 'selected' : '' ?>>Event Created</option>
                                                <option value="Awaiting Results" <?= $event['status'] == 'Awaiting Results' ? 'selected' : '' ?>>Awaiting Results</option>
                                                <option value="Results Declared" <?= $event['status'] == 'Results Declared' ? 'selected' : '' ?>>Results Declared</option>
                                            </select>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update Status</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
