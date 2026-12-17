<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "siram_tumbuh");
$mysqli->query("SET FOREIGN_KEY_CHECKS=0");
$mysqli->query("DROP TABLE IF EXISTS spk_recipes");
$mysqli->query("DROP TABLE IF EXISTS spk_options");
$mysqli->query("DROP TABLE IF EXISTS spk_dataset");
$mysqli->query("DROP TABLE IF EXISTS spk_nodes");
$mysqli->query("DROP TABLE IF EXISTS spk_results");
$mysqli->query("SET FOREIGN_KEY_CHECKS=1");
$mysqli->close();
