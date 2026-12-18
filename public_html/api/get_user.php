<?php


require_once __DIR__ . '/../../src/start_session.php';
$connection = require(__DIR__ . '/../../src/database.php');
require_once __DIR__ . "/../../src/is_logged_in.php";
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if (!isLoggedIn($connection, $_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['succes' => false, 'reason' => 'Not logged in']);

    exit('403 Forbidden');
}
$id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($query) > 0) {
    $row = mysqli_fetch_assoc($query);
    echo json_encode([
        'user_id' => $row['id'],
        'email_address' => $row['email_address'],
        'postalCode' => $row['postal_code'],
        'house_number' => $row['house_number'],
        'street_name' => $row['street_name'],
        'city' => $row['city'],
    ]);
}


mysqli_close($connection);
