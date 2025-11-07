<?php 
session_start();
require_once("../config/db.php");
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$current_user = (int) $_SESSION['user_id'];

// ambil semua user lain untuk sidebar
$usersRes = $conn->query("SELECT id, username, email FROM users WHERE id != {$current_user} ORDER BY username");

// tentukan percakapan aktif via URL
$activeEmail = isset($_GET['with']) ? trim($_GET['with']) : null;
$receiver_id = null;
$receiver_name = null;

// otomatis pilih user pertama 
if (!$activeEmail && $usersRes && $usersRes->num_rows > 0) {
  $uFirst = $usersRes->fetch_assoc();
  $activeEmail = $uFirst['email'];
  $usersRes->data_seek(0);
}

// cari ID penerima berdasarkan email aktif
if ($activeEmail) {
  $stmtR = $conn->prepare("SELECT id, username FROM users WHERE email = ?");
  $stmtR->bind_param("s", $activeEmail);
  $stmtR->execute();
  $resR = $stmtR->get_result();
  if ($resR->num_rows > 0) {
    $rowR = $resR->fetch_assoc();
    $receiver_id = (int) $rowR['id'];
    $receiver_name = $rowR['username'];
  }
}

// ambil riwayat pesan
$messages = null;
if ($receiver_id) {
  $stmtM = $conn->prepare("
    SELECT sender_id, receiver_id, message, created_at
    FROM messages
    WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
    ORDER BY created_at ASC
  ");
  $stmtM->bind_param("iiii", $current_user, $receiver_id, $receiver_id, $current_user);
  $stmtM->execute();
  $messages = $stmtM->get_result();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>ChatCrypto - Chat</title>
<style>
body {
  font-family: "Segoe UI", sans-serif;
  background-color: #e9ecef;
  margin: 0;
  display: flex;
  height: 100vh;
}


.sidebar {
  width: 25%;
  background: linear-gradient(180deg, #007bff, #0048a4);
  color: white;
  display: flex;
  flex-direction: column;
  box-shadow: 3px 0 10px rgba(0,0,0,0.15);
}
.sidebar-header {
  padding: 22px;
  font-size: 22px;
  font-weight: bold;
  background: rgba(0,0,0,0.15);
  text-align: center;
  letter-spacing: 0.5px;
  border-bottom: 1px solid rgba(255,255,255,0.2);
}
.sidebar-header::before {
  content: "💬 ";
}


.algomenu {
  padding: 10px 0;
  border-bottom: 1px solid rgba(255,255,255,0.15);
}
.algomenu h4 {
  margin: 5px 15px;
  font-size: 15px;
  color: #d0e7ff;
  text-transform: uppercase;
}
.algomenu a {
  display: flex;
  align-items: center;
  gap: 10px;
  color: white;
  text-decoration: none;
  padding: 10px 18px;
  border-radius: 8px;
  margin: 4px 8px;
  transition: background 0.3s, transform 0.2s;
}
.algomenu a:hover {
  background: rgba(255,255,255,0.2);
  transform: scale(1.03);
}
.algomenu a::before {
  content: "🔐";
  font-size: 16px;
}

.userlist {
  flex: 1;
  overflow-y: auto;
  padding-top: 10px;
}
.userlist h4 {
  margin: 5px 15px;
  font-size: 15px;
  color: #d0e7ff;
  text-transform: uppercase;
}
.useritem {
  display: block;
  color: #fff;
  text-decoration: none;
  padding: 12px 16px;
  border-radius: 8px;
  margin: 5px 8px;
  transition: all 0.3s ease;
}
.useritem:hover {
  background: rgba(255,255,255,0.15);
  transform: translateX(4px);
}
.useritem.active {
  background: rgba(0,0,0,0.25);
  font-weight: bold;
}

.logout {
  text-align: center;
  padding: 15px;
  background: rgba(0,0,0,0.2);
  transition: background 0.3s, transform 0.2s;
  border-top: 1px solid rgba(255,255,255,0.15);
}
.logout:hover {
  background: rgba(255,255,255,0.2);
  transform: scale(1.02);
}
.logout a {
  color: white;
  text-decoration: none;
  font-weight: 500;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}

.chat-area {
  flex: 1;
  display: flex;
  flex-direction: column;
  background: #f8f9fa;
}

.chat-header {
  padding: 15px 20px;
  background: #007bff;
  color: white;
  font-weight: bold;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.profile-section {
  display: flex;
  align-items: center;
  gap: 10px;
}
.profile-section .avatar {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #fff;
  color: #007bff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  font-size: 17px;
  border: 2px solid rgba(255,255,255,0.5);
}
.profile-section span {
  font-size: 15px;
  font-weight: 500;
}

.messages {
  flex: 1;
  padding: 20px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}
.message {
  max-width: 70%;
  padding: 10px 15px;
  border-radius: 20px;
  margin-bottom: 10px;
  word-wrap: break-word;
}
.message.sent {
  align-self: flex-end;
  background: #007bff;
  color: white;
  border-bottom-right-radius: 6px;
}
.message.received {
  align-self: flex-start;
  background: #e0e0e0;
  color: #333;
  border-bottom-left-radius: 6px;
}

.chat-input {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  background: white;
  border-top: 1px solid #ccc;
}
.chat-input textarea {
  flex: 1;
  resize: none;
  padding: 10px 15px;
  border-radius: 20px;
  border: 1px solid #ccc;
  height: 40px;
  font-size: 14px;
  transition: border-color 0.3s ease;
}
.chat-input textarea:focus { outline: none; border-color: #007bff; }

.chat-input button {
  display: flex;
  align-items: center;
  justify-content: center;
  background: #007bff;
  border: none;
  border-radius: 50%;
  width: 45px;
  height: 45px;
  cursor: pointer;
  transition: background 0.3s ease;
}
.chat-input button:hover { background: #0056b3; }
.chat-input button svg { width: 22px; height: 22px; fill: #fff; }

.upload-label {
  cursor: pointer;
  background: #007bff;
  color: white;
  border-radius: 50%;
  width: 50px;
  height: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 30px;
  transition: background 0.3s;
}

.message img {
  max-width: 300px; 
  max-height: 300px;
  border-radius: 10px;
  margin-top: 8px;
  display: block;
  object-fit: contain;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  background: #fff;
}
.upload-label:hover { background: #0056b3; }
</style>
</head>
<?php if (isset($_SESSION['snackbar']['message'])): ?>
<style>

.snackbar {
  visibility: hidden;
  min-width: 250px;
  background-color: #333;
  color: #fff;
  text-align: center;
  border-radius: 4px;
  padding: 14px;
  position: fixed;
  left: 50%;
  bottom: 30px;
  transform: translateX(-50%);
  z-index: 1000;
}
.snackbar.show { visibility: visible; animation: fadein 0.5s, fadeout 0.5s 3s; }
.snackbar.success { background: #28a745; }
.snackbar.error { background: #dc3545; }
.snackbar.info { background: #17a2b8; }
@keyframes fadein { from {bottom: 0; opacity: 0;} to {bottom: 30px; opacity: 1;} }
@keyframes fadeout { from {bottom: 30px; opacity: 1;} to {bottom: 0; opacity: 0;} }
</style>

<div id="snackbar" class="snackbar <?= htmlspecialchars($_SESSION['snackbar']['type']); ?>">
  <?= htmlspecialchars($_SESSION['snackbar']['message']); ?>
</div>

<script>
const sb = document.getElementById("snackbar");
if (sb) {
  sb.classList.add("show");
  setTimeout(() => sb.classList.remove("show"), 3500);
}
</script>

<?php unset($_SESSION['snackbar']); endif; ?>
<body>

<div class="sidebar">
  <div class="sidebar-header">ChatCrypto</div>


  <div class="algomenu">
    <h4>Menu Enkripsi</h4>
    <a href="super_enkripsi.php">Super Enkripsi (Rail Fence + AES)</a>
    <a href="file_cipher.php">File Cipher (Caesar Byte)</a>
    <a href="lsb_qrcode.php">LSB + QR Code Stego</a>
  </div>

  <div class="userlist">
    <h4>Kontak Chat</h4>
    <?php if ($usersRes && $usersRes->num_rows > 0): ?>
      <?php while ($u = $usersRes->fetch_assoc()):
        $isActive = (isset($activeEmail) && $activeEmail === $u['email']); ?>
        <a class="useritem <?= $isActive ? 'active':'' ?>" href="chat.php?with=<?= urlencode($u['email']); ?>">
          <?= htmlspecialchars($u['username']); ?><br>
          <small style="opacity:0.8;"><?= htmlspecialchars($u['email']); ?></small>
        </a>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="useritem">Belum ada user lain</div>
    <?php endif; ?>
  </div>
    <a href="profile.php" class="useritem" style="text-align:center; font-weight:600;">
    Profile Kami
  </a>
  <div class="logout">
    <a href="../controllers/logout.php">Logout</a>
  </div>
</div>

<div class="chat-area">
  <div class="chat-header">
    <div>
      <?php if ($receiver_id): ?>
        <strong><?= htmlspecialchars($receiver_name); ?></strong>
        <span style="font-size:13px; opacity:0.8;">(<?= htmlspecialchars($activeEmail); ?>)</span>
      <?php else: ?>
        Pilih penerima di sidebar
      <?php endif; ?>
    </div>

    <div class="profile-section">
      <div class="avatar">
        <?= strtoupper(substr($_SESSION['username'], 0, 1)); ?>
      </div>
      <span><?= htmlspecialchars($_SESSION['username']); ?> (Anda) </span>
    </div>
  </div>

  <div class="messages" id="messages">
    <?php if ($receiver_id && $messages && $messages->num_rows > 0): ?>
      <?php while ($m = $messages->fetch_assoc()):
        $isSent = ((int)$m['sender_id'] === $current_user);
        $msg = htmlspecialchars_decode($m['message']); ?>
        <div class="message <?= $isSent ? 'sent':'received' ?>">
          <?php
            if (strpos($msg, '<a href=') !== false) {
                echo $msg;
                if (preg_match('/href=[\'"]\.\.\/uploads\/(.*?)\.(jpg|jpeg|png|gif)[\'"]/i', $msg, $match)) {
                    echo "<br><img src='../uploads/{$match[1]}.{$match[2]}' alt='preview'>";
                }
            } else {
                echo nl2br(htmlspecialchars($m['message']));
            }
          ?>
        </div>
      <?php endwhile; ?>
    <?php elseif ($receiver_id): ?>
      <div class="message received">Belum ada pesan. Mulai percakapan 👋</div>
    <?php else: ?>
      <div class="message received">Pilih kontak terlebih dahulu.</div>
    <?php endif; ?>
  </div>

  <?php if ($receiver_id): ?>
  <form class="chat-input" method="POST" action="../controllers/3des_controller.php" enctype="multipart/form-data">
    <input type="hidden" name="receiver_email" value="<?= htmlspecialchars($activeEmail); ?>">

    <label for="fileUpload" class="upload-label" title="Unggah File"> + </label>
    <input type="file" id="fileUpload" name="attachment" style="display:none;" accept="*/*">

    <textarea name="message" placeholder="Ketik pesan..." required></textarea>

    <button type="submit" title="Kirim Pesan">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
        <path d="M2 21l21-9L2 3v7l15 2-15 2v7z"/>
      </svg>
    </button>
  </form>
  <?php endif; ?>
</div>
</body>
</html>
