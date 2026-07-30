<?php
// Check whether the user is logged in or not
if (!isset($_SESSION['user'])) {
    // User is not logged in
    $_SESSION['no-login-msg'] = "<div class='error text-center'>Please Login to Access Admin Panel.</div>";

    // Redirect to login page
    header('location:' . SITEURL . 'admin/login.php');
    exit();
}
?>