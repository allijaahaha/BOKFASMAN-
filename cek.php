<?php

function cekBentrok($booking_list, $id_fasilitas, $tanggal, $mulai, $selesai) {
    foreach ($booking_list as $b) {
        if ($b['id_fasilitas'] == $id_fasilitas && $b['tanggal'] == $tanggal) {
            if (
                ($mulai >= $b['mulai'] && $mulai < $b['selesai']) ||
                ($selesai > $b['mulai'] && $selesai <= $b['selesai'])
            ) {
                return true;
            }
        }
    }
    return false;
}
?>
