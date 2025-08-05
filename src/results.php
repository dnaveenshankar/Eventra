<?php
include 'db.php';

if (!isset($_GET['event_id'])) {
    echo "Invalid event ID.";
    exit;
}

$event_id = intval($_GET['event_id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $winner = trim($_POST['winner']);
    $runner_up = trim($_POST['runner_up']);
    $special_mention = trim($_POST['special_mention']);

    // Insert result
    $stmt = $conn->prepare("INSERT INTO results (event_id, winner, runner_up, special_mention) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $event_id, $winner, $runner_up, $special_mention);
    $stmt->execute();

    // Update event status
    $conn->query("UPDATE events SET status = 'RESULT DECLARED' WHERE id = $event_id");

    $message = "✅ Results submitted and event marked as RESULT DECLARED!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Declare Results | Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .result-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <div class="container result-container">
        <h2 class="mb-4 text-center">🏆 Declare Event Results</h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-success text-center"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="winner" class="form-label">Winner</label>
                <input type="text" name="winner" id="winner" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="runner_up" class="form-label">Runner Up</label>
                <input type="text" name="runner_up" id="runner_up" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="special_mention" class="form-label">Special Mention (Optional)</label>
                <input type="text" name="special_mention" id="special_mention" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Results</button>
        </form>

        <div class="mt-3 text-center">
            <a href="my_events.php" class="btn btn-secondary">🔙 Back to My Events</a>
        </div>
    </div>
</body>
</html>
