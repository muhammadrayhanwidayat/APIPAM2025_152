<?php
function b64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function b64url_decode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $padlen = 4 - $remainder;
        $data .= str_repeat('=', $padlen);
    }
    $decoded = base64_decode(strtr($data, '-_', '+/'));
    return $decoded;
}

function jwt_encode($payload, $secret) {
    $header = b64url_encode(json_encode(["alg"=>"HS256","typ"=>"JWT"]));
    $body   = b64url_encode(json_encode($payload));
    $sign   = b64url_encode(hash_hmac("sha256", "$header.$body", $secret, true));
    return "$header.$body.$sign";
}

function jwt_decode($jwt, $secret) {
    $p = explode(".", $jwt);
    if (count($p) != 3) return null;

    // compute and timing-safe compare
    $calc = b64url_encode(hash_hmac("sha256", $p[0].".".$p[1], $secret, true));
    if (!hash_equals($calc, $p[2])) return null;

    $payloadJson = b64url_decode($p[1]);
    if ($payloadJson === false) return null;
    $payload = json_decode($payloadJson, true);
    if (!is_array($payload)) return null;

    // optional: validate exp if exists
    if (isset($payload['exp']) && time() > $payload['exp']) {
        return null; // expired
    }

    return $payload;
}
?>
