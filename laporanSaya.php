<?php
include "koneksi.php";
include "auth.php";

$user = auth();
$uid = $user["uid"];

//prepared statement
$stmt = mysqli_prepare($koneksi, "SELECT id, wilayah, aduan, created_at, updated_at FROM reports WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($r = mysqli_fetch_assoc($result)) {
    $data[] = [
        "id" => $r["id"],
        "wilayah" => $r["wilayah"],
        "aduan" => $r["aduan"],
        "created_at" => $r["created_at"],
        "updated_at" => $r["updated_at"]
    ];
}

http_response_code(200);
echo json_encode([
    "jumlah" => count($data),
    "laporan" => $data
]);

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>