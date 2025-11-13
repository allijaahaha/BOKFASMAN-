<?php
require_once 'booking.php'; 

$fasilitas = $_POST['fasilitas'] ?? '';
$nama = $_POST['nama'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$waktu_mulai = $_POST['waktu_mulai'] ?? '';
$waktu_selesai = $_POST['waktu_selesai'] ?? '';


if (!$fasilitas || !$nama || !$tanggal || !$waktu_mulai || !$waktu_selesai) {
    header('Location: index.php?error=invalid');
    exit;
}


$bookings = [];
if (file_exists('data_booking.json')) {
    $json = file_get_contents('data_booking.json');
    $bookings = json_decode($json, true) ?? [];
}


$bentrok = false;
foreach ($bookings as $b) {
    if ($b['fasilitas'] === $fasilitas && $b['tanggal'] === $tanggal) {
    
        $mulaiBaru = strtotime($waktu_mulai);
        $selesaiBaru = strtotime($waktu_selesai);
        $mulaiLama = strtotime($b['waktu_mulai']);
        $selesaiLama = strtotime($b['waktu_selesai']);


        if (!($selesaiBaru <= $mulaiLama || $mulaiBaru >= $selesaiLama)) {
            $bentrok = true;
            break;
        }
    }
}

if ($bentrok) {
    header('Location: index.php?error=bentrok');
    exit;
}

$bookings[] = [
    'fasilitas' => $fasilitas,
    'nama' => $nama,
    'tanggal' => $tanggal,
    'waktu_mulai' => $waktu_mulai,
    'waktu_selesai' => $waktu_selesai
];

file_put_contents('data_booking.json', json_encode($bookings, JSON_PRETTY_PRINT));

header('Location: index.php?success=1');
exit;
?>
