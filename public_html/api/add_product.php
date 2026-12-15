<?php

use function PHPSTORM_META\type;
// TODO ADD CHECK IF USER IS ADMIN

if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    $connection = include('../../src/database.php');
} else {
    $connection = include('../src/database.php');
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['productName'];
    $description = $_POST['description'];
    $imgUrl = $_POST['imgUrl'];
    $sizeAmount = $_POST['sizeAmount'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products(product_name, product_description, img_url, size_amount, product_price) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssd', $$name, $description, $imgUrl, $sizeAmount, $price);
    $query = mysqli_stmt_execute($stmt);

    $query = mysqli_query($connection, $sql);
    if ($query) {
        echo json_encode(['succes' => true]);
    } else {
        echo json_encode(['succes' => false]);
        // response status 500?
    }

    mysqli_close($connection);
}
