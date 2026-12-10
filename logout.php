<?php
// logout.php — must be in the ROOT folder, next to index.php
// IMPORTANT: nothing (no space, no blank line, no BOM) before this <?php
//            and do NOT add a closing at the end.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Wipe the session variables
$_SESSION = [];

// 2. Delete the session cookie from the browser (session_destroy() does NOT do this)
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']
    );
}

// 3. Destroy the session on the server
session_destroy();

// 4. Redirect to login
header("Location: login.php");

// Safety net: if a "headers already sent" warning ever slips through,
// JS still redirects the user. Harmless if the header worked.
echo '<script>window.location.href="login.php";</script>';
exit;
?> 