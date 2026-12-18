<?php

require_once __DIR__ . '/../../src/start_session.php';
$connection = require(__DIR__ . '/../../src/database.php');
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);


if ($method == 'POST') {
    if ($input['csrf'] != $_SESSION['token']) {
        http_response_code(403);
        exit('403 Forbidden. CSRF token does not match');
    }
    $email = $input['email'];
    if (!validatePassword($input['password'], 8, 30)) {
        http_response_code(400);
        echo json_encode(['succes' => false]);
        exit(400);
    }
    $password = password_hash($input['password'], PASSWORD_DEFAULT);
    $postalCode = $input['postalCode'];
    $houseNumber = $input['house_number'];
    $streetName = $input['street_name'];
    $city = $input['city'];

    $sql = "INSERT INTO users(email_address, password_hash, postal_code, house_number, street_name, city, is_admin) 
    VALUES (?, ? , ? , ? , ? , ? , 0 )";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssss', $email, $password, $postalCode, $houseNumber, $streetName, $city);
    $query = mysqli_stmt_execute($stmt);

    if ($query) {
        echo json_encode(['succes' => true]);
    } else {
        echo json_encode(['succes' => false]);
        // response status 500?
    }
}

function validatePassword(string $password, int $min_password_length, int $max_password_length)
{
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);
    $specialChars = preg_match('@[^\w]@', $password);
    if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < $min_password_length || strlen($password) > $max_password_length) {
        return false;
    } else {
        return true;
    }
}

mysqli_close($connection);
