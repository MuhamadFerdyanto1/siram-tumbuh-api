<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// 1. Create spk_criteria
$queryCriteria = "CREATE TABLE IF NOT EXISTS spk_criteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('benefit', 'cost') NOT NULL,
    weight FLOAT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";
$mysqli->query($queryCriteria);

// 2. Create spk_theme_scores
$queryScores = "CREATE TABLE IF NOT EXISTS spk_theme_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    theme_id VARCHAR(50) NOT NULL,
    criteria_id INT NOT NULL,
    score FLOAT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (theme_id) REFERENCES spk_results(id) ON DELETE CASCADE,
    FOREIGN KEY (criteria_id) REFERENCES spk_criteria(id) ON DELETE CASCADE
)";
$mysqli->query($queryScores);

// Clear old criteria and scores
$mysqli->query("SET FOREIGN_KEY_CHECKS = 0");
$mysqli->query("TRUNCATE TABLE spk_theme_scores");
$mysqli->query("TRUNCATE TABLE spk_criteria");
$mysqli->query("SET FOREIGN_KEY_CHECKS = 1");

// Insert Criteria (Weights sum to 100)
// We use 1-5 scale for everything
$mysqli->query("INSERT INTO spk_criteria (id, name, type, weight) VALUES 
    (1, 'Cahaya (1:Teduh - 5:Panas)', 'benefit', 20),
    (2, 'Waktu Perawatan (1:Jarang - 5:Sering)', 'cost', 25),
    (3, 'Anggaran (1:Ekonomis - 5:Premium)', 'cost', 35),
    (4, 'Luas Lahan (1:Sempit - 5:Luas)', 'benefit', 20)
");

// Insert Theme Scores (Mapping to existing spk_results)
// Let's see what themes exist... Assuming result_a, result_b, result_c, result_d
$themes = $mysqli->query("SELECT id FROM spk_results")->fetch_all(MYSQLI_ASSOC);

// Dummy logic for theme scores (1-5)
foreach ($themes as $theme) {
    $tId = $theme['id'];
    // Default randomish scores that make sense for themes
    // Let's hardcode some if they match known IDs
    $cahaya = 3; $perawatan = 3; $anggaran = 3; $luas = 3;
    
    if ($tId === 'result_a') { // Taman Kering Mini Indoor
        $cahaya = 1; $perawatan = 1; $anggaran = 2; $luas = 1;
    } elseif ($tId === 'result_b') { // Taman Tropis Teduh
        $cahaya = 2; $perawatan = 4; $anggaran = 5; $luas = 4;
    } elseif ($tId === 'result_c') { // Taman Minimalis Produktif / Sayuran
        $cahaya = 5; $perawatan = 5; $anggaran = 3; $luas = 3;
    } elseif ($tId === 'result_d') { // Taman Minimalis Hijau / Rumput
        $cahaya = 4; $perawatan = 3; $anggaran = 3; $luas = 4;
    }

    $mysqli->query("INSERT INTO spk_theme_scores (theme_id, criteria_id, score) VALUES ('$tId', 1, $cahaya)");
    $mysqli->query("INSERT INTO spk_theme_scores (theme_id, criteria_id, score) VALUES ('$tId', 2, $perawatan)");
    $mysqli->query("INSERT INTO spk_theme_scores (theme_id, criteria_id, score) VALUES ('$tId', 3, $anggaran)");
    $mysqli->query("INSERT INTO spk_theme_scores (theme_id, criteria_id, score) VALUES ('$tId', 4, $luas)");
}

echo "SAW Tables created and data injected successfully.\n";
$mysqli->close();
?>
