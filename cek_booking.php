<?php

require_once 'fasilitas.php';
require_once 'booking.php';
require_once 'cek.php';

$id_fasilitas = $_POST['id_fasilitas'];
$nama = trim($_POST['nama']);
$tanggal = $_POST['tanggal'];
$mulai = $_POST['mulai'];
$selesai = $_POST['selesai'];

if (cekBentrok($booking_list, $id_fasilitas, $tanggal, $mulai, $selesai)) {
    header("Location: index.php?error=1");
    exit;
}


$booking_baru = [
    "id_fasilitas" => $id_fasilitas,
    "nama_peminjam" => $nama,
    "tanggal" => $tanggal,
    "mulai" => $mulai,
    "selesai" => $selesai,
];

$booking_list[] = $booking_baru;


$file_content = "<?php\n\$booking_list = " . var_export($booking_list, true) . ";\n?>";
file_put_contents('booking.php', $file_content);

header("Location: index.php?success=1");
exit;
?>
