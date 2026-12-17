<?php

session_start();
$connection = include(__DIR__ . '/../../src/database.php');
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method === 'POST') {
    if (!$_SESSION['logged_in'] === true) {
        echo json_encode(['succes' => false, 'reason' => 'Not logged in']);
        return;
    }

    $userId = $input['customerId'];

    $cart = $input['cart'];
    $cartEncoded = [];
    foreach ($cart as $item) {
        $item = json_decode($item, true);
        array_push($cartEncoded, $item);
    }
    $cartEncoded = json_encode($cartEncoded);
    $totalAmount = $input['totalAmount'];
    // TODO CHECK IF TOTAL AMOUNT IS CORRECT IN PHP?
    $calcTotal = 0;
    $shippingCosts = $input['shippingCosts'];
    $paymentMethod = $input['paymentMethod'];

    $sql = "INSERT INTO orders(customer_id, items, total_amount, shipping_costs, payment_method) 
    VALUES (?, ? , ? , ? , ? )";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'isdds', $userId, $cartEncoded, $totalAmount, $shippingCosts, $paymentMethod);
    $query = mysqli_stmt_execute($stmt);

    $orderId = mysqli_insert_id($connection);

    foreach ($cart as $item) {
        $item = json_decode($item, true);
        $productId = $item['id'];
        $size = $item['size'];
        $amount = $item['amount'];

        // UPDATE PRODUCTS TABLE
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $productId);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
        // CHECK IF ID EXISTS
        if (mysqli_num_rows($query) > 0) {
            $products = [];
            while ($row = mysqli_fetch_assoc($query)) {
                $products[] = $row;
            }
            $product = $products[0];
            // UPDATE CALCTOTAL
            $calcTotal += ($product['product_price'] * $amount);
            $sizeAmount = json_decode($product['size_amount'], true);

            // CHECK IF SIZE EXISTS FOR ITEM
            if (array_key_exists($size, $sizeAmount)) {
                // CHECK IF WANTED AMOUNT <= DB AMOUNT 
                if ($amount <= $sizeAmount[$size]) {
                    $sizeAmount[$size] -= $amount;
                    $newSizeAmountJSON = json_encode($sizeAmount);
                    $sql = "UPDATE `products` SET `size_amount` = ? WHERE `id` = ?";
                    $stmt = mysqli_prepare($connection, $sql);
                    mysqli_stmt_bind_param($stmt, "si", $newSizeAmountJSON, $productId);
                    mysqli_stmt_execute($stmt);
                } else {
                    $status = "ERROR $productId at size $size has not enough in stock";
                    updateOrders($connection, $status, $productId, false);
                    return;
                }
            } else {
                $status = "ERROR $productId size $size does not exist";
                updateOrders($connection, $status, $productId, false);
                return;
            }
        }
    }

    if ((float)$totalAmount === (float)$calcTotal) {
        $status = 'SUCCES';
        updateOrders($connection, $status, $productId, true);
    } else {
        $status = "ERROR TOTAL AMOUNT DOES NOT MATCH DB";
        updateOrders($connection, $status, $productId, false);
    }

    mysqli_close($connection);
}

function updateOrders(mixed $connection, string $status, int $productId, bool $succes)
{
    $sql = "UPDATE `orders` 
                    SET `status` = ? 
                    WHERE `orders`.`order_id` = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $productId);
    mysqli_stmt_execute($stmt);
    if (!$succes) {
        echo json_encode(['succes' => false, 'reason' => "$status"]);
    } else {
        echo json_encode(['succes' => true]);
    }
}
