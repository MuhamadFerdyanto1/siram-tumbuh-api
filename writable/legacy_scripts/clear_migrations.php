<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");
$mysqli->query("DELETE FROM migrations WHERE class IN ('App\\\\Database\\\\Migrations\\\\SpkTables', 'App\\\\Database\\\\Migrations\\\\SpkDatasetTables')");
$mysqli->close();
echo "Migration history cleared for SPK tables.\n";
