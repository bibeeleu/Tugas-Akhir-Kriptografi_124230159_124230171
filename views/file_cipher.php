<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>ChatCrypto - File Cipher (Caesar Byte)</title>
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

input[type="file"], input[type="number"] {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 14px;
  transition: border-color 0.3s, box-shadow 0.3s;
}
input:focus {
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
  margin: 30px auto;
  text-align: center;
  border: 1px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  max-width: 600px;
}

.output-box.success {
  color: #28a745;
  font-weight: 600;
}
.output-box.error {
  color: #dc3545;
  font-weight: 600;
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

<h2>Enkripsi & Dekripsi File (Caesar Byte Cipher)</h2>

<div class="wrapper">


  <div class="card">
    <h3>🔒 Enkripsi File</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="encrypt">
      <label>Pilih File:</label>
      <input type="file" name="file" required>
      <label>Kunci (Shift Byte 1–255):</label>
      <input type="number" name="shift" min="1" max="255" required>
      <button type="submit">Enkripsi 🔒</button>
    </form>
  </div>


  <div class="card">
    <h3>🔓 Dekripsi File</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="decrypt">
      <label>Pilih File:</label>
      <input type="file" name="file" required>
      <label>Kunci (Shift Byte 1–255):</label>
      <input type="number" name="shift" min="1" max="255" required>
      <button class="decrypt-btn" type="submit">Dekripsi 🔓</button>
    </form>
  </div>
</div>


<div class="container">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {

    $action = $_POST['action'] ?? 'encrypt';
    $shift  = isset($_POST['shift']) ? (int)$_POST['shift'] : 3;

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo "<div class='output-box error'>❌ Gagal mengupload file.</div>";
        exit;
    }

    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileName = basename($_FILES['file']['name']);
    $fileName = preg_replace('/[^a-zA-Z0-9_\.-]/','_', $fileName);

    $uploadDirFs = __DIR__ . "/../uploads/";
    if (!is_dir($uploadDirFs)) mkdir($uploadDirFs, 0777, true);

    $uploadDirWeb = "../uploads/";
    $prefix = ($action === 'encrypt') ? 'enc_' : 'dec_';
    $destFs  = $uploadDirFs . $prefix . $fileName;
    $destWeb = $uploadDirWeb . $prefix . $fileName;

    // fungsi caesar byte
    function processFileCaesar($src, $dst, $shift) {
        $in = fopen($src, 'rb');
        if (!$in) return false;
        $out = fopen($dst, 'wb');
        if (!$out) { fclose($in); return false; }
        while (!feof($in)) {
            $chunk = fread($in, 8192);
            if ($chunk === false) break;
            $len = strlen($chunk);
            for ($i=0; $i<$len; $i++) {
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

    if ($action === 'encrypt') {
        $ok = processFileCaesar($fileTmp, $destFs, $shift);
    } elseif ($action === 'decrypt') {
        $ok = processFileCaesar($fileTmp, $destFs, -$shift);
    } else {
        echo "<div class='output-box error'>❌ Aksi tidak dikenal.</div>";
        exit;
    }

    echo $ok
        ? "<div class='output-box success'>
             ✅ Berhasil memproses file!<br>
             <a href='{$destWeb}' class='download-btn' download>⬇️ Unduh File " . ($action==='encrypt'?'Enkripsi':'Dekripsi') . "</a>
           </div>"
        : "<div class='output-box error'>❌ Gagal memproses file.</div>";
}
?>
</div>

</body>
</html>
