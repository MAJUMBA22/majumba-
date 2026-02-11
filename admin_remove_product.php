<?php
include 'db.php';
session_start();

// Ulinzi: Lazima Admin awe amelogin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $p_id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "DELETE FROM products WHERE id = '$p_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php?msg=deleted");
        exit();
    }
}
header("Location: admin_dashboard.php");
?>