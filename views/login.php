<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$snackbarMessage = null;
$snackbarType = null;
if (isset($_SESSION['snackbar'])) {
  $snackbarMessage = $_SESSION['snackbar']['message'];
  $snackbarType = $_SESSION['snackbar']['type'];
  unset($_SESSION['snackbar']); 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - ChatCrypto</title>
<style>
body {
  font-family: "Poppins", sans-serif;
  background-color: #f5f7ff;
  margin: 0;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
  width: 90%;
  max-width: 850px;
  overflow: hidden;
}

.image-side {
  flex: 1;
  background-color: #eaf1ff;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
}
.image-side img {
  width: 80%;
  max-width: 320px;
}

.form-side {
  flex: 1;
  padding: 50px 40px;
  text-align: center;
}

h2 {
  color: #007bff;
  margin-bottom: 25px;
  font-weight: 700;
  font-size: 26px;
}

input {
  width: 90%; 
  padding: 10px 14px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.25s ease;
  box-sizing: border-box;
}
input:focus {
  border-color: #007bff;
  box-shadow: 0 0 6px rgba(0,123,255,0.3);
  outline: none;
}


button {
  width: 60%;  
  background: linear-gradient(90deg, #007bff, #6610f2);
  color: white;
  border: none;
  padding: 8px; 
  border-radius: 8px;
  cursor: pointer;
  font-size: 13px; 
  font-weight: 600;
  letter-spacing: 0.3px;
  transition: all 0.3s ease;
  margin-top: 8px;
}
button:hover {
  background: linear-gradient(90deg, #0056b3, #520dc2);
  transform: scale(1.03);
}

.form-side {
  flex: 1;
  padding: 50px 40px;
  text-align: center;
  box-sizing: border-box;
}


p {
  margin-top: 20px;
  font-size: 14px;
  color: #555;
}
a {
  color: #6610f2;
  text-decoration: none;
  font-weight: 600;
}
a:hover {
  text-decoration: underline;
}

.snackbar {
  visibility: hidden;
  min-width: 260px;
  background-color: #333;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 16px;
  position: fixed;
  left: 50%;
  bottom: 30px;
  transform: translateX(-50%);
  z-index: 1000;
  opacity: 0;
}
.snackbar.show {
  visibility: visible;
  opacity: 1;
  animation: fadein 0.5s, fadeout 0.5s 3.5s;
}
.snackbar.success { background: #28a745; }
.snackbar.error { background: #dc3545; }
.snackbar.info { background: #17a2b8; }

@keyframes fadein {
  from { bottom: 0; opacity: 0; }
  to { bottom: 30px; opacity: 1; }
}
@keyframes fadeout {
  from { bottom: 30px; opacity: 1; }
  to { bottom: 0; opacity: 0; }
}

@media (max-width: 768px) {
  .wrapper {
    flex-direction: column;
    width: 90%;
  }
  .image-side {
    display: none;
  }
}
</style>
</head>
<body>

<div class="wrapper">
  <div class="image-side">
    <img src="../assets/polisi.png" alt="Ilustrasi Polisi">
  </div>
  <div class="form-side">
    <h2>Login ChatCrypto</h2>
    <form method="POST" action="../controllers/authcontroller.php">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
  </div>
</div>

<?php if ($snackbarMessage): ?>
<div id="snackbar" class="snackbar <?= htmlspecialchars($snackbarType); ?>">
  <?= htmlspecialchars($snackbarMessage); ?>
</div>
<script>
const sb = document.getElementById("snackbar");
if (sb) {
  sb.classList.add("show");
  setTimeout(() => sb.classList.remove("show"), 3500);
}
</script>
<?php endif; ?>

</body>
</html>
