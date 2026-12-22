<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html'; ?>
    <link rel="stylesheet" href="./css/styles.css">
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../src/templates/header.php'; ?>
    <main>

        <div class="container" style="width: 95%;">
            <?php include_once __DIR__ . '/../src/templates/index_main_carousel.html'; ?>
            <?php include_once __DIR__ . '/../src/templates/item_carousel.html'; ?>
        </div>
    </main>

    <?php include_once __DIR__ . '/../src/templates/footer.html'; ?>
</body>

</html>
<?php
