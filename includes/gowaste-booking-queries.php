<?php
/**
 * GoWaste Booking - Database Queries
 * All database operations for bookings
 */

if (!defined('ABSPATH')) {
    exit;
}

class GoWaste_Booking_Queries {

    /**
     * Create or update customer
     */
    public static function save_customer($customer_data) {
        global $wpdb;
        $customers_table = $wpdb->prefix . 'gowaste_customers';

        $data = array(
            'first_name' => sanitize_text_field($customer_data['first_name']),
            'last_name' => sanitize_text_field($customer_data['last_name']),
            'email' => sanitize_email($customer_data['email']),
            'phone' => sanitize_text_field($customer_data['phone']),
            'address' => sanitize_text_field($customer_data['address']),
            'city' => sanitize_text_field($customer_data['city'] ?? ''),
            'postcode' => sanitize_text_field($customer_data['postcode'] ?? ''),
            'user_id' => get_current_user_id(),
        );

        // Check if customer exists
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $customers_table WHERE email = %s",
            $data['email']
        ));

        if ($existing) {
            $wpdb->update($customers_table, $data, array('id' => $existing->id));
            return $existing->id;
        } else {
            $wpdb->insert($customers_table, $data);
            return $wpdb->insert_id;
        }
    }

    /**
     * Create booking
     */
    public static function create_booking($booking_data) {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        // Calculate price
        $price = self::calculate_booking_price(
            $booking_data['bin_type'],
            $booking_data['skip_size'],
            $booking_data['waste_type'],
            $booking_data['drop_off_date'],
            $booking_data['pickup_date']
        );

        $data = array(
            'customer_id' => intval($booking_data['customer_id']),
            'address' => sanitize_text_field($booking_data['address']),
            'bin_type' => sanitize_text_field($booking_data['bin_type']),
            'skip_size' => sanitize_text_field($booking_data['skip_size']),
            'waste_type' => sanitize_text_field($booking_data['waste_type']),
            'drop_off_date' => sanitize_text_field($booking_data['drop_off_date']),
            'pickup_date' => sanitize_text_field($booking_data['pickup_date']),
            'total_price' => $price,
            'special_notes' => sanitize_textarea_field($booking_data['special_notes'] ?? ''),
            'payment_status' => 'pending',
            'booking_status' => 'pending',
        );

        $wpdb->insert($bookings_table, $data, array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%s', '%s'));
        return $wpdb->insert_id;
    }

    /**
     * Get booking by ID
     */
    public static function get_booking($booking_id) {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $bookings_table WHERE id = %d",
            intval($booking_id)
        ));
    }

    /**
     * Get all bookings with filters
     */
    public static function get_all_bookings($filters = array(), $limit = 20, $offset = 0) {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';
        $customers_table = $wpdb->prefix . 'gowaste_customers';

        // If customers table does not exist yet (plugin not activated), avoid JOIN to prevent SQL errors
        $customers_exist = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $customers_table));
        if ($customers_exist) {
            $query = "SELECT b.*, c.first_name, c.last_name, c.email, c.phone FROM $bookings_table b 
                      LEFT JOIN $customers_table c ON b.customer_id = c.id WHERE 1=1";
        } else {
            $query = "SELECT b.* FROM $bookings_table b WHERE 1=1";
        }

        $params = array();

        if (!empty($filters['booking_status'])) {
            $query .= " AND b.booking_status = %s";
            $params[] = $filters['booking_status'];
        }

        if (!empty($filters['payment_status'])) {
            $query .= " AND b.payment_status = %s";
            $params[] = $filters['payment_status'];
        }

        if (!empty($filters['customer_id'])) {
            $query .= " AND b.customer_id = %d";
            $params[] = $filters['customer_id'];
        }

        $query .= " ORDER BY b.created_at DESC LIMIT %d OFFSET %d";
        $params[] = $limit;
        $params[] = $offset;
        return $wpdb->get_results($wpdb->prepare($query, ...$params)); 
    }

    /**
     * Update booking status
     */
    public static function update_booking_status($booking_id, $status, $type = 'booking') {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        $field = ($type === 'booking') ? 'booking_status' : 'payment_status';

        $wpdb->update(
            $bookings_table,
            array($field => sanitize_text_field($status)),
            array('id' => intval($booking_id))
        );

        return true;
    }

    /**
     * Calculate booking price
     */
    public static function calculate_booking_price($bin_type, $skip_size, $waste_type, $drop_off_date, $pickup_date) {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';

        // Get service
        $service = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $services_table WHERE bin_type = %s AND skip_size = %s AND waste_type = %s",
            $bin_type,
            $skip_size,
            $waste_type
        ));

        if (!$service) {
            return 0;
        }

        // Calculate days
        $drop_off = new DateTime($drop_off_date);
        $pickup = new DateTime($pickup_date);
        $days = $pickup->diff($drop_off)->days;

        // Calculate price: base + (days * price_per_day)
        $total = $service->base_price + ($days * $service->price_per_day);

        return round($total, 2);
    }

    /**
     * Get customer bookings
     */
    public static function get_customer_bookings($customer_id) {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $bookings_table WHERE customer_id = %d ORDER BY created_at DESC",
            intval($customer_id)
        ));
    }

    /**
     * Get service pricing
     */
    public static function get_service_price($bin_type, $skip_size, $waste_type) {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';

        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $services_table WHERE bin_type = %s AND skip_size = %s AND waste_type = %s",
            $bin_type,
            $skip_size,
            $waste_type
        ));
    }

    /**
     * Count bookings with status
     */
    public static function count_bookings_by_status() {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        return $wpdb->get_results("
            SELECT booking_status, COUNT(*) as count 
            FROM $bookings_table 
            GROUP BY booking_status
        ");
    }

    /**
     * Delete booking
     */
    public static function delete_booking($booking_id) {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        return $wpdb->delete($bookings_table, array('id' => intval($booking_id)));
    }
}
?>
