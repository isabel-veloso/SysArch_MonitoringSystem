<?php
include 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_number       = trim($_POST['id_number']);
    $last_name       = trim($_POST['last_name']);
    $first_name      = trim($_POST['first_name']);
    $middle_name     = trim($_POST['middle_name']);
    $course          = trim($_POST['course']);
    $course_level    = trim($_POST['course_level']);
    $email           = trim($_POST['email']);
    $address         = trim($_POST['address']);
    $password        = $_POST['password'];
    $repeat_password = $_POST['repeat_password'];

    if (empty($id_number) || empty($last_name) || empty($first_name) || empty($course) || empty($course_level) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $repeat_password) {
        $error = "Passwords do not match.";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM students WHERE id_number = '$id_number'");
        if (mysqli_num_rows($check) > 0) {
            $error = "ID number already registered.";
        } else {
            $check_email = mysqli_query($conn, "SELECT id FROM students WHERE email = '$email'");
            if (mysqli_num_rows($check_email) > 0) {
                $error = "Email already registered.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO students (id_number, last_name, first_name, middle_name, course, course_level, email, address, password)
                        VALUES ('$id_number', '$last_name', '$first_name', '$middle_name', '$course', '$course_level', '$email', '$address', '$hashed_password')";

                if (mysqli_query($conn, $sql)) {
                    $success = "Account created successfully! You can now <a href='login.php' class='fw-bold link-purple'>login</a>.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-uc">
    <div class="container-fluid px-4">
        <span class="navbar-brand-text">College of Computer Studies Sit-in Monitoring System</span>
        <div class="navbar-links">
            <a href="#" class="nav-link-uc">Home</a>
            <a href="#" class="nav-link-uc">About</a>
            <a href="login.php" class="nav-link-uc">Login</a>
            <a href="register.php" class="nav-link-uc">Register</a>
        </div>
    </div>
</nav>

<div class="login-container">

    <div class="branding-side">
        <div class="logo-row">
            <img src="images/universityofcebulogo.png" alt="University of Cebu Logo" class="uni-logo">
            <div class="logo-divider"></div>
            <img src="images/ccslogo.png" alt="CCS Logo" class="dept-logo">
        </div>
        <h4 class="mt-4 mb-1">College of Computer Studies</h4>
    </div>

    <div class="form-side">
        <h2>Register</h2>
        <p class="text-muted mb-3">Create an account.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success py-2 small"><?= $success ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">ID NUMBER</label>
                <input type="text" name="id_number" class="form-control" placeholder="e.g. 23123456" value="<?= htmlspecialchars($_POST['id_number'] ?? '') ?>">
            </div>
            <div class="row g-2 mb-3">
                <div class="col">
                    <label class="form-label small fw-bold">LAST NAME</label>
                    <input type="text" name="last_name" class="form-control" placeholder="Dela Cruz" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
                </div>
                <div class="col">
                    <label class="form-label small fw-bold">FIRST NAME</label>
                    <input type="text" name="first_name" class="form-control" placeholder="Juan" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">MIDDLE NAME</label>
                <input type="text" name="middle_name" class="form-control" placeholder="Santos" value="<?= htmlspecialchars($_POST['middle_name'] ?? '') ?>">
            </div>
            <div class="row g-2 mb-3">
                <div class="col">
                    <label class="form-label small fw-bold">COURSE</label>
                    <select name="course" class="form-control">
                        <option value="" disabled <?= empty($_POST['course']) ? 'selected' : '' ?>>Select course</option>
                        <option value="BSIT" <?= ($_POST['course'] ?? '') == 'BSIT' ? 'selected' : '' ?>>BS Information Technology</option>
                        <option value="BSCS" <?= ($_POST['course'] ?? '') == 'BSCS' ? 'selected' : '' ?>>BS Computer Science</option>
                        <option value="BSCE" <?= ($_POST['course'] ?? '') == 'BSCE' ? 'selected' : '' ?>>BS Computer Engineering</option>
                        <option value="BSHM"  <?= ($_POST['course'] ?? '') == 'BSHM'  ? 'selected' : '' ?>>BS Hospitality Management</option>
                        <option value="BSA"  <?= ($_POST['course'] ?? '') == 'BSA'  ? 'selected' : '' ?>>BS Accountancy</option>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label small fw-bold">COURSE LEVEL</label>
                    <select name="course_level" class="form-control">
                        <option value="" disabled <?= empty($_POST['course_level']) ? 'selected' : '' ?>>Select level</option>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <option value="<?= $i ?>" <?= ($_POST['course_level'] ?? '') == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">EMAIL</label>
                <input type="email" name="email" class="form-control" placeholder="student@uc.edu.ph" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">ADDRESS</label>
                <input type="text" name="address" class="form-control" placeholder="Cebu City" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="Create a password">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">REPEAT PASSWORD</label>
                <input type="password" name="repeat_password" class="form-control" placeholder="Repeat your password">
            </div>
            <button type="submit" class="btn btn-primary-uc w-100 mb-3 text-white">Register Account</button>
        </form>
        <div class="text-center small text-muted">
            Already have an account? <a href="login.php" class="fw-bold text-decoration-none link-purple">Sign In</a>
        </div>
    </div>

</div>
</body>
</html>