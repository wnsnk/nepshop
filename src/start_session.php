<?php
include __DIR__ . '/security.php';

function startSessionIfNotExists()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
startSessionIfNotExists();
$CSRFToken = createCSRFToken();
