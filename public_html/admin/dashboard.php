<?php

require_once __DIR__ . '/../../src/start_session.php';
$connection = require __DIR__ . '/../../src/database.php';
require_once __DIR__ . '/../../src/is_logged_in.php';

if (!isAdmin($connection, $_SESSION['user_id'])) {
    http_response_code(403);
    exit('403 Forbidden');
} ?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?php include_once __DIR__ . '/../../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../../src/templates/header.php'; ?>
    <main>
        <div class="container">
            <h2>Admin Dashboard</h2>
            <div class="row">
                <div class="col">
                    <a href="/admin/add-product.php" class="btn btn-primary btn-lg">Producten Toevoegen</a>
                </div>
                <div class="col">
                    <a href="/admin/edit-products.php" class="btn btn-primary btn-lg">Productbeheer</a>
                </div>
                <div class="col">
                    <a href="/admin/orders.php" class="btn btn-primary btn-lg">Orderbeheer</a>
                </div>

            </div>
        </div>
    </main>



    <?php include_once __DIR__ . '/../../src/templates/footer.html'; ?>

</body>

</html>