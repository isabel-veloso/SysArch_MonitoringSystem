<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = intval($_POST['student_id']);
    $purpose    = trim($_POST['purpose']);
    $lab        = trim($_POST['lab']);

    if (empty($purpose) || empty($lab)) {
        header("Location: admindashboard.php");
        exit();
    }

    // Get current session count
    $stmt = mysqli_prepare($conn, "SELECT session FROM students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);

    if (!$student) {
        header("Location: admindashboard.php");
        exit();
    }

    $current_session = intval($student['session'] ?? 30);

    if ($current_session <= 0) {
        // No sessions left — redirect with error
        header("Location: admindashboard.php?error=no_sessions");
        exit();
    }

    // Deduct 1 session
    $new_session = $current_session - 1;
    $update = mysqli_prepare($conn, "UPDATE students SET session = ? WHERE id = ?");
    mysqli_stmt_bind_param($update, "ii", $new_session, $student_id);
    mysqli_stmt_execute($update);

    // Redirect back to dashboard with success
    header("Location: admindashboard.php?success=sitin");
    exit();
}

header("Location: admindashboard.php");
exit();
?>