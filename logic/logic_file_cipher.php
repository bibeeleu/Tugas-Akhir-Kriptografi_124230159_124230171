<?php 
session_start();
require_once("../config/db.php");

// pastikan form dikirim lewat POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("⚠️ Akses tidak valid.");
}

$action = $_POST['action'] ?? '';
$shift = isset($_POST['shift']) ? (int)$_POST['shift'] : 3;

// pastikan file dikirim
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    die("⚠️ File tidak ditemukan atau gagal diupload.");
}

$fileTmp = $_FILES['file']['tmp_name'];
$fileName = basename($_FILES['file']['name']);
$fileName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fileName);

$uploadDir = "../uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$dest = $uploadDir . ($action === 'encrypt' ? 'enc_' : 'dec_') . $fileName;

// fungsi enkripsi/dekripsi (Caesar byte)
function processFileCaesar($src, $dst, $shift) {
    $in = fopen($src, 'rb');
    if (!$in) return false;
    $out = fopen($dst, 'wb');
    if (!$out) { fclose($in); return false; }

    while (!feof($in)) {
        $chunk = fread($in, 8192);
        if ($chunk === false) break;
        $len = strlen($chunk);
        for ($i = 0; $i < $len; $i++) {
            $byte = ord($chunk[$i]);
            $byte = ($byte + $shift + 256) % 256;
            $chunk[$i] = chr($byte);
        }
        fwrite($out, $chunk);
    }

    fclose($in);
    fclose($out);
    return true;
}

// proses enkripsi/dekripsi
if ($action === 'encrypt') {
    $success = processFileCaesar($fileTmp, $dest, $shift);
    echo $success
        ? "✅ File berhasil dienkripsi.<br><a href='$dest' download>Unduh File Enkripsi</a>"
        : "❌ Gagal mengenkripsi file.";
} elseif ($action === 'decrypt') {
    $success = processFileCaesar($fileTmp, $dest, -$shift);
    echo $success
        ? "✅ File berhasil didekripsi.<br><a href='$dest' download>Unduh File Dekripsi</a>"
        : "❌ Gagal mendekripsi file.";
} else {
    echo "⚠️ Aksi tidak dikenal.";
}
?>
