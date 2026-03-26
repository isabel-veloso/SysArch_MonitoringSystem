<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$search_error = "";
$found_student = null;

// Handle student search via AJAX-like POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_id'])) {
    $search_id = trim($_POST['search_id']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id_number = ?");
    mysqli_stmt_bind_param($stmt, "s", $search_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $found_student = mysqli_fetch_assoc($result);

    if (!$found_student) {
        $search_error = "No student found with that ID number.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS - Admin Dashboard</title>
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
            <a href="admindashboard.php" class="nav-link-uc active">Dashboard</a>
            <a href="#" class="nav-link-uc" onclick="openSearchModal(); return false;">Search</a>
            <a href="login.php" class="nav-link-uc nav-link-logout">Logout</a>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="container-fluid px-4">

        <?php if (isset($_GET['success']) && $_GET['success'] == 'sitin'): ?>
            <div class="alert alert-success small mb-4">Sit-in recorded successfully. Session deducted.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] == 'no_sessions'): ?>
            <div class="alert alert-danger small mb-4">Student has no remaining sessions.</div>
        <?php endif; ?>

        <div class="row g-4">

            <!-- Statistics Card -->
            <div class="col-md-6">
                <div class="admin-card">
                    <div class="admin-card-header">📊 Statistics</div>
                    <div class="admin-card-body">
                        <p class="text-muted text-center mt-4">No data yet.</p>
                    </div>
                </div>
            </div>

            <!-- Announcements Card -->
            <div class="col-md-6">
                <div class="admin-card">
                    <div class="admin-card-header">📢 Announcements</div>
                    <div class="admin-card-body">
                        <p class="text-muted text-center mt-4">No announcements yet.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ── Search Student Modal ── -->
<div class="modal-overlay d-none" id="search-overlay">
    <div class="modal-box">
        <div class="modal-box-header">
            <span>Search Student</span>
            <button class="modal-close" onclick="closeSearchModal()">&#x2715;</button>
        </div>
        <div class="modal-box-body">
            <?php if ($search_error): ?>
                <div class="alert alert-danger py-2 small"><?= $search_error ?></div>
            <?php endif; ?>
            <form method="POST" action="admindashboard.php" id="search-form">
                <input type="text" name="search_id" class="form-control mb-3" placeholder="Search ID number" value="<?= htmlspecialchars($_POST['search_id'] ?? '') ?>">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary-uc text-white px-4">Search</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Sit-in Form Modal ── -->
<?php if ($found_student): ?>
<div class="modal-overlay" id="sitin-overlay">
    <div class="modal-box">
        <div class="modal-box-header">
            <span>Sit In Form</span>
            <button class="modal-close" onclick="closeSitinModal()">&#x2715;</button>
        </div>
        <div class="modal-box-body">
            <form method="POST" action="process_sitin.php">
                <input type="hidden" name="student_id" value="<?= $found_student['id'] ?>">

                <div class="modal-field">
                    <label>ID Number:</label>
                    <input type="text" class="form-control readonly-input" value="<?= htmlspecialchars($found_student['id_number']) ?>" readonly>
                </div>
                <div class="modal-field">
                    <label>Student Name:</label>
                    <input type="text" class="form-control readonly-input" value="<?= htmlspecialchars($found_student['first_name'] . ' ' . $found_student['last_name']) ?>" readonly>
                </div>
                <div class="modal-field">
                    <label>Purpose:</label>
                    <select name="purpose" class="form-control">
                        <option value="" disabled selected>Select purpose</option>
                        <option value="C Programming">C Programming</option>
                        <option value="Java">Java</option>
                        <option value="Systems Analysis">Systems Analysis</option>
                        <option value="Database">Database</option>
                        <option value="Web Development">Web Development</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="modal-field">
                    <label>Lab:</label>
                    <select name="lab" class="form-control">
                        <option value="" disabled selected>Select lab</option>
                        <option value="524">524</option>
                        <option value="526">526</option>
                        <option value="528">528</option>
                        <option value="530">530</option>
                        <option value="542">542</option>
                        <option value="544">544</option>
                    </select>
                </div>
                <div class="modal-field">
                    <label>Remaining Session:</label>
                    <input type="text" class="form-control readonly-input <?= ($found_student['session'] ?? 30) <= 0 ? 'text-danger fw-bold' : '' ?>" value="<?= htmlspecialchars($found_student['session'] ?? 30) ?>" readonly>
                </div>

                <?php if (($found_student['session'] ?? 30) <= 0): ?>
                    <div class="alert alert-danger py-2 small">This student has no remaining sessions.</div>
                <?php endif; ?>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-secondary px-4" onclick="closeSitinModal()">Close</button>
                    <button type="submit" class="btn btn-primary-uc text-white px-4" <?= ($found_student['session'] ?? 30) <= 0 ? 'disabled' : '' ?>>Sit In</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    // Auto-open modals based on PHP state
    window.onload = function() {
        <?php if ($found_student): ?>
            document.getElementById('sitin-overlay').classList.remove('d-none');
        <?php elseif (isset($_POST['search_id'])): ?>
            document.getElementById('search-overlay').classList.remove('d-none');
        <?php endif; ?>
    };

    function openSearchModal() {
        document.getElementById('search-overlay').classList.remove('d-none');
    }

    function closeSearchModal() {
        document.getElementById('search-overlay').classList.add('d-none');
    }

    function closeSitinModal() {
        document.getElementById('sitin-overlay')?.classList.add('d-none');
    }
</script>

</body>
</html>