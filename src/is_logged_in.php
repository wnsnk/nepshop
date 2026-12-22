<?php
require_once __DIR__ . '/start_session.php';

function isLoggedIn(mixed $connection, mixed $userID)
{
    if (!$userID || gettype($userID) != "integer") {
        return false;
    } else if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $userID);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($query) > 0) {
            return true;
        } else {
            return false;
        }
    }
    return false;
}
function isAdmin(mixed $connection, mixed $userID)
{
    if (!$userID || gettype($userID) != "integer") {
        return false;
    } else if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] && isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $userID);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($query) > 0) {
            $row = mysqli_fetch_assoc($query);
            if ($row['is_admin'] === 1) {
                return true;
            }
        } else {
            return false;
        }
    }
    return false;
}
