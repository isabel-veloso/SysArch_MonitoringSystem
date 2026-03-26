<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id_pk = $_SESSION['student_id'];
$message = "";

$query = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $student_id_pk);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$student = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $last_name    = trim($_POST['last_name']);
    $first_name   = trim($_POST['first_name']);
    $middle_name  = trim($_POST['middle_name']);
    $address      = trim($_POST['address']);
    $course       = trim($_POST['course']);
    $course_level = trim($_POST['course_level']);
    $profile_picture = $student['profile_picture'];

    if (!empty($_FILES['profile_picture']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['profile_picture']['type'];
        $file_size = $_FILES['profile_picture']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $message = "<div class='alert alert-danger py-2 small'>Only JPG, PNG, GIF, or WEBP images are allowed.</div>";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $message = "<div class='alert alert-danger py-2 small'>Image must be under 2MB.</div>";
        } else {
            $upload_dir = "uploads/profiles/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $filename = "student_" . $student_id_pk . "_" . time() . "." . $ext;
            $destination = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $destination)) {
                $profile_picture = $destination;
            }
        }
    }

    if (empty($message)) {
        $stmt = mysqli_prepare($conn, "UPDATE students SET last_name=?, first_name=?, middle_name=?, address=?, course=?, course_level=?, profile_picture=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssssssi", $last_name, $first_name, $middle_name, $address, $course, $course_level, $profile_picture, $student_id_pk);

        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='alert alert-success py-2 small'>Profile updated successfully!</div>";
            $student['last_name']       = $last_name;
            $student['first_name']      = $first_name;
            $student['middle_name']     = $middle_name;
            $student['address']         = $address;
            $student['course']          = $course;
            $student['course_level']    = $course_level;
            $student['profile_picture'] = $profile_picture;
        } else {
            $message = "<div class='alert alert-danger py-2 small'>Error updating profile.</div>";
        }
    }
}

$avatar_src = !empty($student['profile_picture'])
    ? htmlspecialchars($student['profile_picture'])
    : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS - Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-uc">
    <div class="container-fluid px-4">
        <span class="navbar-brand-text">College of Computer Studies Sit-in Monitoring System</span>
        <div class="navbar-links">
            <a href="homepage.php" class="nav-link-uc">Home</a>
            <a href="profile.php" class="nav-link-uc active">Edit Profile</a>
            <a href="" class="nav-link-uc">History</a>
            <a href="" class="nav-link-uc">Reservation</a>
            <a href="login.php" class="nav-link-uc nav-link-logout">Logout</a>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="profile-card">
                    <h2>Edit Profile</h2>
                    <p class="text-muted mb-4">Update your personal information.</p>

                    <?= $message ?>

                    <form action="profile.php" method="POST" enctype="multipart/form-data">
                        <div class="row">

                            <!-- Left: Form fields -->
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">ID NUMBER</label>
                                    <input type="text" class="form-control readonly-input" value="<?= htmlspecialchars($student['id_number']) ?>" readonly>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col">
                                        <label class="form-label small fw-bold">LAST NAME</label>
                                        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($student['last_name']) ?>">
                                    </div>
                                    <div class="col">
                                        <label class="form-label small fw-bold">FIRST NAME</label>
                                        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($student['first_name']) ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">MIDDLE NAME</label>
                                    <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($student['middle_name']) ?>">
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col">
                                        <label class="form-label small fw-bold">COURSE</label>
                                        <select name="course" class="form-control">
                                            <option value="BSIT"  <?= $student['course'] == 'BSIT'  ? 'selected' : '' ?>>BS Information Technology</option>
                                            <option value="BSCS"  <?= $student['course'] == 'BSCS'  ? 'selected' : '' ?>>BS Computer Science</option>
                                            <option value="BSCE"  <?= $student['course'] == 'BSCE'  ? 'selected' : '' ?>>BS Computer Engineering</option>
                                            <option value="ACT"   <?= $student['course'] == 'BSHM'   ? 'selected' : '' ?>>BS Hospitality Management</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label class="form-label small fw-bold">YEAR LEVEL</label>
                                        <select name="course_level" class="form-control">
                                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                                <option value="<?= $i ?>" <?= $student['course_level'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">ADDRESS</label>
                                    <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($student['address']) ?>">
                                </div>
                            </div>

                            <!-- Right: Profile picture -->
                            <div class="col-md-4 d-flex flex-column align-items-center justify-content-center">
                                <div class="profile-pic-preview mb-3" id="pic-wrapper">
                                    <?php if (!empty($student['profile_picture'])): ?>
                                        <img src="<?= $avatar_src ?>" alt="Profile Picture" id="pic-preview" class="w-100 h-100" style="border-radius:50%; object-fit:cover;">
                                    <?php else: ?>
                                        <img src="" alt="" id="pic-preview" class="w-100 h-100 d-none" style="border-radius:50%; object-fit:cover;">
                                    <?php endif; ?>
                                </div>
                                <label for="profile_picture" class="btn-outline-uc">Change Photo</label>
                                <input type="file" name="profile_picture" id="profile_picture" accept="image/*" class="d-none" onchange="previewImage(this)">
                                <small class="text-muted mt-2 text-center">JPG, PNG, GIF or WEBP</small>
                            </div>

                        </div>

                        <hr class="mt-3 mb-4">
                        <button type="submit" name="update_profile" class="btn btn-primary-uc text-white px-5">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('pic-preview');
                img.src = e.target.result;
                img.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</body>
</html>