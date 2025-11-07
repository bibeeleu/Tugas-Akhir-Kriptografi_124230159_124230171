<?php
session_start();

unset($_SESSION['user_id']);
unset($_SESSION['username']);


$_SESSION['snackbar'] = [
    'message' => '✅ Anda berhasil Logout.',
    'type' => 'info'
];


header("Location: ../views/login.php");
exit();
?>
