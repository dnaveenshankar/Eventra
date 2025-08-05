<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$name = $user['name'] ?? 'User';

// Required fields for profile completion
$required_fields = [
    'emp_id', 'mobile', 'organization', 'employment_status',
    'email', 'address', 'age', 'gender', 'designation', 'photo'
];

$total = count($required_fields);
$filled = 0;

foreach ($required_fields as $field) {
    if (!empty($user[$field])) {
        $filled++;
    }
}

$profile_completion = round(($filled / $total) * 100);
$profile_complete = ((int)$profile_completion === 100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Enentra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .dashboard-container {
            max-width: 960px;
            width: 100%;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        .card {
            border-radius: 16px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .btn[disabled] {
            pointer-events: none;
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="container dashboard-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Welcome, <?= htmlspecialchars($name) ?>!</h2>
                    <small class="text-muted">Profile Completion: <?= $profile_completion ?>%</small>
                </div>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>

            <?php if (!$profile_complete): ?>
                <div class="alert alert-warning">
                    <strong>Your profile is only <?= $profile_completion ?>% complete.</strong><br>
                    Please <a href="profile_edit.php" class="alert-link">update your profile</a> to proceed.<br>
                    <strong>Until then, event actions are disabled.</strong>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-center p-4">
                        <h5>🔍 Search Events</h5>
                        <?php if ($profile_complete): ?>
                            <a href="s_events_dashboard.php" class="btn btn-primary mt-2 w-100">Go</a>
                        <?php else: ?>
                            <button class="btn btn-primary mt-2 w-100" disabled>🚫</button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card text-center p-4">
                        <h5>➕ Create Events</h5>
                        <?php if ($profile_complete): ?>
                            <a href="c_events_dashboard.php" class="btn btn-success mt-2 w-100">Go</a>
                        <?php else: ?>
                            <button class="btn btn-success mt-2 w-100" disabled>🚫</button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card text-center p-4">
                        <h5>👤 Update Profile</h5>
                        <a href="profile_edit.php" class="btn btn-secondary mt-2 w-100">Go</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
