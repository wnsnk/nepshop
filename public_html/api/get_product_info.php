<?php


require_once __DIR__ . '/../../src/start_session.php';
$connection = require(__DIR__ . '/../../src/database.php');
header('Content-Type: application/json');

$productId = $_GET['product'];

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($stmt, 'i', $productId);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($query) > 0) {
    $products = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $products[] = $row;
    }
    $product = $products[0];
    $name = $product['product_name'];
    $description = $product['product_description'];
    $imgUrl = $product['img_url'];
    $sizes = $product['size_amount'];
    // $sizes = json_decode($sizes, true);
    $price = $product['product_price'];
    echo json_encode([
        'productId' => $productId,
        'productName' => $name,
        'description' => $description,
        'imgUrl' => $imgUrl,
        'sizeAmount' => $sizes,
        'price' => $price
    ]);
} else {
    echo json_encode(['succes' => false]);
}
