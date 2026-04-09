<?php
/**
 * AFYASMART HMS - Standard Session Termination
 * Industrial Logout Protocol
 */
session_start();
session_unset();
session_destroy();

// Clear Ghost Access Cookies
if (isset($_COOKIE['tustar_ghost_access'])) {
    setcookie("tustar_ghost_access", "", time() - 3600, "/");
}

header("Location: login.php");
exit();
