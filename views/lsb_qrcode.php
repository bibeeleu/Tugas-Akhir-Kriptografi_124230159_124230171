<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

require_once("../logic/stegano_logic.php");
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Steganografi (LSB + QR Code)</title>
<style>
body {
  font-family: "Segoe UI", sans-serif;
  background-color: #f0f2f5;
  margin: 0;
  padding: 0;
}

nav {
  background: #007bff;
  color: white;
  padding: 15px 25px;
  display: flex;
  align-items: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
nav a {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: white;
  text-decoration: none;
  background: rgba(255,255,255,0.15);
  padding: 8px 14px;
  border-radius: 8px;
  font-weight: 500;
  transition: background 0.3s, transform 0.2s;
}
nav a:hover {
  background: rgba(255,255,255,0.3);
  transform: scale(1.05);
}

.wrapper {
  display: flex;
  justify-content: center;
  gap: 40px;
  padding: 50px 20px;
  flex-wrap: wrap;
}

.card {
  flex: 1 1 370px;
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  padding: 25px 30px;
  transition: all 0.3s ease;
  margin: 10px;
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

h2 {
  text-align: center;
  color: #007bff;
  margin-top: 30px;
}
h3 {
  text-align: center;
  color: #007bff;
  margin-top: 0;
  margin-bottom: 20px;
}

form {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
label {
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 2px;
}

textarea, input {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 14px;
  transition: border-color 0.3s, box-shadow 0.3s;
}
textarea:focus, input:focus {
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0,123,255,0.3);
  outline: none;
}

button {
  background: #007bff;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  transition: background 0.3s, transform 0.2s;
}
button:hover {
  background: #0056b3;
  transform: scale(1.02);
}
button.decrypt-btn {
  background: #28a745;
}
button.decrypt-btn:hover {
  background: #1e7e34;
}

.output-box {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 12px;
  margin-top: 20px;
  text-align: center;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.output-box img.preview {
  display: block;
  max-width: 100%;
  height: auto;
  margin: 15px auto;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}

.download-btn {
  display: inline-block;
  margin-top: 12px;
  padding: 10px 18px;
  background: #007bff;
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 500;
  transition: background 0.3s, transform 0.2s;
}

.download-btn:hover {
  background: #0056b3;
  transform: scale(1.05);
}

@media (max-width: 800px) {
  .wrapper {
    flex-direction: column;
    align-items: stretch;
    gap: 20px;
  }
  .card {
    margin: 10px auto;
  }
}
</style>
</head>
<body>
<nav>
  <a href="chat.php">⬅️ Kembali ke Chat</a>
</nav>

<h2>Steganografi (LSB + QR Code)</h2>

<div class="wrapper">


  <div class="card">
    <h3>🔐 Sisipkan Pesan ke Gambar</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="embed">
      <label>Upload Gambar (PNG):</label>
      <input type="file" name="source_image" accept="image/png" required>
      <label>Pesan Rahasia:</label>
      <textarea name="message" rows="3" required></textarea>
      <button type="submit">Sisipkan Pesan 🔒</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["action"] === "embed") {
        $msg = trim($_POST["message"]);
        $tmp = $_FILES["source_image"]["tmp_name"];
        $uploads = "../uploads/";
        if (!is_dir($uploads)) mkdir($uploads, 0777, true);

        // buat file hasil
        $output = $uploads . "stegano_" . time() . ".png";

        // buat QR dan sisipkan ke gambar
        $qr_path = $uploads . "qr_" . time() . ".png";
        generateQRCode($msg, $qr_path);
        $result = embedMessageToImage($tmp, $msg, $output);

        if ($result) {
            echo "<div class='output-box'>
                    ✅ Pesan berhasil disisipkan ke gambar!<br>
                    <img src='$output' class='preview' alt='Gambar hasil steganografi'><br>
                    <a href='$output' class='download-btn' download>⬇️ Unduh Gambar</a>
                  </div>";
        } else {
            echo "<div class='output-box'>❌ Gagal menyisipkan pesan.</div>";
        }
    }
    ?>
  </div>

  <div class="card">
    <h3>🔍 Ekstrak Pesan dari Gambar</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="extract">
      <label>Upload Gambar (PNG):</label>
      <input type="file" name="encoded_image" accept="image/png" required>
      <button type="submit" class="decrypt-btn">Ekstrak Pesan 🔓</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["action"] === "extract") {
        $tmp = $_FILES["encoded_image"]["tmp_name"];
        $msg = extractMessageFromImage($tmp);

        if ($msg !== "") {
            echo "<div class='output-box'>
                    <b>Pesan Tersembunyi:</b><br>
                    <textarea rows='4' style='width:100%;border:none;background:#f8f9fa;' readonly>$msg</textarea>
                  </div>";
        } else {
            echo "<div class='output-box'>⚠️ Tidak ditemukan pesan tersembunyi.</div>";
        }
    }
    ?>
  </div>
</div>
</body>
</html>
