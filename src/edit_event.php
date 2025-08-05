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
$error = '';
$success = '';

// Fetch event
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Event not found or unauthorized.");
}

$event = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = $_POST['event_name'];
    $description = $_POST['description'];
    $event_type = $_POST['event_type'];
    $date = $_POST['date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $promo_video = $_POST['promo_video'] ?? '';
    $reg_deadline = $_POST['reg_deadline'];
    $entry_fees = $_POST['entry_fees'];
    $hosted_by = $_POST['hosted_by'];
    $venue = $_POST['venue'];
    $website = $_POST['website'];
    $status = $_POST['status'];

    $poster = $event['poster'] ?? "assets/logo.png";

    // Poster upload (optional)
    if (!empty($_FILES['poster']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["poster"]["name"]);
        $targetFile = $targetDir . $filename;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFile)) {
                // Remove old poster if it's not the default
                if ($poster !== 'assets/logo.png' && file_exists($poster)) {
                    unlink($poster);
                }
                $poster = $targetFile;
            } else {
                $error = "Failed to upload new poster.";
            }
        } else {
            $error = "Invalid file type.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE events SET event_name=?, description=?, event_type=?, date=?, start_time=?, end_time=?, promo_video=?, reg_deadline=?, entry_fees=?, hosted_by=?, venue=?, website=?, poster=?, status=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssssssdsssssii", $event_name, $description, $event_type, $date, $start_time, $end_time, $promo_video, $reg_deadline, $entry_fees, $hosted_by, $venue, $website, $poster, $status, $event_id, $user_id);

        if ($stmt->execute()) {
            $success = "Event updated successfully.";
        } else {
            $error = "Failed to update event.";
        }
    }
}

// YouTube ID extractor
function isValidYouTubeUrl($url) {
    return preg_match('/^(https?\:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/', $url);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event | Enentra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .event-form-container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            overflow-y: auto;
            max-height: 95vh;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        iframe {
            width: 100%;
            height: 300px;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container event-form-container">
        <h2>Edit Event</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Event Poster</label>
                    <input type="file" name="poster" class="form-control">
                    <?php if (!empty($event['poster'])): ?>
                        <img src="<?= $event['poster'] ?>" class="img-thumbnail mt-2" style="height:100px;">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Event Name</label>
                    <input type="text" name="event_name" class="form-control" value="<?= htmlspecialchars($event['event_name']) ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" required><?= htmlspecialchars($event['description']) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Event Type</label>
                    <input type="text" name="event_type" class="form-control" value="<?= htmlspecialchars($event['event_type']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="<?= $event['date'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Registration Deadline</label>
                    <input type="date" name="reg_deadline" class="form-control" value="<?= $event['reg_deadline'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" value="<?= $event['start_time'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" value="<?= $event['end_time'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Entry Fees (₹)</label>
                    <input type="number" name="entry_fees" class="form-control" step="0.01" value="<?= $event['entry_fees'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Hosted By</label>
                    <input type="text" name="hosted_by" class="form-control" value="<?= htmlspecialchars($event['hosted_by']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" class="form-control" value="<?= htmlspecialchars($event['venue']) ?>" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Website (optional)</label>
                    <input type="url" name="website" class="form-control" value="<?= htmlspecialchars($event['website']) ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Promo Video / Teaser (YouTube link)</label>
                    <input type="url" name="promo_video" class="form-control" value="<?= htmlspecialchars($event['promo_video']) ?>">

                    <?php
                    if (!empty($event['promo_video']) && isValidYouTubeUrl($event['promo_video'])) {
                        preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11}).*/', $event['promo_video'], $matches);
                        if (isset($matches[1])) {
                            $videoId = $matches[1];
                            echo "<iframe src='https://www.youtube.com/embed/$videoId' frameborder='0' allowfullscreen></iframe>";
                        }
                    }
                    ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option <?= $event['status'] == 'Event Created' ? 'selected' : '' ?>>Event Created</option>
                        <option <?= $event['status'] == 'Awaiting Results' ? 'selected' : '' ?>>Awaiting Results</option>
                        <option <?= $event['status'] == 'Results Declared' ? 'selected' : '' ?>>Results Declared</option>
                    </select>
                </div>
            </div>
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">Update Event</button>
                <a href="my_events.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
