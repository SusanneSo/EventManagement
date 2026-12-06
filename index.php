<?php
session_start();

if (isset($_SESSION["user_id"]) && empty($_SESSION["logout_token"])) {
    $_SESSION["logout_token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/database.local.php';

$sql = "SELECT id, title, description, event_date, location
        FROM events
        WHERE event_date >= NOW()
        ORDER BY event_date ASC";

$result = $db_obj->query($sql);

$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kostenlose Veranstaltungen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">EventManagement</a>

        <div class="d-flex gap-2">

            <?php if (isset($_SESSION["user_id"])): ?>

                <a href="dashboard.php" class="btn btn-outline-light">
                    Mein Bereich
                </a>

                <form method="POST" action="logout.php">
                    <input type="hidden" name="token"
                           value="<?= htmlspecialchars($_SESSION["logout_token"]) ?>">

                    <button type="submit" class="btn btn-outline-light">
                        Ausloggen
                    </button>
                </form>

            <?php else: ?>

                <a href="login.php" class="btn btn-outline-light">
                    Login
                </a>

                <a href="register.php" class="btn btn-light">
                    Registrieren
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<main class="container py-5">

    <h1>Kostenlose Veranstaltungen</h1>
    <p class="lead">Entdecke kommende kostenlose Veranstaltungen.</p>

    <div class="row g-4">

        <?php foreach ($events as $event): ?>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">

                        <h2 class="h5 card-title">
                            <?= htmlspecialchars($event['title']) ?>
                        </h2>

                        <p class="text-muted">
                            <?= date('d.m.Y H:i', strtotime($event['event_date'])) ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($event['location']) ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($event['description']) ?>
                        </p>

                        <a href="event.php?id=<?= (int)$event['id'] ?>"
                           class="btn btn-primary">
                            Details ansehen
                        </a>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>

    <?php if (empty($events)): ?>
        <p>Derzeit sind keine kommenden Veranstaltungen vorhanden.</p>
    <?php endif; ?>

</main>

</body>
</html>

