<?php
require_once __DIR__ . "/config/database.local.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $email === "" || $password === "") {
        $error = "Bitte alle Felder ausfüllen.";
    } elseif (strlen($username) > 100 || strpos($username, "@") !== false) {
        $error = "Bitte einen gültigen Benutzernamen eingeben.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
        $error = "Bitte eine gültige E-Mail-Adresse eingeben.";
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = "Das Passwort muss zwischen 8 und 72 Bytes lang sein.";
    } else {

        $stmt = $db_obj->prepare(
            "SELECT id FROM users WHERE email = ? OR username = ?"
        );
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if ($exists) {
            $error = "Benutzername oder E-Mail existiert bereits.";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $stmt = $db_obj->prepare(
                "INSERT INTO users (username, email, password_hash, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss", $username, $email, $password_hash, $role
            );

            try {
                if ($stmt->execute()) {
                    $success = "Registrierung erfolgreich!";
                } else {
                    $error = "Registrierung fehlgeschlagen.";
                }
            } catch (mysqli_sql_exception $e) {
                $error = "Registrierung fehlgeschlagen.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrierung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">EventManagement</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body p-4">

            <h2 class="mb-4">Registrierung</h2>

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">

                <div class="mb-3">
                    <label for="username" class="form-label">Benutzername</label>
                    <input type="text" name="username" id="username"
                           class="form-control" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">E-Mail</label>
                    <input type="email" name="email" id="email"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Passwort</label>
                    <input type="password" name="password" id="password"
                           class="form-control" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Registrieren
                </button>

            </form>

            <p class="mt-3">
                Bereits registriert?
                <a href="login.php">Zum Login</a>
            </p>

            <a href="index.php">Zurück zur Startseite</a>

        </div>
    </div>
</div>

</body>
</html>