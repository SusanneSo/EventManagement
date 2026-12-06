<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

header("Cache-Control: no-store");

if (empty($_SESSION["logout_token"])) {
    $_SESSION["logout_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mein Bereich</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            EventManagement
        </a>

        <form method="POST" action="logout.php">
            <input type="hidden" name="token"
                   value="<?= htmlspecialchars($_SESSION["logout_token"]) ?>">

            <button type="submit" class="btn btn-outline-light">
                Ausloggen
            </button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2>
                Willkommen, <?= htmlspecialchars($_SESSION["username"]) ?>!
            </h2>

            <p>Du bist erfolgreich eingeloggt.</p>

            <a href="index.php" class="btn btn-primary">
                Veranstaltungen ansehen
            </a>

        </div>
    </div>
</div>

</body>
</html>