<?php require_once __DIR__ . '/../src/start_session.php' ?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winkelwagen</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html'; ?>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../src/templates/header.php'; ?>
    <main>
        <div class="container">
            <?php if (!$_SESSION['logged_in']) {
                echo '<div class="alert alert-warning" role="alert">Log in om af te rekenen!</div>';
            }
            ?>
            <div class="warnings">
            </div>
            <h2>Winkelwagen</h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Artikel</th>
                            <th>Maat</th>
                            <th>Hoeveelheid</th>
                            <th>Prijs</th>
                            <th>Verwijderen</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Totaal:</th>
                            <th id="totalDiffId"></th>
                            <th></th>
                            <th id="totalAmount"></th>
                            <th id="totalPrice"></th>
                            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
                                echo '<th ><a id="checkout" class="btn btn-danger" href="/checkout.php">Afrekenen</a></th>';
                            } else {
                                echo '<th ><button id="checkout" class="btn btn-danger" disabled>Afrekenen</button></th>';
                            }
                            ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </main>

    <?php include_once __DIR__ . '/../src/templates/footer.html'; ?>
    <script type="module" src="javascript/cart.js"></script>
</body>

</html>