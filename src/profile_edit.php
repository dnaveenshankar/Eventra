<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch existing user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize & assign fields
    $name = trim($_POST['name'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $age = (!empty($dob) && strtotime($dob)) ? date_diff(date_create($dob), date_create('today'))->y : null;

    $emp_id = trim($_POST['emp_id'] ?? '') ?: null;
    $mobile = trim($_POST['mobile'] ?? '') ?: null;
    $organization = trim($_POST['organization'] ?? '') ?: null;
    $employment_status = trim($_POST['employment_status'] ?? '') ?: null;
    $email = trim($_POST['email'] ?? '') ?: null;
    $address = trim($_POST['address'] ?? '') ?: null;
    $gender = trim($_POST['gender'] ?? '') ?: null;
    $designation = trim($_POST['designation'] ?? '') ?: null;

    $linkedin = trim($_POST['linkedin'] ?? '') ?: null;
    $github = trim($_POST['github'] ?? '') ?: null;
    $twitter = trim($_POST['twitter'] ?? '') ?: null;
    $instagram = trim($_POST['instagram'] ?? '') ?: null;

    $photoPath = $user['photo'] ?? null;

    // Handle image upload
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $fileName = basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . time() . "_" . $fileName;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
                $photoPath = $targetFile;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    // Update DB
    if (empty($error)) {
        $sql = "UPDATE users SET 
            name=?, dob=?, age=?, emp_id=?, mobile=?, organization=?, employment_status=?, email=?, address=?, gender=?, 
            designation=?, photo=?, linkedin=?, github=?, twitter=?, instagram=? 
            WHERE id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssisssssssssssssi",
            $name,
            $dob,
            $age,
            $emp_id,
            $mobile,
            $organization,
            $employment_status,
            $email,
            $address,
            $gender,
            $designation,
            $photoPath,
            $linkedin,
            $github,
            $twitter,
            $instagram,
            $user_id
        );


        if ($stmt->execute()) {
            $success = "Profile updated successfully.";
            header("Refresh:1");
        } else {
            $error = "Failed to update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profile | Enentra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
        }

        .container {
            max-width: 960px;
            margin-top: 40px;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4">Update Profile</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                    required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" id="dob" class="form-control"
                        value="<?= htmlspecialchars($user['dob'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" id="age" class="form-control"
                        value="<?= htmlspecialchars($user['age'] ?? '') ?>" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Employee ID / Roll Number</label>
                    <input type="text" name="emp_id" class="form-control"
                        value="<?= htmlspecialchars($user['emp_id'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="mobile" class="form-control"
                        value="<?= htmlspecialchars($user['mobile'] ?? '') ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Organization / Institution</label>
                    <input type="text" name="organization" class="form-control"
                        value="<?= htmlspecialchars($user['organization'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Employment Status</label>
                    <input type="text" name="employment_status" class="form-control"
                        value="<?= htmlspecialchars($user['employment_status'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email ID</label>
                <input type="email" name="email" class="form-control"
                    value="<?= htmlspecialchars($user['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control">
                        <option value="">Select</option>
                        <option value="Male" <?= ($user['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($user['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female
                        </option>
                        <option value="Other" <?= ($user['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Designation / Course & Year</label>
                    <input type="text" name="designation" class="form-control"
                        value="<?= htmlspecialchars($user['designation'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Photo Upload</label><br>
                <?php if (!empty($user['photo'])): ?>
                    <img src="<?= htmlspecialchars($user['photo']) ?>" class="profile-pic mb-2"><br>
                <?php endif; ?>
                <input type="file" name="photo" class="form-control">
            </div>

            <h5 class="mt-4">Social Media Links (Optional)</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">LinkedIn</label>
                    <input type="url" name="linkedin" class="form-control"
                        value="<?= htmlspecialchars($user['linkedin'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">GitHub</label>
                    <input type="url" name="github" class="form-control"
                        value="<?= htmlspecialchars($user['github'] ?? '') ?>">
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">Twitter / X</label>
                    <input type="url" name="twitter" class="form-control"
                        value="<?= htmlspecialchars($user['twitter'] ?? '') ?>">
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">Instagram</label>
                    <input type="url" name="instagram" class="form-control"
                        value="<?= htmlspecialchars($user['instagram'] ?? '') ?>">
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <button type="submit" class="btn btn-primary">Save Profile</button>
            </div>
        </form>
    </div>

    <script>
        function calculateAge() {
            const dobInput = document.getElementById('dob');
            const ageInput = document.getElementById('age');
            const dob = new Date(dobInput.value);
            const today = new Date();

            if (dob instanceof Date && !isNaN(dob)) {
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                ageInput.value = age;
            } else {
                ageInput.value = '';
            }
        }

        document.getElementById('dob').addEventListener('change', calculateAge);

        // Run once when the page loads (if dob has value)
        window.addEventListener('DOMContentLoaded', calculateAge);
    </script>

</body>

</html>