<?php
include "koneksi.php";
include "auth.php";

$user = auth();
$uid = $user["uid"];

// Validasi input
if (!isset($_GET["id"])) {
    http_response_code(400);
    echo json_encode(["error" => "id laporan wajib diisi"]);
    exit;
}

$id = intval($_GET["id"]);

//prepared statement
$stmt = mysqli_prepare($koneksi, "DELETE FROM reports WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $uid);

if (mysqli_stmt_execute($stmt)) {
    $affectedRows = mysqli_stmt_affected_rows($stmt);
    
    if ($affectedRows > 0) {
        http_response_code(200);
        echo json_encode(["status" => "laporan dihapus"]);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "laporan tidak ditemukan atau bukan milik Anda"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["error" => "gagal menghapus laporan"]);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>