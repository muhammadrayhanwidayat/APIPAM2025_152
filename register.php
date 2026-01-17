<?php
include "koneksi.php";
include "config.php";

$data = json_decode(file_get_contents("php://input"), true);

// Validasi input
if (!isset($data["username"]) || !isset($data["password"])) {
    http_response_code(400);
    echo json_encode(["error" => "username dan password wajib diisi"]);
    exit;
}

$username = trim($data["username"]);
$password = $data["password"];

// Validasi panjang
if (strlen($username) < 3 || strlen($username) > 100) {
    http_response_code(400);
    echo json_encode(["error" => "username harus 3-100 karakter"]);
    exit;
}

if (strlen($password) < 8) {
    http_response_code(400);
    echo json_encode(["error" => "password minimal 8 karakter"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

//prepared statement
$stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);

if (mysqli_stmt_execute($stmt)) {
    http_response_code(201);
    echo json_encode(["status" => "ok", "message" => "registrasi berhasil"]);
} else {
    // Check jika username sudah ada (duplicate key error)
    if (mysqli_errno($koneksi) == 1062) {
        http_response_code(409);
        echo json_encode(["error" => "username sudah terdaftar"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "gagal mendaftar"]);
    }
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
