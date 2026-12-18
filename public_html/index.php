<?php include __DIR__ . '/../src/start_session.php' ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <?php include(__DIR__ . '/../src/templates/bootstrap.html') ?>
    <link rel="stylesheet" href="/css/styles.css">
</head>

<body data-bs-theme="dark">
    <?php include(__DIR__ . '/../src/templates/header.php') ?>
    <div class="container" style="width: 70%;">
        <?php include(__DIR__ . '/../src/templates/index_main_carousel.html') ?>
        <?php include('../src/templates/item_carousel.html') ?>
    </div>

    <?php include(__DIR__ . '/../src/templates/footer.html') ?>
</body>

</html>
<?php
