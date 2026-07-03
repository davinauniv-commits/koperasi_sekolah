<?php
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>