<?php
require_once('wp-load.php');
global $wpdb;

$tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
echo "Tables found: " . count($tables) . "\n";
foreach($tables as $table) {
    echo "- " . $table[0] . "\n";
}

$siteurl = $wpdb->get_var("SELECT option_value FROM $wpdb->options WHERE option_name = 'siteurl'");
echo "Site URL: " . $siteurl . "\n";

$users = $wpdb->get_var("SELECT count(*) FROM $wpdb->users");
echo "User count: " . $users . "\n";
?>
