

<?php

$conn = oci_connect('PORTAL_ADMIN', 'admin123', 'localhost:1521/orcl');

if (!$conn) {
    $e = oci_error();
    die("Connection failed: " . $e['message']);
}
?>