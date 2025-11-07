<?php
// rail fence encrypt 
function railFenceEncrypt($text, $rails) {
    $fence = array_fill(0, $rails, "");
    $rail = 0; $dir = 1;
    for ($i = 0; $i < strlen($text); $i++) {
        $fence[$rail] .= $text[$i];
        $rail += $dir;
        if ($rail == $rails - 1 || $rail == 0) $dir *= -1;
    }
    return implode("", $fence);
}

// rail fence decrypt 
function railFenceDecrypt($cipher, $rails) {
    $len = strlen($cipher);
    $pattern = array_fill(0, $len, 0);
    $rail = 0; $dir = 1;
    for ($i = 0; $i < $len; $i++) {
        $pattern[$i] = $rail;
        $rail += $dir;
        if ($rail == $rails - 1 || $rail == 0) $dir *= -1;
    }

    $counts = array_count_values($pattern);
    $rails_arr = [];
    $index = 0;
    foreach ($counts as $r => $c) {
        $rails_arr[$r] = substr($cipher, $index, $c);
        $index += $c;
    }

    $pos = array_fill(0, count($rails_arr), 0);
    $result = "";
    for ($i = 0; $i < $len; $i++) {
        $r = $pattern[$i];
        $result .= $rails_arr[$r][$pos[$r]++];
    }

    return $result;
}

// AES encrypt
function aesEncrypt($plaintext, $key) {
    $method = "AES-256-CBC";
    $secret_key = hash('sha256', $key, true);
    $iv = openssl_random_pseudo_bytes(16);
    $encrypted = openssl_encrypt($plaintext, $method, $secret_key, OPENSSL_RAW_DATA, $iv);


    return bin2hex($iv) . ":" . bin2hex($encrypted);
}

// AES decrypt 
function aesDecrypt($cipherHex, $key) {
    $method = "AES-256-CBC";
    $secret_key = hash('sha256', $key, true);
    $parts = explode(":", $cipherHex);
    if (count($parts) !== 2) return false;

    $iv = hex2bin($parts[0]);
    $cipher = hex2bin($parts[1]);
    $decrypted = openssl_decrypt($cipher, $method, $secret_key, OPENSSL_RAW_DATA, $iv);

    return $decrypted;
}

// super Encrypt 
function superEncrypt($text, $aesKey, $rails) {
    $rf = railFenceEncrypt($text, $rails);
    return aesEncrypt($rf, $aesKey);
}

// super Decrypt
function superDecrypt($cipherText, $aesKey, $rails) {
    $aes = aesDecrypt($cipherText, $aesKey);
    if ($aes === false || $aes === "") return "";
    return railFenceDecrypt($aes, $rails);
}
?>
