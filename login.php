<?php
session_start();

require_once __DIR__ . "/config/database.local.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($login === "" || $password === "") {
        $error = "Bitte alle Felder ausfüllen.";
    } else {

        $stmt = $db_obj->prepare(
            "SELECT id, username, password_hash, role
             FROM users
             WHERE username = ? OR email = ?"
        );

        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($result->num_rows === 1 &&
            $user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Benutzername, E-Mail oder Passwort falsch.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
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

            <h2 class="mb-4">Login</h2>

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="mb-3">
                    <label for="login" class="form-label">
                        Benutzername oder E-Mail
                    </label>
                    <input type="text" name="login" id="login"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Passwort
                    </label>
                    <input type="password" name="password" id="password"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Einloggen
                </button>

            </form>

            <p class="mt-3">
                Noch kein Konto?
                <a href="register.php">Registrieren</a>
            </p>

            <a href="index.php">Zurück zur Startseite</a>

        </div>
    </div>
</div>

</body>
</html>