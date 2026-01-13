<?php
// Run this script to check if image_url column exists in gowaste_sizes table
require_once('../../../wp-load.php');
global $wpdb;
$table = $wpdb->prefix . 'gowaste_sizes';
$column = $wpdb->get_results("SHOW COLUMNS FROM $table LIKE 'image_url'");
if (empty($column)) {
    echo "NO: image_url column does NOT exist in $table.\n";
} else {
    echo "YES: image_url column exists in $table.\n";
}
