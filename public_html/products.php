<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producten</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../src/templates/header.php'; ?>
    <div class="row">
        <?php include_once __DIR__ . '/../src/templates/sidebar.html'; ?>
        <main>
            <div class="container-fluid products col">

            </div>
        </main>
    </div>
    <?php include_once __DIR__ . '/../src/templates/footer.html'; ?>

    <script type="module" src="javascript/products.js"></script>
</body>

</html>