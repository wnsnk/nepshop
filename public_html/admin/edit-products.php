<!-- TODO FIX SIZES AND AMOUNTS -->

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
    <title>Productbeheer</title>
    <?php include_once __DIR__ . '/../../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../../src/templates/header.php'; ?>
    <main>
        <div class="container">
            <h2>Productbeheer</h2>
            <br>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Naam</th>
                        <th scope="col">Maten en voorraad</th>
                        <th scope="col">Prijs</th>
                        <th scope="col">Bewerken/Verwijderen</th>
                    </tr>
                </thead>
                <tbody id="products"></tbody>

            </table>
        </div>
    </main>
    <?php include_once __DIR__ . '/../../src/templates/footer.html'; ?>
</body>
<script type="module" src="javascript/edit-products.js"></script>

</html>


<?php
