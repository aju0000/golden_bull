<?php
$conn = new mysqli('localhost', 'root', '', 'golden_bull');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$tables = ['wp_options', 'wp_users', 'wp_posts'];
foreach ($tables as $table) {
    $result = $conn->query("SELECT count(*) as cnt FROM $table");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "Table $table exists and has " . $row['cnt'] . " rows.\n";
    } else {
        echo "Table $table error: " . $conn->error . "\n";
    }
}

$conn->close();
?>
