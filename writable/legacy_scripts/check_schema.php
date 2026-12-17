<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");
$result = $mysqli->query("DESCRIBE spk_dataset");
while($row = $result->fetch_assoc()) {
    print_r($row);
}
$mysqli->close();
