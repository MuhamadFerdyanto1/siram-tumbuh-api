<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");

// Insert conflicting data to force branching on anggaran and luas_lahan
$queries = [
    // If Perawatan = Jarang, Lokasi = Indoor -> usually result_a (Taman Kering Mini Indoor)
    // But what if Anggaran = Premium? We make it result_b (Taman Tropis Teduh)
    "INSERT INTO spk_dataset (lokasi, cahaya, perawatan, luas_lahan, anggaran, fungsi, result_id, created_at, updated_at) VALUES ('Indoor', 'Teduh', 'Jarang', 'Luas', 'Premium', 'Estetika Visual', 'result_b', NOW(), NOW())",
    
    // If Perawatan = Sering, Fungsi = Area Bermain -> usually result_d (Taman Minimalis Hijau)
    // But what if Luas = Sempit? We make it result_a (Taman Kering Mini Indoor)
    "INSERT INTO spk_dataset (lokasi, cahaya, perawatan, luas_lahan, anggaran, fungsi, result_id, created_at, updated_at) VALUES ('Outdoor', 'Panas', 'Sering', 'Sempit', 'Ekonomis', 'Area Bermain', 'result_a', NOW(), NOW())",
    
    // Let's force it to ask about cahaya as well
    "INSERT INTO spk_dataset (lokasi, cahaya, perawatan, luas_lahan, anggaran, fungsi, result_id, created_at, updated_at) VALUES ('Outdoor', 'Teduh', 'Sering', 'Sedang', 'Menengah', 'Area Bersantai Keluarga', 'result_c', NOW(), NOW())"
];

foreach ($queries as $q) {
    $mysqli->query($q);
}

$mysqli->close();
echo "Extra dataset injected.";
