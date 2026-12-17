<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'siram_tumbuh');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT id, rabItems, survey, timeline FROM projects");
while($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $rabItems = $row['rabItems'];
    $survey = $row['survey'];
    $timeline = $row['timeline'];

    $updates = [];

    // Check if double encoded string e.g. "[{...}]"
    if (is_string($rabItems) && substr($rabItems, 0, 1) === '"' && substr($rabItems, -1) === '"') {
        $decoded = json_decode($rabItems);
        if (is_string($decoded)) {
            $updates[] = "rabItems = '" . $conn->real_escape_string($decoded) . "'";
        }
    }
    
    if (is_string($survey) && substr($survey, 0, 1) === '"' && substr($survey, -1) === '"') {
        $decoded = json_decode($survey);
        if (is_string($decoded)) {
            $updates[] = "survey = '" . $conn->real_escape_string($decoded) . "'";
        }
    }

    if (!empty($updates)) {
        $sql = "UPDATE projects SET " . implode(', ', $updates) . " WHERE id = " . $id;
        $conn->query($sql);
        echo "Fixed project ID: $id\n";
    }
}
$conn->close();
echo "Database fix complete.\n";
