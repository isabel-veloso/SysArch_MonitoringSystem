<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_number = trim($_POST['student_id']);
    $password  = $_POST['password'];

    if (empty($id_number) || empty($password)) {
        $error = "Please enter your ID and password.";
    } else {
        // Check admin table first
        $admin_result = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$id_number'");
        $admin = mysqli_fetch_assoc($admin_result);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: admindashboard.php");
            exit();
        } else {
            // Check students table
            $result = mysqli_query($conn, "SELECT * FROM students WHERE id_number = '$id_number'");
            $student = mysqli_fetch_assoc($result);

            if ($student && password_verify($password, $student['password'])) {
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['id_number']  = $student['id_number'];
                $_SESSION['name']       = $student['first_name'] . ' ' . $student['last_name'];
                header("Location: homepage.php");
                exit();
            } else {
                $error = "Invalid ID or password.";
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
    <title>CCS - Login</title>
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
        <h2>Login</h2>
        <p class="text-muted mb-4">Please login to your account.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= $error ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">STUDENT ID</label>
                <input type="text" name="student_id" class="form-control" placeholder="e.g. 23123456" value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">PASSWORD</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control" id="login-password" placeholder="••••••••">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('login-password', this)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember_me" id="remember-me">
                    <label class="form-check-label small text-muted" for="remember-me">Remember me</label>
                </div>
                <a href="#" class="small text-decoration-none link-purple fw-semibold">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary-uc w-100 mb-3 text-white">Login</button>
        </form>
        <div class="text-center small text-muted">
            New here? <a href="register.php" class="fw-bold text-decoration-none link-purple">Create an Account</a>
        </div>
    </div>

</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.innerHTML = isPassword
            ? `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/>
                <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829z"/>
                <path d="M3.35 5.47c-.18.16-.353.322-.518.487A13.134 13.134 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7.029 7.029 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12-.708.708z"/>
               </svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
               </svg>`;
    }
</script>

</body>
</html>