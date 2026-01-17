<?php
include "jwt.php";
include "config.php";

function auth() {
    $headers = getallheaders();
    if (!isset($headers["Authorization"])) {
        http_response_code(401);
        echo json_encode(["error" => "token tidak ada"]);
        exit;
    }

    $token = str_replace("Bearer ", "", $headers["Authorization"]);
    $data = jwt_decode($token, JWT_SECRET);

    if (!$data) {
        http_response_code(401);
        echo json_encode(["error" => "token tidak valid"]);
        exit;
    }

    return $data; // uid, username
}
?>