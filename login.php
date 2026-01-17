<?php
include "koneksi.php";
include "jwt.php";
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

//prepared statement
$stmt = mysqli_prepare($koneksi, "SELECT id, username, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user["password"])) {
    http_response_code(401);
    echo json_encode(["error" => "login gagal"]);
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    exit;
}

// Generate JWT token
$token = jwt_encode([
    "uid" => $user["id"],
    "username" => $user["username"],
    "time" => time()
], JWT_SECRET);

http_response_code(200);
echo json_encode([
    "token" => $token,
    "user" => [
        "id" => $user["id"],
        "username" => $user["username"]
    ]
]);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
