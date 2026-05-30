<?php
$conn = new mysqli('localhost', 'root', '', 'golden_bull');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "Tables found:\n";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "\n";
    }
} else {
    echo "Error showing tables: " . $conn->error;
}

$result = $conn->query("SELECT option_value FROM wp_options WHERE option_name = 'siteurl'");
if ($result && $row = $result->fetch_assoc()) {
    echo "Site URL: " . $row['option_value'] . "\n";
} else {
    echo "Site URL not found in wp_options\n";
    if ($conn->error) echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
