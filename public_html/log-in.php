<?php require_once __DIR__ . '/../src/start_session.php' ?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <?php include_once __DIR__ . '/../src/templates/bootstrap.html'; ?>
</head>

<body data-bs-theme="dark">

    <?php include_once __DIR__ . '/../src/templates/header.php'; ?>

    <div id="warnings"></div>
    <main>
        <form class="d-flex align-items-center py-4">
            <div class="form-sign-in w-25 m-auto">
                <div data-np-autofill-form-type="login" data-np-watching="1">
                    <input type="hidden" name="csrf" value="<?php echo $_SESSION['token']; ?>">
                    <h2>Inloggen!</h2>
                    <div class="form-floating">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com" data-np-checked="1" data-np-autofill-field-type="username">
                        <label for="floatingInput">Email adres</label>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control" id="floatingPassword" placeholder="Wachtwoord" data-np-checked="1" data-np-autofill-field-type="password">
                        <label for="floatingPassword0">Wachtwoord</label>
                    </div>

                    <br>
                    <button id="logInBtn" class="btn btn-primary w-100 py-2">Inloggen</button>
                </div>
            </div>
        </form>
    </main>
    <?php include_once __DIR__ . '/../src/templates/footer.html'; ?>
    <script type="module" src="javascript/log_in.js"></script>
</body>

</html>