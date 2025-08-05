<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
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
    $status = "Event Created"; // Default
    $poster = "./assets/logo.png"; // Default

    // Handle poster upload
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
                $poster = $targetFile;
            } else {
                $error = "Failed to upload poster.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO events (user_id, event_name, description, event_type, date, start_time, end_time, promo_video, reg_deadline, entry_fees, hosted_by, venue, website, poster, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssssdsssss", $user_id, $event_name, $description, $event_type, $date, $start_time, $end_time, $promo_video, $reg_deadline, $entry_fees, $hosted_by, $venue, $website, $poster, $status);

        if ($stmt->execute()) {
            $success = "Event created successfully.";
        } else {
            $error = "Error saving event.";
        }
    }
}

function isValidYouTubeUrl($url) {
    return preg_match('/^(https?\:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/', $url);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Event | Enentra</title>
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
    <h2>Create New Event</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Event Poster (optional)</label>
                <input type="file" name="poster" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Event Name</label>
                <input type="text" name="event_name" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Event Type</label>
                <input type="text" name="event_type" class="form-control" placeholder="e.g., Workshop, Seminar" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Registration Deadline</label>
                <input type="date" name="reg_deadline" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Entry Fees (₹)</label>
                <input type="number" name="entry_fees" class="form-control" step="0.01">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hosted By</label>
                <input type="text" name="hosted_by" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Venue</label>
                <input type="text" name="venue" class="form-control" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Website (optional)</label>
                <input type="url" name="website" class="form-control">
            </div>
            <div class="col-md-12">
                <label class="form-label">Promo Video / Teaser (YouTube link)</label>
                <input type="url" name="promo_video" class="form-control" placeholder="https://youtube.com/..." value="<?= htmlspecialchars($_POST['promo_video'] ?? '') ?>">

                <?php
                if (!empty($_POST['promo_video']) && isValidYouTubeUrl($_POST['promo_video'])) {
                    preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11}).*/', $_POST['promo_video'], $matches);
                    if (isset($matches[1])) {
                        $videoId = $matches[1];
                        echo "<iframe src='https://www.youtube.com/embed/$videoId' frameborder='0' allowfullscreen></iframe>";
                    }
                }
                ?>
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary">Create Event</button>
            <a href="c_events_dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
</body>
</html>
