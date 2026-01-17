<?php
include "koneksi.php";
include "auth.php";

$user = auth();
$data = json_decode(file_get_contents("php://input"), true);

// Validasi input
if (!isset($data["wilayah"]) || !isset($data["aduan"])) {
    http_response_code(400);
    echo json_encode(["error" => "wilayah dan aduan wajib diisi"]);
    exit;
}

$wilayah = trim($data["wilayah"]);
$aduan = trim($data["aduan"]);
$uid = $user["uid"];

// Validasi panjang
if (strlen($wilayah) < 3 || strlen($wilayah) > 100) {
    http_response_code(400);
    echo json_encode(["error" => "wilayah harus 3-100 karakter"]);
    exit;
}

if (strlen($aduan) < 10) {
    http_response_code(400);
    echo json_encode(["error" => "aduan minimal 10 karakter"]);
    exit;
}

//prepared statement
$stmt = mysqli_prepare($koneksi, "INSERT INTO reports (user_id, wilayah, aduan) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iss", $uid, $wilayah, $aduan);

if (mysqli_stmt_execute($stmt)) {
    $newId = mysqli_insert_id($koneksi);
    http_response_code(201);
    echo json_encode([
        "status" => "laporan dibuat",
        "id" => $newId
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "gagal membuat laporan"]);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>