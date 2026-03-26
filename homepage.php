<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id_pk = $_SESSION['student_id'];

$query = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $student_id_pk);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$student = mysqli_fetch_assoc($result);
$avatar_src = !empty($student['profile_picture'])
    ? htmlspecialchars($student['profile_picture'])
    : "https://ui-avatars.com/api/?name=" . urlencode($student['first_name'] . '+' . $student['last_name']) . "&background=003366&color=fff&size=128";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS - Home</title>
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
            <a href="homepage.php" class="nav-link-uc active">Home</a>
            <a href="profile.php" class="nav-link-uc">Edit Profile</a>
            <a href="" class="nav-link-uc">History</a>
            <a href="" class="nav-link-uc">Reservation</a>
            <a href="login.php" class="nav-link-uc nav-link-logout">Logout</a>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="container-fluid px-4">
        <div class="row">

            <!-- Left: Student Info -->
            <div class="col-md-3">
                <div class="student-card">
                    <div class="student-card-header">Student Information</div>
                    <div class="student-card-body">

                        <div class="student-avatar-wrapper">
                            <div class="student-avatar" id="avatar-circle">
                                <?php if (!empty($student['profile_picture'])): ?>
                                    <img src="<?= htmlspecialchars($student['profile_picture']) ?>" alt="Profile Picture" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                                <?php endif; ?>
                            </div>
                        </div>

                        <ul class="student-info-list">
                            <li>
                                <span><strong>Name:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></span>
                            </li>
                            <li>
                                <span><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?></span>
                            </li>
                            <li>
                                <span><strong>Year:</strong> <?= htmlspecialchars($student['course_level']) ?></span>
                            </li>
                            <li>
                                <span><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></span>
                            </li>
                            <li>
                                <span><strong>Address:</strong> <?= htmlspecialchars($student['address']) ?></span>
                            </li>
                            <li>
                                <span><strong>Session:</strong> <?= htmlspecialchars($student['session'] ?? 30) ?></span>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

</body>
</html>