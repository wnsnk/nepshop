<?php

require_once __DIR__ . '/../src/start_session.php';

$_SESSION = [];
session_destroy();

?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>uitgelogd!</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../src/templates/header.php'; ?>
    <main>
        <div class="container">
            <h2>Succesvol uitgelogd</h2>
            <p>Je wordt zo teruggestuurd...</p>
            <?php header('Location: /')  ?>
        </div>
    </main>
    <?php include_once __DIR__ . '/../src/templates/footer.html'; ?>
</body>

</html>