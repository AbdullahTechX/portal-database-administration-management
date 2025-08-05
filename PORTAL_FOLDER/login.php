<?php
session_start();
include 'db.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$role     = trim($_POST['role']);

// 1. Attempt real Oracle login to trigger profile-based security
$conn_test = @oci_connect($username, $password, 'localhost/orcl');

if (!$conn_test) {
    // Check if account is locked
    $status_sql = "SELECT account_status FROM dba_users WHERE username = UPPER(:username)";
    $status_stmt = oci_parse($conn, $status_sql);
    oci_bind_by_name($status_stmt, ':username', $username);
    oci_execute($status_stmt);
    $status_row = oci_fetch_assoc($status_stmt);

    if ($status_row && strpos($status_row['ACCOUNT_STATUS'], 'LOCKED') !== false) {
        $_SESSION['error'] = "Account is locked due to 3 failed login attempts.";
    } else {
        $_SESSION['error'] = "Invalid login credentials.";
    }

    header("Location: index.php");
    exit();
}

// 2. Real Oracle login succeeded — now check role from users table
$sql = "SELECT role FROM users WHERE LOWER(username) = LOWER(:username) AND UPPER(role) = UPPER(:role)";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ':username', $username);
oci_bind_by_name($stmt, ':role', $role);
oci_execute($stmt);

if ($row = oci_fetch_assoc($stmt)) {
    // Role matches
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $row['ROLE'];
    header("Location: dashboard.php");
    exit();
} else {
    // Valid Oracle login, but role mismatch
    $_SESSION['error'] = "Role mismatch or unauthorized role access.";
    header("Location: index.php");
    exit();
}
?>
