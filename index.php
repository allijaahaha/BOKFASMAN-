<?php
require_once 'fasilitas.php';
require_once 'booking.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Fasilitas Sekolah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>📋 Daftar Fasilitas Sekolah</h1>

<?php if (isset($_GET['success'])): ?>
    <p style="color:green;">✅ Booking berhasil disimpan!</p>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'bentrok'): ?>
    <p style="color:red;">❌ Waktu bentrok, pilih jam lain!</p>
<?php elseif (isset($_GET['error'])): ?>
    <p style="color:red;">⚠️ Terjadi kesalahan, coba lagi!</p>
<?php endif; ?>


    <ul>
    <?php foreach ($fasilitas as $f): ?>
        <?php
        // Tentukan ikon berdasarkan nama fasilitas
        $nama = strtolower($f['nama']);
        if (strpos($nama, 'mulmed') !== false) {
            $ikon = '🏢'; // gedung
        } elseif (strpos($nama, 'auditorium') !== false) {
            $ikon = '🏛️'; // gedung lain
        } elseif (strpos($nama, 'gazebo') !== false) {
            $ikon = '🛖'; // gazebo
        } else {
            $ikon = '⚙️'; // default
        }
        ?>
        <li data-icon="<?= $ikon ?>">
            <strong><?= htmlspecialchars($f['nama']); ?></strong><br>
            Lokasi: <?= htmlspecialchars($f['lokasi']); ?><br>
            <a href="booking_form.php?fasilitas=<?= urlencode($f['nama']); ?>">Booking</a>
        </li>
    <?php endforeach; ?>
</ul>
</body>
</html>
