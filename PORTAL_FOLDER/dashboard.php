<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header('Location: index.php');
    exit();
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];

// Greeting
$sql = "SELECT 'Welcome! ' || INITCAP(role) || ' ' || username AS greeting FROM users WHERE username = :username";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':username', $username);
oci_execute($stmt);
$row = oci_fetch_assoc($stmt);
$greeting = $row ? $row['GREETING'] : 'Welcome';

// Password Expiry Check
$days_left = 999;
$expiry_sql = "SELECT expiry_date FROM dba_users WHERE username = UPPER(:username)";
$expiry_stmt = oci_parse($conn, $expiry_sql);
oci_bind_by_name($expiry_stmt, ':username', $username);

if (oci_execute($expiry_stmt)) {
    $expiry_row = oci_fetch_assoc($expiry_stmt);
    if ($expiry_row && isset($expiry_row['EXPIRY_DATE'])) {
        $expiry_str = $expiry_row['EXPIRY_DATE'];

        // DEBUG: show expiry date for testing (remove in production)
      //  echo "<p style='color: red; font-weight: bold;'>DEBUG: Expiry Date = $expiry_str</p>";

        $expiry_date = strtotime($expiry_str);
        if ($expiry_date !== false) {
            $today = time();
            $days_left = ($expiry_date - $today) / (60 * 60 * 24);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2><?php echo htmlspecialchars($greeting); ?></h2>

        <?php if ($days_left <= 5): ?>
            <p class="warning-message">
                ⚠️ Your password will expire in <?php echo ceil($days_left); ?> day(s)!
            </p>
        <?php endif; ?>

        <ul class="menu role-menu">
            <?php if (strtoupper($role) === 'STUDENT'): ?>
                <li><a href="#">📚 My Courses</a></li>
                <li><a href="#">🎓 CGPA</a></li>
                <li><a href="#">💳 Fee Status</a></li>
            <?php elseif (strtoupper($role) === 'TEACHER'): ?>
                <li><a href="#">📚 My Courses</a></li>
                <li><a href="#">📝 Attendance Sheet</a></li>
                <li><a href="#">📊 Grade Submission</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>
