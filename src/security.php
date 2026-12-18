<?php
$connection = include(__DIR__ . '/database.php');

function getRandomString(int $length)
{
    return bin2hex(random_bytes($length / 2));
}

function createCSRFToken()
{
    if (empty($_SESSION['token'])) {
        $token = getRandomString(64);
        $_SESSION['token'] = $token;
        return $token;
    }
}
error_log(createCSRFToken());

function permissionsToJSON(
    bool $ordersREAD,
    bool $ordersWRITE,
    bool $usersREAD,
    bool $usersWRITE,
    bool $productsREAD,
    bool $productsWRITE,
    bool $APIKeysREAD,
    bool $APIKeysWRITE
) {
    $permissionsArray = [
        'orders_read' => $ordersREAD,
        'orders_write' => $ordersWRITE,
        'users_read' => $usersREAD,
        'users_write' => $usersWRITE,
        'products_read' => $productsREAD,
        'products_write' => $productsWRITE,
        'api_keys_read' => $APIKeysREAD,
        'api_keys_write' => $APIKeysWRITE,
    ];
    return json_encode($permissionsArray);
}

function createApiKey(mixed $connection, string $permissions, string $userID)
{
    // CHECK IF USER ID EXISTS
    $sql = "SELECT * FROM users where id = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $userID);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($query) < 1) {
        return ['succes' => false, 'reason' => 'user_id does not exist.'];
    }
    // TODO HASH API KEY
    $generatedKey = getRandomString(20);
    // check if key does not already exist in db
    $keyOk = false;
    while (!$keyOk) {
        $sql = "SELECT * FROM api_keys WHERE api_key = '$generatedKey'";
        $query = mysqli_query($connection, $sql);
        if (mysqli_num_rows($query) > 0) {
            $generatedKey = getRandomString(20);
        } else {
            $keyOk = true;
        }
    }
    $sql = "INSERT INTO api_keys(api_key, permissions, user_id) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'ssi', $generatedKey, $permissions, $userID);
    $query = mysqli_stmt_execute($stmt);
    if ($query) {
        return ['succes' => true];
    } else {
        return ['succes' => false];
    }
}

function validateApiKey(mixed $connection, string $apiKey)
{
    $sql = "SELECT * FROM api_keys where api_key = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 's', $apiKey);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($query) > 0) {
        return true;
    } else {
        return false;
    }
}

function getPermissionsForApiKey(mixed $connection, string $apiKey)
{
    $sql = "SELECT * FROM api_keys where api_key = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 's', $apiKey);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        return ['succes' => true, 'permissions' => json_decode($row['permissions'])];
    } else {
        return ['succes' => false, 'reason' => 'APIKEY NOT VALID'];
    }
}


mysqli_close($connection);
