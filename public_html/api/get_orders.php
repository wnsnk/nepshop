<?php


require_once __DIR__ . '/../../src/start_session.php';
$connection = require(__DIR__ . '/../../src/database.php');
require_once __DIR__ . "/../../src/is_logged_in.php";
header('Content-Type: application/json');

if (!isAdmin($connection, $_SESSION['user_id'])) {
    http_response_code(403);
    exit('403 Forbidden');
}

$sql = "SELECT * FROM orders";
$result = mysqli_query($connection, $sql);
if (mysqli_num_rows($result) > 0) {
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    echo json_encode($products);
} else {
    echo json_encode(['succes' => false]);
}

mysqli_close($connection);
