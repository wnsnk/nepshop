<?php

require_once __DIR__ . '/../src/start_session.php';

$_SESSION = [];
session_destroy();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>uitgelogd!</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../src/templates/header.php'; ?>
    <div class="container">
        <h1>Succesvol uitgelogd</h1>
        <p>Je wordt zo teruggestuurd...</p>
        <?php header('Location: /')  ?>
    </div>
    <?php include_once __DIR__ . '/../src/templates/footer.html'; ?>
</body>

</html>