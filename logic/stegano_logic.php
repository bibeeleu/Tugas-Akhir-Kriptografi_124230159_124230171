<?php
function generateQRCode($text, $outputFile) {
    require_once("phpqrcode/qrlib.php");
    QRcode::png($text, $outputFile, QR_ECLEVEL_L, 3);
    return $outputFile;
}

// ubah pesan jadi biner 
function textToBinary($text) {
    $binary = '';
    for ($i = 0; $i < strlen($text); $i++) {
        $binary .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
    }
    $binary .= '00000011';
    return $binary;
}

// sisipkan pesan ke gambar (LSB)
function embedMessageToImage($srcPath, $message, $outputPath) {
    $binaryMsg = textToBinary($message);
    $img = imagecreatefrompng($srcPath);
    if (!$img) return false;

    $width = imagesx($img);
    $height = imagesy($img);
    $msgIndex = 0;
    $msgLen = strlen($binaryMsg);

    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            if ($msgIndex >= $msgLen) break 2;

            $rgb = imagecolorat($img, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $b = ($b & 0xFE) | $binaryMsg[$msgIndex];
            $msgIndex++;

            $color = imagecolorallocate($img, $r, $g, $b);
            imagesetpixel($img, $x, $y, $color);
        }
    }

    imagepng($img, $outputPath);
    imagedestroy($img);
    return $outputPath;
}

// ekstrak pesan dari gambar ---
function extractMessageFromImage($imagePath) {
    $img = imagecreatefrompng($imagePath);
    if (!$img) return '';

    $width = imagesx($img);
    $height = imagesy($img);
    $binaryData = '';

    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            $rgb = imagecolorat($img, $x, $y);
            $b = $rgb & 0xFF;
            $binaryData .= ($b & 1);
        }
    }

    $chars = str_split($binaryData, 8);
    $msg = '';
    foreach ($chars as $bin) {
        $char = chr(bindec($bin));
        if ($char === chr(3)) break; 
        $msg .= $char;
    }

    return $msg;
}

// gabungan QR + LSB
function embedMessageWithQR($message, $outputFolder) {
    $qrPath = $outputFolder . "qr_" . time() . ".png";
    $stegoPath = $outputFolder . "stegano_" . time() . ".png";

    // buat QR code
    generateQRCode($message, $qrPath);

    // sisipkan pesan teks ke dalam QR 
    embedMessageToImage($qrPath, $message, $stegoPath);

    return $stegoPath;
}
?>
