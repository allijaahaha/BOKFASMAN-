<?php
$fasilitas = $_GET['fasilitas'] ?? 'Tidak diketahui';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Booking - <?= htmlspecialchars($fasilitas) ?></title>
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: radial-gradient(circle at top, #001F3F, #0a0a1a);
      color: #e0e0e0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(0, 150, 255, 0.4);
      border-radius: 20px;
      padding: 40px;
      width: 90%;
      max-width: 420px;
      box-shadow: 0 0 25px rgba(0, 180, 255, 0.3);
      backdrop-filter: blur(15px);
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    h2 {
      color: #00bfff;
      margin-bottom: 25px;
      text-shadow: 0 0 8px rgba(0, 191, 255, 0.8);
    }

    label {
      display: block;
      text-align: left;
      font-size: 14px;
      margin-bottom: 5px;
      color: #aad4ff;
    }

    input {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid rgba(0, 191, 255, 0.5);
      background: rgba(255, 255, 255, 0.08);
      color: #fff;
      margin-bottom: 18px;
      outline: none;
      transition: 0.3s;
    }

    input:focus {
      border-color: #00bfff;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.5);
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(90deg, #0077ff, #00bfff);
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      letter-spacing: 1px;
    }

    button:hover {
      background: linear-gradient(90deg, #00bfff, #0077ff);
      transform: translateY(-2px);
      box-shadow: 0 0 15px rgba(0, 191, 255, 0.6);
    }

    a {
      display: inline-block;
      margin-top: 20px;
      color: #66ccff;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    a:hover {
      color: #00bfff;
      text-shadow: 0 0 8px rgba(0, 191, 255, 0.6);
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(15px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Booking: <?= htmlspecialchars($fasilitas) ?></h2>

    <form action="proses_booking.php" method="POST">
      <input type="hidden" name="fasilitas" value="<?= htmlspecialchars($fasilitas) ?>">

      <label>Nama Peminjam:</label>
      <input type="text" name="nama" required>

      <label>Tanggal Booking:</label>
      <input type="date" name="tanggal" required>

      <label>Waktu Mulai:</label>
      <input type="time" name="waktu_mulai" required>

      <label>Waktu Selesai:</label>
      <input type="time" name="waktu_selesai" required>

      <button type="submit">Kirim Booking</button>
    </form>

    <a href="index.php">← Kembali ke daftar fasilitas</a>
  </div>
</body>
</html>
