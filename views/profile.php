<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - ChatCrypto</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #e9edf3;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    .header {
      background: #007bff;
      color: white;
      width: 100%;
      padding: 15px 25px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .header-title {
      font-size: 1.6em;
      font-weight: 600;
    }

    .back-btn {
      position: absolute;
      left: 60px;
      background: rgba(255,255,255,0.15);
      color: white;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 8px;
      font-weight: 500;
      transition: background 0.3s, transform 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .back-btn:hover {
      background: rgba(255,255,255,0.3);
      transform: scale(1.05);
    }

    .main {
      width: 90%;
      max-width: 1100px;
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .profile-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      border-radius: 15px;
      padding: 20px;
      width: 320px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.15);
      transition: all 0.3s ease;
      text-align: center;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 20px rgba(0,98,255,0.3);
    }

    .profile-photo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      margin: 0 auto 15px;
      background-color: #f0f0f0;
      background-size: cover;
      background-position: center;
      border: 3px solid #0062ff;
      box-shadow: 0 0 10px rgba(0,98,255,0.3);
    }

    .card h2 {
      color: #0062ff;
      margin-bottom: 5px;
    }

    .card p {
      color: #444;
      font-size: 0.95em;
      line-height: 1.6em;
    }

    .feedback-section {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
      margin-bottom: 50px;
    }

    .feedback-card {
      background: #ffffff;
      border-radius: 15px;
      width: 90%;
      max-width: 700px;
      padding: 0;
      box-shadow: 0 3px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .feedback-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 18px rgba(0,98,255,0.25);
    }

    .feedback-header {
      background: #007bff;
      color: white;
      text-align: center;
      font-weight: 600;
      padding: 12px 0;
      font-size: 1.1em;
      letter-spacing: 0.5px;
    }
    
    .feedback-body {
      padding: 20px 25px;
      color: #333;
      line-height: 1.7em;
      background: #ffffff;
      border-top: 1px solid #e6e6e6;
    }

    footer {
      color: #555;
      margin-bottom: 20px;
      font-size: 0.9em;
    }
  </style>
</head>
<body>
  <div class="header">
    <a href="chat.php" class="back-btn">⬅️ Kembali ke Chat</a>
    <div class="header-title">💬 ChatCrypto</div>
  </div>

  <div class="main">
    <div class="profile-section">
      <div class="card">
       <div class="profile-photo" style="background-image: url('../assets/bibel.jpg');"></div>
        <h2>Nabila Ardelia Lutfi</h2>
        <p><strong>NIM:</strong> 124230159</p>
        <p>nabilaardelialutfi@gmail.com</p>
      </div>

      <div class="card">
       <div class="profile-photo" style="background-image: url('../assets/nayaa.jpg');"></div>
        <h2>Jihan Naura Zakiya</h2>
        <p><strong>NIM:</strong> 124230171</p>
        <p>nayazakiya04@gmail.com</p>
      </div>
    </div>

    <div class="feedback-section">
      <!-- Kesan -->
      <div class="feedback-card">
        <div class="feedback-header">Kesan</div>
        <div class="feedback-body">
          Kuliah Kriptografi itu menyenangkan banget! Materinya keren, dosennya asik, dan ternyata dunia enkripsi tidak serumit yang dibayangkan — segampang itu dan se simple itu!
        </div>
      </div>

      <!-- Saran -->
      <div class="feedback-card">
        <div class="feedback-header">Saran</div>
        <div class="feedback-body">
          Mata kuliah Kriptografi sangat menarik! Mungkin bisa ditambahkan lebih banyak lagi tugas supaya mahasiswa punya memorable pada mata kuliah kriptografi.
        </div>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2025 ChatCrypto | Dibuat oleh Bibil & Naya
  </footer>
</body>
</html>
