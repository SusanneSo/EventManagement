
<?php
require_once __DIR__ . '/config/database.local.php';

$id = (int)($_GET["id"] ?? 0);

$sql = "SELECT id, title, description, event_date, location
        FROM events
        WHERE id = ?";

$stmt = $db_obj->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$event = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veranstaltungsdetails</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">EventManagement</a>
    </div>
</nav>

<main class="container py-5">

    <?php if ($event): ?>

        <h1><?= htmlspecialchars($event["title"]) ?></h1>

        <div class="card mt-4">
            <div class="card-body">

                <p>
                    <strong>Datum:</strong>
                    <?= date("d.m.Y H:i", strtotime($event["event_date"])) ?>
                </p>

                <p>
                    <strong>Ort:</strong>
                    <?= htmlspecialchars($event["location"]) ?>
                </p>

                <p>
                    <strong>Beschreibung:</strong>
                    <?= htmlspecialchars($event["description"]) ?>
                </p>

            </div>
        </div>

    <?php else: ?>

        <p>Veranstaltung nicht gefunden.</p>

    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-4">
        Zurück zu den Veranstaltungen
    </a>

</main>

</body>
</html>
