<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Events Dashboard | Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f8;
        }
        .dashboard-container {
            max-width: 960px;
            width: 100%;
            background: #fff;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }
        .card {
            border-radius: 16px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .btn {
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="container dashboard-container text-center">
            <h2 class="mb-4">🎯 Event Creator Dashboard</h2>
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card p-4">
                        <h5>➕ Create New Event</h5>
                        <a href="create_event.php" class="btn btn-primary mt-3 w-100">Go</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4">
                        <h5>📋 View My Events</h5>
                        <a href="my_events.php" class="btn btn-success mt-3 w-100">Go</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4">
                        <h5>📊 Analytics</h5>
                        <a href="event_analytics.php" class="btn btn-info mt-3 w-100">Go</a>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="dashboard.php" class="btn btn-secondary">🔙 Back</a>
            </div>
        </div>
    </div>
</body>
</html>
