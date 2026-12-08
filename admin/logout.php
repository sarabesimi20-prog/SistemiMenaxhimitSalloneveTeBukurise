<?php
session_start();

// Zbraz te dhenat e sesionit
$_SESSION = [];

// Fshi cookie-n e sesionit
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Shkatërro sesionin
session_destroy();

// Kthehu te login
header('Location: login.php');
exit;