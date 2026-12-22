<?php
require_once __DIR__ . '/../src/start_session.php';
if (!$_SESSION['logged_in']) {
    header('Location: /log-in.php');
}
?>


<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afrekenen</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html' ?>
</head>

<body data-bs-theme="dark">
    <?php include_once __DIR__ . '/../src/templates/header.php' ?>
    <main>
        <div class="container">
            <div class="warnings"></div>
            <h2>Controleer gegevens</h2>
            <div class="row">
                <div id="shippingInfo" class="checkout-div col border rounded">
                    <h3>Adresgegevens</h3>
                    <h4>Emailadres:</h4>
                    <p id="email">EMAIL</p>
                    <h4>Klantnummer:</h4>
                    <?php
                    $user_id = $_SESSION['user_id'];
                    echo "<p id='userId'>$user_id</p>";
                    ?>
                    <h4>Adres</h4>
                    <p id="streetNameWithNum">straat 1</p>
                    <p id="postalCodeAndCity">1234AB AMSTERDAM</p>
                </div>
                <div id="cart" class="checkout-div col border rounded">
                    <h3>Winkelwagen</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Artikel</th>
                                    <th>Maat</th>
                                    <th>Hoeveelheid</th>
                                    <th>Prijs</th>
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
                                </tr>
                                <tr>
                                    <th>Verzendkosten:</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th id="shippingCost"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="checkout-div col border rounded">
                    <h3>Selecteer betaalmethode</h3>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="paymentMethod" id="paymentMethod1" value="Mydeal" checked>
                        <label class="form-check-label" for="paymentMethod1">
                            Mydeal
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="paymentMethod" id="paymentMethod2" value="PalPay">
                        <label class="form-check-label" for="paymentMethod2">
                            PalPay
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="paymentMethod" id="paymentMethod3" value="Klorno">
                        <label class="form-check-label" for="paymentMethod3">
                            Klorno
                        </label>
                    </div>

                </div>


            </div>
            <br>
            <div class="row">
                <div class=" checkout-div col">
                    <h2>Totaal te betalen: €<span id="totalWithShipping"></span></h2>
                </div>
                <div class="col d-flex justify-content-end">
                    <button id="checkoutBtn" class="btn btn-danger btn-lg">Afrekenen</button>
                </div>
            </div>
        </div>
    </main>
    <?php include_once __DIR__ . '/../src/templates/footer.html' ?>

    <script type="module" src="javascript/checkout.js"></script>
</body>

</html>