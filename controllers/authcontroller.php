<?php
session_start();
require_once("../config/db.php");

function snackbar_redirect($page, $message, $type = 'info') {
  $_SESSION['snackbar'] = [
    'message' => $message,
    'type' => $type
  ];
  header("Location: ../views/$page");
  exit();
}

// register
if (isset($_POST['register'])) {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  $password_hash = hash("sha512", $password);

  // cek email duplikat
  $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    snackbar_redirect("register.php", "❌ Email sudah digunakan!", "error");
  }

  $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $email, $password_hash);

  if ($stmt->execute()) {
    snackbar_redirect("login.php", "✅ Registrasi berhasil! Silakan login.", "success");
  } else {
    snackbar_redirect("register.php", "❌ Gagal mendaftar. Coba lagi.", "error");
  }
}

// login
if (isset($_POST['login'])) {
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $password_hash = hash("sha512", $password);

  $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ? AND password_hash = ?");
  $stmt->bind_param("ss", $email, $password_hash);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    snackbar_redirect("chat.php", "Selamat datang, {$user['username']}!", "success");
  } else {
    snackbar_redirect("login.php", "Email atau password salah!", "error");
  }
}
?>
