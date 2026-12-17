<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");
$res = $mysqli->query("SHOW TABLES LIKE 'spk_%'");
while ($row = $res->fetch_row()) {
    echo $row[0] . "\n";
}
$mysqli->close();
