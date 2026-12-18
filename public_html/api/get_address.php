<?php


require_once __DIR__ . '/../../src/start_session.php';

header('Content-Type: application/json');

$env = parse_ini_file(__DIR__ . '/../../.env');
$api_key = $env['POSTCODE_APIKEY'];


$headers = getallheaders();

$postalCode = $headers['postalCode'];
$houseNumber = $headers['houseNumber'];

$options = ['http' => ['header' => "Authorization: Bearer $api_key"]];
$context = stream_context_create($options);

$streetName = file_get_contents("https://postcode.tech/api/v1/postcode?postcode=$postalCode&number=$houseNumber", false, $context);
$streetName = json_decode($streetName);

if ($streetName) {
    echo json_encode($streetName);
} else {
    echo json_encode(['street' => false, 'city' => false]);
}
