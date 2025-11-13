<?php

if (!file_exists('data_booking.json')) {
    file_put_contents('data_booking.json', json_encode([]));
}

$bookings = json_decode(file_get_contents('data_booking.json'), true);
?>
