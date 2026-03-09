<?php
define('DB_HOST', '10.192.0.70');
define('DB_USER', 'Qlik');
define('DB_PASS', 'bi2023');
define('DB_NAME', 'cadastro');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode(['error' => 'Conexão falhou: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
