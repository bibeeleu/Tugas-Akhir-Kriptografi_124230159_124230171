<?php
require_once("../config/db.php");
session_start();

// fungsi enkripsi 3DES
function encrypt3DES($plaintext, $key = "chatcrypto24key") {
    $key = str_pad(substr($key, 0, 24), 24, "0"); // pastikan panjang 24 byte
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('DES-EDE3-CBC'));
    $ciphertext_raw = openssl_encrypt($plaintext, 'DES-EDE3-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $ciphertext_raw);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../views/login.php");
        exit();
    }

    $sender_id = (int) $_SESSION['user_id'];
    $receiver_email = trim($_POST['receiver_email']);
    $message = trim($_POST['message']);
    $file_path = null;

    // cari ID penerima
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $receiver_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Penerima tidak ditemukan.");
    }

    $receiver = $result->fetch_assoc();
    $receiver_id = (int) $receiver['id'];

    // pastikan folder uploads ada
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    // jika file dikirim
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $originalName = basename($_FILES['attachment']['name']);
        $safeName = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $originalName);
        $targetPath = $uploadDir . $safeName;

        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
            $ext = pathinfo($safeName, PATHINFO_EXTENSION);
            $message .= "\n📎 File dikirim: <a href='../uploads/" . htmlspecialchars($safeName) . "' download>" 
                      . htmlspecialchars($originalName) . "</a> (" . htmlspecialchars($ext) . ")";
        }
    }

    // enkripsi seluruh pesan (termasuk teks + link file) dengan 3DES
    $ciphertext = encrypt3DES($message);

    // simpan pesan terenkripsi dengan algoritma '3des'
    $algorithm = "3des";
    $stmt = $conn->prepare("
        INSERT INTO messages (sender_id, receiver_id, message, message_cipher, algorithm, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("iisss", $sender_id, $receiver_id, $message, $ciphertext, $algorithm);
    $stmt->execute();

    // kembali ke halaman chat
    header("Location: ../views/chat.php?with=" . urlencode($receiver_email));
    exit();
}
?>
