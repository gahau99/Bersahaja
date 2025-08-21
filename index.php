<?php
// Redirect ke login atau dashboard tergantung session
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
