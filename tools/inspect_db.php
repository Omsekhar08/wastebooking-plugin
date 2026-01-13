<?php
if (!defined('ABSPATH')) {
    exit; // prevent direct access
}
require_once __DIR__ . '/../../../../wp-load.php';
global $wpdb;
$tables = ['services' => $wpdb->prefix . 'gowaste_services', 'categories' => $wpdb->prefix . 'gowaste_categories', 'sizes' => $wpdb->prefix . 'gowaste_sizes'];
foreach ($tables as $k => $table) {
    echo "\n--- " . esc_html($table) . " ---\n";
    $rows = $wpdb->get_results($wpdb->prepare("DESCRIBE %s", $table));
    if (!$rows) {
        echo esc_html($wpdb->last_error);
        continue;
    }
    foreach ($rows as $row) {
        echo esc_html($row->Field) . " \t " . esc_html($row->Type) . "\n";
    }
}
?>