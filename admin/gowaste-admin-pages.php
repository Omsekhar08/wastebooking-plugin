<?php
/**
 * GoWaste Booking - Admin Menu and Pages
 * Creates admin pages for managing bookings
 */

if (!defined('ABSPATH')) {
    exit;
}

class GoWaste_Booking_Admin {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('admin_init', array($this, 'handle_admin_actions'));
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            'GoWaste Bookings',
            'GoWaste Bookings',
            'manage_options',
            'gowaste_bookings',
            array($this, 'bookings_page'),
            'dashicons-calendar-alt',
            20
        );

        add_submenu_page(
            'gowaste_bookings',
            'All Bookings',
            'All Bookings',
            'manage_options',
            'gowaste_bookings'
        );
        add_submenu_page(
            'gowaste_bookings',
            'Add New Booking',
            'Add New Booking',
            'manage_options',
            'gowaste_new_booking',
            array($this, 'new_booking_page')
        );

        add_submenu_page(
            'gowaste_bookings',
            'Customers',
            'Customers',
            'manage_options',
            'gowaste_customers',
            array($this, 'customers_page')
        );
        add_submenu_page(
            'gowaste_bookings',
            'Reports',
            'Reports',
            'manage_options',
            'gowaste_reports',
            array($this, 'reports_page')
        );
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'gowaste') !== false) {
            wp_enqueue_style('gowaste-admin-style', GOWASTE_BOOKING_URL . 'asstes/admin.css');
            wp_enqueue_script('gowaste-admin-script', GOWASTE_BOOKING_URL . 'asstes/admin.js', array('jquery'), '1.0', true);
        }
    }

    /**
     * Handle admin actions
     */
    public function handle_admin_actions() {
        if (!isset($_POST['gowaste_action'])) {
            return;
        }

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        // Require a valid nonce for admin POST actions
       if (!isset($_POST['_wpnonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'gowaste_services')
        ) {
            wp_die('Security check failed');
        }

        // Sanitize incoming action
        $action = sanitize_text_field(wp_unslash($_POST['gowaste_action'] ?? ''));

        if ($action === 'update_booking_status') {
            $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
            $status = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : '';
            GoWaste_Booking_Queries::update_booking_status($booking_id, $status);
            wp_safe_redirect(admin_url('admin.php?page=gowaste_bookings&status_updated=1'));
            exit;
        }

        if ($action === 'delete_booking') {
            $booking_id = intval($_POST['booking_id']);
            GoWaste_Booking_Queries::delete_booking($booking_id);
            wp_safe_redirect(admin_url('admin.php?page=gowaste_bookings&deleted=1'));
            exit;
        }

        if ($action === 'save_service') {
            $this->save_service_pricing();
            wp_safe_redirect(admin_url('admin.php?page=gowaste_services&saved=1'));
            exit;
        }
    }

    /**
     * Bookings listing page
     */
    public function bookings_page() {
        if (isset($_GET['booking_id'])) {
            $this->booking_detail_page(intval($_GET['booking_id']));
            return;
        }

        $bookings = GoWaste_Booking_Queries::get_all_bookings();
        $status_counts = GoWaste_Booking_Queries::count_bookings_by_status();

        ?>
        <div class="wrap">
            <h1>GoWaste Bookings Management</h1>

            <div class="gowaste-stats">
                <?php foreach ($status_counts as $status) : ?>
                    <div class="stat-box">
                        <div class="stat-count"><?php echo esc_html($status->count); ?></div>
                        <div class="stat-label"><?php echo esc_html(ucfirst($status->booking_status)); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer ID</th>
                        <th>Service ID</th>
                        <th>Category ID</th>
                        <th>Size ID</th>
                        <th>Address</th>
                        <th>Drop Off</th>
                        <th>Pick Up</th>
                        <th>Hire Days</th>
                        <th>Total Price</th>
                        <th>Special Notes</th>
                        <th>Payment Status</th>
                        <th>Booking Status</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking) : ?>
                        <tr>
                            <td>#<?php echo esc_html($booking->id); ?></td>
                            <td><?php echo esc_html($booking->customer_id); ?></td>
                            <td><?php echo esc_html($booking->service_id); ?></td>
                            <td><?php echo esc_html($booking->category_id); ?></td>
                            <td><?php echo esc_html($booking->size_id); ?></td>
                            <td><?php echo esc_html($booking->address); ?></td>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->drop_off_date))); ?></td>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->pickup_date))); ?></td>
                            <td><?php echo esc_html($booking->hire_days); ?></td>
                            <td>£<?php echo esc_html(number_format($booking->total_price, 2)); ?></td>
                            <td><?php echo esc_html($booking->special_notes); ?></td>
                            <td><span class="status-badge status-<?php echo esc_attr($booking->payment_status); ?>"><?php echo esc_html(ucfirst($booking->payment_status)); ?></span></td>
                            <td><span class="status-badge status-<?php echo esc_attr($booking->booking_status); ?>"><?php echo esc_html(ucfirst($booking->booking_status)); ?></span></td>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->created_at))); ?></td>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->updated_at))); ?></td>
                            <td>
                                <a href="<?php echo esc_url(admin_url('admin.php?page=gowaste_bookings&booking_id=' . $booking->id)); ?>" class="button button-small">View</a>
                                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=gowaste_bookings&action=delete&booking_id=' . $booking->id), 'gowaste_delete')); ?>" class="button button-small button-link-delete" onclick="return confirm('Are you sure?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Booking detail page
     */
    public function booking_detail_page($booking_id) {
        $booking = GoWaste_Booking_Queries::get_booking($booking_id);

        if (!$booking) {
            echo '<div class="error"><p>Booking not found.</p></div>';
            return;
        }

        ?>
        <div class="wrap">
            <h1>Booking #<?php echo esc_html($booking->id); ?></h1>

            <div class="gowaste-detail-container">
                <div class="gowaste-detail-main">
                    <h2>Booking Details</h2>
                    <table class="gowaste-detail-table">
                        <tr>
                            <th>Booking ID:</th>
                            <td>#<?php echo esc_html($booking->id); ?></td>
                        </tr>
                        <tr>
                            <th>Customer ID:</th>
                            <td><?php echo esc_html($booking->customer_id); ?></td>
                        </tr>
                        <tr>
                            <th>Service ID:</th>
                            <td><?php echo esc_html($booking->service_id); ?></td>
                        </tr>
                        <tr>
                            <th>Category ID:</th>
                            <td><?php echo esc_html($booking->category_id); ?></td>
                        </tr>
                        <tr>
                            <th>Size ID:</th>
                            <td><?php echo esc_html($booking->size_id); ?></td>
                        </tr>
                        <tr>
                            <th>Address:</th>
                            <td><?php echo esc_html($booking->address); ?></td>
                        </tr>
                        <tr>
                            <th>Drop Off Date:</th>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->drop_off_date))); ?></td>
                        </tr>
                        <tr>
                            <th>Pick Up Date:</th>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->pickup_date))); ?></td>
                        </tr>
                        <tr>
                            <th>Hire Days:</th>
                            <td><?php echo esc_html($booking->hire_days); ?></td>
                        </tr>
                        <tr>
                            <th>Total Price:</th>
                            <td><strong>£<?php echo esc_html(number_format($booking->total_price, 2)); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Special Notes:</th>
                            <td><?php echo esc_html($booking->special_notes); ?></td>
                        </tr>
                        <tr>
                            <th>Booking Status:</th>
                            <td><?php echo esc_html(ucfirst($booking->booking_status)); ?></td>
                        </tr>
                        <tr>
                            <th>Payment Status:</th>
                            <td><?php echo esc_html(ucfirst($booking->payment_status)); ?></td>
                        </tr>
                        <tr>
                            <th>Created:</th>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->created_at))); ?></td>
                        </tr>
                        <tr>
                            <th>Updated:</th>
                            <td><?php echo esc_html(gmdate('d M Y H:i', strtotime($booking->updated_at))); ?></td>
                        </tr>
                    </table>

                    <div class="gowaste-actions">
                        <form method="POST" style="display: inline;">
                            <?php wp_nonce_field('gowaste_services'); ?>
                            <input type="hidden" name="gowaste_action" value="update_booking_status">
                            <input type="hidden" name="booking_id" value="<?php echo esc_attr($booking->id); ?>">
                            <label>Update Booking Status:</label>
                            <select name="status">
                                <option value="pending" <?php selected($booking->booking_status, 'pending'); ?>>Pending</option>
                                <option value="confirmed" <?php selected($booking->booking_status, 'confirmed'); ?>>Confirmed</option>
                                <option value="completed" <?php selected($booking->booking_status, 'completed'); ?>>Completed</option>
                                <option value="cancelled" <?php selected($booking->booking_status, 'cancelled'); ?>>Cancelled</option>
                            </select>
                            <button type="submit" class="button button-primary">Update Status</button>
                        </form>

                        <form method="POST" style="display: inline;">
                            <?php wp_nonce_field('gowaste_services'); ?>
                            <input type="hidden" name="gowaste_action" value="update_booking_status">
                            <input type="hidden" name="booking_id" value="<?php echo esc_attr($booking->id); ?>">
                            <label>Update Payment Status:</label>
                            <select name="status">
                                <option value="pending" <?php selected($booking->payment_status, 'pending'); ?>>Pending</option>
                                <option value="completed" <?php selected($booking->payment_status, 'completed'); ?>>Completed</option>
                                <option value="failed" <?php selected($booking->payment_status, 'failed'); ?>>Failed</option>
                            </select>
                            <button type="submit" class="button button-primary">Update Payment</button>
                        </form>

                        <form method="POST" onsubmit="return confirm('Delete this booking?')">
                            <?php wp_nonce_field('gowaste_services'); ?>
                            <input type="hidden" name="gowaste_action" value="delete_booking">
                            <input type="hidden" name="booking_id" value="<?php echo esc_attr($booking->id); ?>">
                            <button type="submit" class="button button-link-delete">Delete Booking</button>
                        </form>
                    </div>
                </div>
            </div>

            <a href="<?php echo esc_url(admin_url('admin.php?page=gowaste_bookings')); ?>" class="button">Back to Bookings</a>
        </div>
        <?php
    }

    /**
     * New booking page
     */
    public function new_booking_page() {
        ?>
        <div class="wrap">
            <h1>Add New Booking</h1>
            <p>This page allows you to manually create a booking for a customer.</p>

            <?php
            global $wpdb;
            $services = $wpdb->get_results("SELECT id, service_name FROM {$wpdb->prefix}gowaste_services ORDER BY service_name ASC");
            $categories = $wpdb->get_results("SELECT id, category_name FROM {$wpdb->prefix}gowaste_categories ORDER BY category_name ASC");
            $sizes = $wpdb->get_results("SELECT id, size_name FROM {$wpdb->prefix}gowaste_sizes ORDER BY size_name ASC");
            ?>

            <form method="POST" class="gowaste-admin-form">
                <?php wp_nonce_field('gowaste_services'); ?>
                <input type="hidden" name="gowaste_action" value="create_booking">

                <table class="form-table">
                    <tr>
                        <th><label for="customer_id">Customer Name</label></th>
                        <td>
                            <select name="customer_id" id="customer_id" required>
                                <option value="">Select Customer</option>
                                <?php 
                                $customers = $wpdb->get_results("SELECT id, first_name, last_name, address FROM {$wpdb->prefix}gowaste_customers ORDER BY first_name ASC, last_name ASC");
                                foreach ($customers as $customer): ?>
                                    <option value="<?php echo esc_attr($customer->id); ?>" data-address="<?php echo esc_attr($customer->address); ?>">
                                        <?php echo esc_html($customer->first_name . ' ' . $customer->last_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="customer_address">Customer Address</label></th>
                        <td><input type="text" name="customer_address" id="customer_address" required></td>
                    </tr>
                    <tr>
                        <th><label for="service_id">Service</label></th>
                        <td>
                            <select name="service_id" id="service_id" required>
                                <option value="">Select Service</option>
                                <?php foreach ($services as $service): ?>
                                    <option value="<?php echo esc_attr($service->id); ?>"><?php echo esc_html($service->service_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="category_id">Category</label></th>
                        <td>
                            <select name="category_id" id="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo esc_attr($cat->id); ?>"><?php echo esc_html($cat->category_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="size_id">Size</label></th>
                        <td>
                            <select name="size_id" id="size_id" required>
                                <option value="">Select Size</option>
                                <?php foreach ($sizes as $size): ?>
                                    <option value="<?php echo esc_attr($size->id); ?>"><?php echo esc_html($size->size_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="address">Address</label></th>
                        <td><input type="text" name="address" id="address" required></td>
                    </tr>
                    <tr>
                        <th><label for="drop_off_date">Drop Off Date</label></th>
                        <td><input type="datetime-local" name="drop_off_date" id="drop_off_date" required></td>
                    </tr>
                    <tr>
                        <th><label for="pickup_date">Pick Up Date</label></th>
                        <td><input type="datetime-local" name="pickup_date" id="pickup_date" required></td>
                    </tr>
                    <tr>
                        <th><label for="hire_days">Hire Days</label></th>
                        <td><input type="number" name="hire_days" id="hire_days" value="4" min="1" required></td>
                    </tr>
                    <tr>
                        <th><label for="total_price">Total Price</label></th>
                        <td><input type="number" step="0.01" name="total_price" id="total_price" required></td>
                    </tr>
                    <tr>
                        <th><label for="special_notes">Special Notes</label></th>
                        <td><textarea name="special_notes" id="special_notes"></textarea></td>
                    </tr>
                </table>

                <?php submit_button('Create Booking'); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Customers page
     */
    public function customers_page() {
        global $wpdb;
        $customers_table = $wpdb->prefix . 'gowaste_customers';
        // If table doesn't exist yet, return empty array to avoid DB errors
        $customers = array();
        $customers_exist = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $customers_table));
        if ($customers_exist) {
            $customers = $wpdb->get_results("SELECT * FROM $customers_table ORDER BY created_at DESC");
        }

        ?>
        <div class="wrap">
            <h1>Customers</h1>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Postcode</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer) : ?>
                        <tr>
                            <td><?php echo esc_html($customer->id); ?></td>
                            <td><?php echo esc_html($customer->first_name . ' ' . $customer->last_name); ?></td>
                            <td><?php echo esc_html($customer->email); ?></td>
                            <td><?php echo esc_html($customer->phone); ?></td>
                            <td><?php echo esc_html($customer->address); ?></td>
                            <td><?php echo esc_html($customer->city); ?></td>
                            <td><?php echo esc_html($customer->postcode); ?></td>
                            <td><?php echo esc_html(gmdate('d M Y', strtotime($customer->created_at))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
    /**
     * Reports page
     */
    public function reports_page() {
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        $total_bookings = $wpdb->get_var("SELECT COUNT(*) FROM $bookings_table");
        $total_revenue = $wpdb->get_var("SELECT SUM(total_price) FROM $bookings_table WHERE payment_status = 'completed'");
        $pending_payment = $wpdb->get_var("SELECT SUM(total_price) FROM $bookings_table WHERE payment_status = 'pending'");

        ?>
        <div class="wrap">
            <h1>Reports</h1>

            <div class="gowaste-stats">
                <div class="stat-box">
                    <div class="stat-count"><?php echo esc_html($total_bookings); ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-box">
                    <div class="stat-count">£<?php echo number_format($total_revenue ?: 0, 2); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-box">
                    <div class="stat-count">£<?php echo number_format($pending_payment ?: 0, 2); ?></div>
                    <div class="stat-label">Pending Payment</div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Save service pricing
     */
    private function save_service_pricing() {
        // Implementation for saving service pricing
    }
}

new GoWaste_Booking_Admin();
?>
