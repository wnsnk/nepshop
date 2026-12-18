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
    <title>Add products</title>
    <?php include_once __DIR__ . '/../../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../../src/templates/header.php'; ?>
    <main>
        <div class="container">
            <h2>Nieuw product toevoegen</h2>
            <br>

            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <input type="hidden" name="csrf" value="<?php echo $_SESSION['token']; ?>">
                <div class="mb-3">
                    <label for="productName" class="form-label">Naam product</label>
                    <input type="text" class="form-control" name="productName" id="productName" maxlength="50">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Product Beschrijving</label>
                    <textarea class="form-control" name="description" id="description" maxlength="500"></textarea>
                </div>
                <div class="mb-3">
                    <label for="imgUrl" class="form-label">Foto URL</label>
                    <input type="url" name="imgUrl" class="form-control" id="imgUrl" maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Prijs</label>
                    <input type="number" step="0.01" name="price" class="form-control" id="price">
                </div>
                <div class="mb-3 col">
                    <label for="sizeAmount" class="form-label">Maten en voorraad (IN JSON)</label>
                    <input type="text" name="sizeAmount" class="form-control" id="sizeAmount" value='{"xxs":0,"xs":0,"s":0,"m":0,"l":0,"xl":0,"xxl":0}'>
                </div>
                <button type="submit" id="submit" class="btn btn-primary">Toevoegen</button>
            </form>
        </div>
    </main>

    <?php include_once __DIR__ . '/../../src/templates/footer.html'; ?>
</body>

</html>


<?php

include_once __DIR__ . '/../api/add_product.php';
