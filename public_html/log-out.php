<?php

include __DIR__ . '/../src/start_session.php';

$_SESSION['logged_in'] = false;
$_SESSION['is_admin'] = false;
$_SESSION['user_id'] = false;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>uitgelogd!</title>
    <?php include(__DIR__ . '/../src/templates/bootstrap.html'); ?>
</head>

<body data-bs-theme="dark">
    <?php include(__DIR__ . '/../src/templates/header.php'); ?>
    <div class="container">
        <h1>Succesvol uitgelogd</h1>
        <p>Je wordt zo teruggestuurd...</p>
        <?php header('Location: /')  ?>
    </div>
    <?php include(__DIR__ . '/../src/templates/footer.html') ?>
</body>

</html>