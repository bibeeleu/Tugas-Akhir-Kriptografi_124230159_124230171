<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['user_id'])) {
  header("Location: ../views/login.php"); exit();
}

$sender_id = (int) $_SESSION['user_id'];
$receiver_email = isset($_POST['receiver_email']) ? trim($_POST['receiver_email']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($receiver_email === '' || $message === '') {
  header("Location: ../views/chat.php"); exit();
}

// cari penerima
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $receiver_email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {

  // kembali ke chat 
  $_SESSION['snackbar'] = ['message' => '❌ Email penerima tidak ditemukan', 'type'=>'error'];
  header("Location: ../views/chat.php?with=" . urlencode($receiver_email));
  exit();
}
$receiver_id = (int) $res->fetch_assoc()['id'];

// simpan pesan 
$algo = 'plaintext';
$stmt2 = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, algorithm) VALUES (?, ?, ?, ?)");
$stmt2->bind_param("iiss", $sender_id, $receiver_id, $message, $algo);
$stmt2->execute();

header("Location: ../views/chat.php?with=" . urlencode($receiver_email));
exit();
