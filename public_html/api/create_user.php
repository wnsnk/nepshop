<?php

$connection = include(__DIR__ . '/../../src/database.php');
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);


if ($method == 'POST') {
    $email = $input['email'];
    $password = password_hash($input['password'], PASSWORD_DEFAULT);
    $postcode = $input['postcode'];
    $houseNumber = $input['house_number'];
    $streetName = $input['street_name'];
    $city = $input['city'];

    $sql = "INSERT INTO users(email_address, password_, postcode, house_number, street_name, city, is_admin) 
    VALUES (?, ? , ? , ? , ? , ? , 0 )";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssss', $email, $password, $postcode, $houseNumber, $streetName, $city);
    $query = mysqli_stmt_execute($stmt);

    if ($query) {
        echo json_encode(['succes' => true]);
    } else {
        echo json_encode(['succes' => false]);
        // response status 500?
    }

    mysqli_close($connection);
}
