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
    $password = password_hash($input['password'], PASSWORD_DEFAULT);

    $sql = "SELECT * FROM users WHERE email_address= ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        if (password_verify($input['password'], $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            if ($row['is_admin']) {
                $_SESSION['is_admin'] = true;
            }
            echo json_encode(['succes' => true]);
        } else {
            echo json_encode(['succes' => false, 'error' => 'Password does not match.']);
        }
    } else {
        echo json_encode(['succes' => false, 'error' => 'E-mail does not exist in database.']);
    }

    mysqli_close($connection);
}
