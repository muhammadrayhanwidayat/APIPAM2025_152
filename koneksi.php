<?php

$koneksi = mysqli_connect("localhost", "root", "redacted", "siloli");

if (!$koneksi) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}


mysqli_set_charset($koneksi, "utf8mb4");
?>