<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");
$res = $mysqli->query("DESCRIBE catalogs");
while($row = $res->fetch_assoc()) print_r($row);
$res2 = $mysqli->query("SELECT * FROM catalogs");
while($row = $res2->fetch_assoc()) print_r($row);
