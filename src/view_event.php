<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Missing event ID.");
}

$user_id = $_SESSION['user_id'];
$event_id = intval($_GET['id']);

// Fetch event (user must be owner)
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Event not found or unauthorized access.");
}

$event = $result->fetch_assoc();

// Extract YouTube video ID if valid
function extractYouTubeID($url) {
    if (preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11}).*/', $url, $matches)) {
        return $matches[1];
    }
    return false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Event | Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .event-view-container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .poster {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        iframe {
            width: 100%;
            height: 300px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container event-view-container">
    <h2><?= htmlspecialchars($event['event_name']) ?></h2>
    <p><strong>Status:</strong> <?= htmlspecialchars($event['status']) ?></p>

    <img src="<?= htmlspecialchars($event['poster'] ?? 'assets/logo.png') ?>" alt="Poster" class="poster">

    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($event['description'])) ?></p>
    <p><strong>Type:</strong> <?= htmlspecialchars($event['event_type']) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
    <p><strong>Start Time:</strong> <?= htmlspecialchars($event['start_time']) ?></p>
    <p><strong>End Time:</strong> <?= htmlspecialchars($event['end_time']) ?></p>
    <p><strong>Registration Deadline:</strong> <?= htmlspecialchars($event['reg_deadline']) ?></p>
    <p><strong>Entry Fees:</strong> ₹<?= htmlspecialchars($event['entry_fees']) ?></p>
    <p><strong>Hosted By:</strong> <?= htmlspecialchars($event['hosted_by']) ?></p>
    <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>

    <?php if (!empty($event['website'])): ?>
        <p><strong>Website:</strong> <a href="<?= htmlspecialchars($event['website']) ?>" target="_blank"><?= htmlspecialchars($event['website']) ?></a></p>
    <?php endif; ?>

    <?php
    $videoId = extractYouTubeID($event['promo_video']);
    if ($videoId):
    ?>
        <div class="mt-4">
            <label><strong>Promo Video / Teaser</strong></label>
            <iframe src="https://www.youtube.com/embed/<?= $videoId ?>" frameborder="0" allowfullscreen></iframe>
        </div>
    <?php endif; ?>

    <div class="mt-4 text-end">
        <a href="my_events.php" class="btn btn-secondary">Back</a>
        <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn btn-primary">Edit Event</a>
    </div>
</div>

</body>
</html>
