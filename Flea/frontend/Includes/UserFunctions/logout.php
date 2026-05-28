<?php
session_start();            // Start the session
session_unset();            // Unset all session variables
session_destroy();          // Destroy the session

// Optional: delete session cookie (for extra security)
if (ini_get("session.use_cookies")) {
    echo"<script>alert('You have been logged out successfully.')</script>";
    setcookie(session_name(), '', time() - 42000, '/');
}

// Redirect to login or homepage
header("Location: ../../index.php");
exit();
?>
