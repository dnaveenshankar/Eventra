<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['event_id'])) {
    die("Event ID is required.");
}

$event_id = intval($_GET['event_id']);

// Handle attendance marking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    $registration_id = intval($_POST['registration_id']);
    $attendance = $_POST['attendance'];
    
    $stmt = $conn->prepare("UPDATE registrations SET attendance = ? WHERE id = ?");
    $stmt->bind_param("si", $attendance, $registration_id);
    $stmt->execute();
}

// Fetch registrations
$stmt = $conn->prepare("SELECT r.*, u.name FROM registrations r JOIN users u ON r.user_id = u.id WHERE r.event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$registrations = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registrations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f5;
        }
        .container-box {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-top: 3rem;
        }
        .table td, .table th {
            vertical-align: middle;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="container-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>📋 Registrations for Event ID: <?= $event_id ?></h3>
            <div>
                <a href="read_qr.php?event_id=<?= $event_id ?>" class="btn btn-dark me-2">📷 Scan QR for Attendance</a>
                <a href="my_events.php" class="btn btn-secondary">🔙 Back</a>
            </div>
        </div>

        <input type="text" class="form-control mb-3" id="searchInput" placeholder="🔍 Search by Name or Code">

        <table class="table table-bordered table-hover" id="registrationTable">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Registration Code</th>
                    <th>Name</th>
                    <th>Attendance</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = $registrations->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['registration_code']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>
                        <span class="badge 
                            <?= $row['attendance'] == 'PRESENT' ? 'bg-success' : 
                                ($row['attendance'] == 'ABSENT' ? 'bg-danger' : 
                                ($row['attendance'] == 'PARTIAL PRESENT' ? 'bg-warning text-dark' : 'bg-secondary')) ?>">
                            <?= $row['attendance'] ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm" onclick="viewProfile('<?= htmlspecialchars($row['name']) ?>', '<?= $row['registration_code'] ?>')">👤 View</button>
                        <form action="" method="POST" class="d-inline">
                            <input type="hidden" name="registration_id" value="<?= $row['id'] ?>">
                            <select name="attendance" class="form-select d-inline w-auto">
                                <option value="NOT MARKED" <?= $row['attendance'] == 'NOT MARKED' ? 'selected' : '' ?>>Not Marked</option>
                                <option value="PRESENT" <?= $row['attendance'] == 'PRESENT' ? 'selected' : '' ?>>Present</option>
                                <option value="ABSENT" <?= $row['attendance'] == 'ABSENT' ? 'selected' : '' ?>>Absent</option>
                                <option value="PARTIAL PRESENT" <?= $row['attendance'] == 'PARTIAL PRESENT' ? 'selected' : '' ?>>Partial Present</option>
                            </select>
                            <button type="submit" name="mark_attendance" class="btn btn-primary btn-sm">✅ Mark</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">👤 Profile Details</h5></div>
      <div class="modal-body" id="profileContent">
        <!-- Profile details go here -->
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Search Filter
    document.getElementById("searchInput").addEventListener("input", function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll("#registrationTable tbody tr");

        rows.forEach(row => {
            const name = row.cells[2].innerText.toLowerCase();
            const code = row.cells[1].innerText.toLowerCase();
            row.style.display = name.includes(filter) || code.includes(filter) ? "" : "none";
        });
    });

    function viewProfile(name, code) {
        const content = `
            <p><strong>Name:</strong> ${name}</p>
            <p><strong>Registration Code:</strong> ${code}</p>
            <p><strong>Status:</strong> Virtual Registered User</p>
        `;
        document.getElementById('profileContent').innerHTML = content;
        new bootstrap.Modal(document.getElementById('profileModal')).show();
    }
</script>
</body>
</html>
