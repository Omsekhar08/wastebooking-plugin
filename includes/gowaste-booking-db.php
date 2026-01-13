<?php
    /**
    * GoWaste Booking - Database Setup
    * Creates and manages database tables
    */

    if (!defined('ABSPATH')) {
    exit;
    }

    class GoWaste_Booking_DB {

    /**
    * Create database tables on plugin activation
    */
    public static function create_tables() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    // Services Table (Parent: e.g., Wheelie Bin, Skip Bin, Front-Load)
    $services_table = $wpdb->prefix . 'gowaste_services';
    $services_sql = "CREATE TABLE IF NOT EXISTS $services_table (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image_url VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY is_active (is_active)
    ) $charset_collate;";

    // Categories Table (Child of Service: e.g., Small, Large, XL for each service)
    $categories_table = $wpdb->prefix . 'gowaste_categories';
    $categories_sql = "CREATE TABLE IF NOT EXISTS $categories_table (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    service_id BIGINT(20) UNSIGNED NOT NULL,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES $services_table(id) ON DELETE CASCADE,
    UNIQUE KEY unique_service_category (service_id, category_name),
    KEY is_active (is_active)
    ) $charset_collate;";

    // Sizes Table (Child of Category: e.g., 3m³, 7.5m³, 9m³ with pricing)
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';
    $sizes_sql = "CREATE TABLE IF NOT EXISTS $sizes_table (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    category_id BIGINT(20) UNSIGNED NOT NULL,
    service_id BIGINT(20) UNSIGNED NOT NULL,
    size_name VARCHAR(100) NOT NULL,
    size_description TEXT,
    image_url VARCHAR(255),
    base_price DECIMAL(10,2) NOT NULL,
    weight_limit INT COMMENT 'in kg',
    excess_charge_per_kg DECIMAL(10,2),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES $categories_table(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES $services_table(id) ON DELETE CASCADE,
    UNIQUE KEY unique_size (category_id, size_name),
    KEY is_active (is_active)
    ) $charset_collate;";

    // Bookings Table
    $bookings_table = $wpdb->prefix . 'gowaste_bookings';
    $bookings_sql = "CREATE TABLE IF NOT EXISTS $bookings_table (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT(20) UNSIGNED NOT NULL,
    service_id BIGINT(20) UNSIGNED,
    category_id BIGINT(20) UNSIGNED,
    size_id BIGINT(20) UNSIGNED,
    address VARCHAR(255) NOT NULL,
    drop_off_date DATETIME NOT NULL,
    pickup_date DATETIME NOT NULL,
    hire_days INT DEFAULT 4,
    payment_status VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, completed, failed',
    booking_status VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, confirmed, completed, cancelled',
    total_price DECIMAL(10,2) NOT NULL,
    special_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY customer_id (customer_id),
    KEY service_id (service_id),
    KEY booking_status (booking_status),
    KEY created_at (created_at)
    ) $charset_collate;";

    // Customers Table
    $customers_table = $wpdb->prefix . 'gowaste_customers';
    $customers_sql = "CREATE TABLE IF NOT EXISTS $customers_table (
    id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT(20) UNSIGNED,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(255),
    city VARCHAR(100),
    postcode VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY user_id (user_id)

    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($services_sql);
    dbDelta($categories_sql);
    dbDelta($sizes_sql);
    dbDelta($bookings_sql);
    dbDelta($customers_sql);
    }


    public static function insert_default_services() {
        global $wpdb;

        foreach ($default_services as $name) {
            $existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM $services_table WHERE service_name = %s", $name));
                if (!$existing) {
                $wpdb->insert($services_table, array(
                'service_name' => $name,
                'description' => '',
                'is_active' => 1,
                ));
                }
            }
        }

        /**
        * Drop tables on plugin deactivation
        */
        public static function drop_tables() {
            global $wpdb;
                $wpdb->query("DROP TABLE IF EXISTS " . $wpdb->prefix . "gowaste_bookings");
                $wpdb->query("DROP TABLE IF EXISTS " . $wpdb->prefix . "gowaste_customers");
                $wpdb->query("DROP TABLE IF EXISTS " . $wpdb->prefix . "gowaste_services");
            }
    }
?>
