<?php
/**
 * GoWaste Booking - User/Customer Functions
 * Frontend customer functions and display utilities
 */

if (!defined('ABSPATH')) {
    exit;
}

class GoWaste_Booking_User {

    public function __construct() {
        add_shortcode('gowaste_my_bookings', array($this, 'my_bookings_shortcode'));
        add_action('wp_ajax_gowaste_cancel_booking', array($this, 'ajax_cancel_booking'));
    }

    /**
     * My Bookings shortcode
     */
    public function my_bookings_shortcode() {
        if (!is_user_logged_in()) {
            return '<p>Please log in to view your bookings.</p>';
        }

        ob_start();
        ?>
        <div class="gowaste-my-bookings">
            <h2>My Bookings</h2>
            <?php
            global $wpdb;
            $bookings_table = $wpdb->prefix . 'gowaste_bookings';
            $customers_table = $wpdb->prefix . 'gowaste_customers';
            
            $user_id = get_current_user_id();
            $customers = $wpdb->get_results($wpdb->prepare(
                "SELECT id FROM $customers_table WHERE user_id = %d",
                $user_id
            ));

            if (empty($customers)) {
                echo '<p>You have no bookings yet.</p>';
            } else {
                foreach ($customers as $customer) {
                    $bookings = GoWaste_Booking_Queries::get_customer_bookings($customer->id);
                    
                    if (empty($bookings)) {
                        echo '<p>You have no bookings yet.</p>';
                        continue;
                    }
                    ?>
                    <table class="gowaste-bookings-table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Service</th>
                                <th>Drop Off</th>
                                <th>Pick Up</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking) : ?>
                                <tr>
                                    <td>#<?php echo esc_html($booking->id); ?></td>
                                    <td><?php echo esc_html(ucfirst($booking->bin_type) . ' ' . $booking->skip_size); ?></td>
                                    <td><?php echo esc_html(gmdate('d M Y', strtotime($booking->drop_off_date))); ?></td>
                                    <td><?php echo esc_html(gmdate('d M Y', strtotime($booking->pickup_date))); ?></td>
                                    <td>£<?php echo esc_html(number_format($booking->total_price, 2)); ?></td>
                                    <td>
                                        <span class="booking-status <?php echo esc_attr($booking->booking_status); ?>">
                                            <?php echo esc_html(ucfirst($booking->booking_status)); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn-view-booking" data-booking="<?php echo esc_attr($booking->id); ?>">View</a>
                                        <?php if ($booking->booking_status === 'pending') : ?>
                                            <a href="#" class="btn-cancel-booking" data-booking="<?php echo esc_attr($booking->id); ?>" onclick="return confirm('Cancel this booking?');">Cancel</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php
                }
            }
            ?>
        </div>

        <style>
            .gowaste-my-bookings {
                padding: 20px;
                background: #f5f5f5;
                border-radius: 5px;
            }

            .gowaste-bookings-table {
                width: 100%;
                border-collapse: collapse;
                background: white;
                margin-top: 20px;
            }

            .gowaste-bookings-table th,
            .gowaste-bookings-table td {
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            .gowaste-bookings-table th {
                background: #333;
                color: white;
                font-weight: bold;
            }

            .gowaste-bookings-table tr:hover {
                background: #f9f9f9;
            }

            .booking-status {
                padding: 5px 10px;
                border-radius: 3px;
                font-size: 12px;
                font-weight: bold;
            }

            .booking-status.pending {
                background: #fff3cd;
                color: #856404;
            }

            .booking-status.confirmed {
                background: #d1ecf1;
                color: #0c5460;
            }

            .booking-status.completed {
                background: #d4edda;
                color: #155724;
            }

            .booking-status.cancelled {
                background: #f8d7da;
                color: #721c24;
            }

            .btn-view-booking,
            .btn-cancel-booking {
                padding: 5px 10px;
                margin-right: 5px;
                background: #0073aa;
                color: white;
                text-decoration: none;
                border-radius: 3px;
                font-size: 12px;
                cursor: pointer;
                border: none;
                display: inline-block;
            }

            .btn-cancel-booking {
                background: #dc3545;
            }

            .btn-view-booking:hover,
            .btn-cancel-booking:hover {
                opacity: 0.8;
            }
        </style>
        <?php
        return ob_get_clean();
    }

    /**
     * AJAX cancel booking
     */
    public function ajax_cancel_booking() {
        check_ajax_referer('gowaste_nonce', 'nonce');

        $booking_id = intval($_POST['booking_id']);
        
        // Verify the booking belongs to the current user
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';
        $customers_table = $wpdb->prefix . 'gowaste_customers';

        $booking = $wpdb->get_row($wpdb->prepare(
            "SELECT b.* FROM $bookings_table b 
             INNER JOIN $customers_table c ON b.customer_id = c.id 
             WHERE b.id = %d AND c.user_id = %d",
            $booking_id,
            get_current_user_id()
        ));

        if (!$booking) {
            wp_send_json_error(array('message' => 'Booking not found'));
            return;
        }

        GoWaste_Booking_Queries::update_booking_status($booking_id, 'cancelled');
        wp_send_json_success(array('message' => 'Booking cancelled successfully'));
    }
}

new GoWaste_Booking_User();
?>
