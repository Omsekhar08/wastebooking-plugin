<?php
// Run this script ONCE to add the image_url column to wp_gowaste_categories if missing.
// Place this file in your plugin directory and access it via browser or CLI.

require_once('../../../wp-load.php');
global $wpdb;
$table = $wpdb->prefix . 'gowaste_categories';
$column = $wpdb->get_results("SHOW COLUMNS FROM $table LIKE 'image_url'");
if (empty($column)) {
    $wpdb->query("ALTER TABLE $table ADD COLUMN image_url VARCHAR(255) DEFAULT NULL");
    echo "image_url column added to $table.";
} else {
    echo "image_url column already exists in $table.";
}
