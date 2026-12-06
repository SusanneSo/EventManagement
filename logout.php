<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_SESSION["logout_token"], $_POST["token"]) ||
    !hash_equals($_SESSION["logout_token"], $_POST["token"])) {
    header("Location: index.php");
    exit;
}

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(session_name(), "", time() - 3600,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

header("Location: login.php");
exit;