<?php
include "koneksi.php";
include "auth.php";

$user = auth();
$data = json_decode(file_get_contents("php://input"), true);

// Validasi input
if (!isset($data["id"]) || !isset($data["wilayah"]) || !isset($data["aduan"])) {
    http_response_code(400);
    echo json_encode(["error" => "id, wilayah, dan aduan wajib diisi"]);
    exit;
}

$id = intval($data["id"]);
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
$stmt = mysqli_prepare($koneksi, "UPDATE reports SET wilayah = ?, aduan = ? WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ssii", $wilayah, $aduan, $id, $uid);

if (mysqli_stmt_execute($stmt)) {
    $affectedRows = mysqli_stmt_affected_rows($stmt);
    
    if ($affectedRows > 0) {
        http_response_code(200);
        echo json_encode(["status" => "laporan diupdate"]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "laporan tidak ditemukan atau bukan milik Anda"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["error" => "gagal mengupdate laporan"]);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>