<?php


require_once __DIR__ . '/../../src/start_session.php';
$connection = require(__DIR__ . '/../../src/database.php');
require_once __DIR__ . "/../../src/is_logged_in.php";
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
$product_id = $input['id'];

if ($method == 'DELETE' && isAdmin($connection, $_SESSION['user_id'])) {
    $sql = "DELETE FROM products WHERE `products`.`id` = $product_id";
    $query = mysqli_query($connection, $sql);
} else {
    http_response_code(403);
    exit('403 Forbidden');
}

echo json_encode(['succes' => true]);
