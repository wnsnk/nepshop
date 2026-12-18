<?php

require_once __DIR__ . '/../../src/start_session.php';
require_once __DIR__ . '/../../src/is_logged_in.php';

if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    $connection = require(__DIR__ . '/../src/database.php');
} else {
    $connection = require(__DIR__ . '/../../src/database.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin($connection, $_SESSION['user_id'])) {
    if ($_POST['csrf'] !== $_SESSION['token']) {
        http_response_code(403);
        exit('403 Forbidden. CSRF token does not match');
    }
    $name = $_POST['productName'];
    $description = $_POST['description'];
    $imgUrl = $_POST['imgUrl'];
    $sizeAmount = $_POST['sizeAmount'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products(product_name, product_description, img_url, size_amount, product_price) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssd', $name, $description, $imgUrl, $sizeAmount, $price);
    $query = mysqli_stmt_execute($stmt);
    if ($query) {
        echo json_encode(['succes' => true]);
    } else {
        echo json_encode(['succes' => false]);
        // response status 500?
    }
}
mysqli_close($connection);
