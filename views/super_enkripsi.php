<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
require_once("../logic/logic_super.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Super Enkripsi (Rail Fence + AES)</title>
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

button.copy-btn {
  background: #558edeff;
  margin-top: 10px;
  font-size: 13px;
  padding: 8px 14px;
  border-radius: 8px;
}
button.copy-btn:hover {
  background: #138496;
}
button.decrypt-btn {
  background: #28a745;
  font-size: 15px;
  padding: 10px;
}
button.decrypt-btn:hover {
  background: #1e7e34;
}

/* ✅ RAPIKAN OUTPUT BOX */
.output-box {
  background: #ffffff;
  border-radius: 14px;
  padding: 25px;
  margin-top: 20px;
  text-align: center;
  border: 1px solid #e0e0e0;
  box-shadow: 0 3px 10px rgba(0,0,0,0.08);
  animation: fadeIn 0.5s ease-in-out;
  transition: all 0.3s ease;
}

.output-box:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

.output-box b {
  color: #007bff;
  display: block;
  margin-bottom: 8px;
}

#cipherText {
  display: inline-block;
  word-break: break-all;
  font-family: "Courier New", monospace;
  background: #f8f9fa;
  border-radius: 8px;
  padding: 10px 14px;
  margin-top: 5px;
  font-size: 14px;
  color: #333;
  line-height: 1.5;
  max-width: 100%;
  box-shadow: inset 0 0 4px rgba(0,0,0,0.05);
}

.success-msg {
  color: green;
  font-size: 14px;
  margin-top: 10px;
  font-weight: 500;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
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

<h2>Super Enkripsi (Rail Fence + AES)</h2>
<div class="wrapper">
  <div class="card">
    <h3>🔒 Enkripsi Pesan</h3>
    <form method="POST">
      <input type="hidden" name="action" value="encrypt">

      <label>Plaintext:</label>
      <textarea name="input_text" rows="3" required><?= isset($_POST['input_text']) && $_POST['action']=='encrypt' ? htmlspecialchars($_POST['input_text']) : '' ?></textarea>

      <label>Kunci AES:</label>
      <input type="text" name="aes_key" required value="<?= isset($_POST['aes_key']) && $_POST['action']=='encrypt' ? htmlspecialchars($_POST['aes_key']) : '' ?>">

      <label>Jumlah Rel (Rail Fence):</label>
      <input type="number" name="rails" min="2" max="10" value="<?= isset($_POST['rails']) && $_POST['action']=='encrypt' ? (int)$_POST['rails'] : 3 ?>">

      <button type="submit">Enkripsi 🔒</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'encrypt') {
        $text = trim($_POST['input_text']);
        $key = trim($_POST['aes_key']);
        $rails = (int)$_POST['rails'];
        $cipher_output = superEncrypt($text, $key, $rails);

        echo "<div class='output-box'>
                <b>Ciphertext :</b>
                <div id='cipherText'>" . htmlspecialchars(trim($cipher_output)) . "</div>
                <button class='copy-btn' type='button' onclick='copyCipher()'>📋 Copy Cipher</button>
                <p id='copyMsg' class='success-msg'></p>
              </div>";
    }
    ?>
  </div>
  
  <div class="card">
    <h3>🔓 Dekripsi Pesan</h3>
    <form method="POST">
      <input type="hidden" name="action" value="decrypt">

      <label>Ciphertext:</label>
      <textarea id="cipher" name="input_text" rows="3" required><?= isset($_POST['input_text']) && $_POST['action']=='decrypt' ? htmlspecialchars($_POST['input_text']) : '' ?></textarea>

      <label>Kunci AES:</label>
      <input type="text" name="aes_key" required value="<?= isset($_POST['aes_key']) && $_POST['action']=='decrypt' ? htmlspecialchars($_POST['aes_key']) : '' ?>">

      <label>Jumlah Rel (Rail Fence):</label>
      <input type="number" name="rails" min="2" max="10" value="<?= isset($_POST['rails']) && $_POST['action']=='decrypt' ? (int)$_POST['rails'] : 3 ?>">

      <button class="decrypt-btn" type="submit">Dekripsi 🔓</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'decrypt') {
        $text = trim($_POST['input_text']);
        $key = trim($_POST['aes_key']);
        $rails = (int)$_POST['rails'];
        $output = superDecrypt($text, $key, $rails);

        echo "<div class='output-box'>";
        if (trim($output) === '') {
            echo "⚠️ <b>Gagal mendekripsi.</b><br><small>Pastikan ciphertext dan kunci benar.</small>";
        } else {
            echo "<b>Hasil Dekripsi :</b><div id='plainText'>" . htmlspecialchars(trim($output)) . "</div>";
        }
        echo "</div>";
    }
    ?>
  </div>
</div>

<script>
function copyCipher() {
  const cipherText = document.getElementById("cipherText")?.innerText;
  const cipherInput = document.getElementById("cipher");
  const copyMsg = document.getElementById("copyMsg");
  if (!cipherText) {
    copyMsg.innerText = "Tidak ada cipher untuk disalin.";
    return;
  }
  navigator.clipboard.writeText(cipherText).then(() => {
    copyMsg.innerText = "✅ Cipher berhasil disalin!";
    if (cipherInput) cipherInput.value = cipherText;
  }).catch(() => {
    copyMsg.innerText = "❌ Gagal menyalin cipher.";
  });
}
</script>

</body>
</html>
