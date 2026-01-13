<?php
/**
 * GoWaste Booking - Dynamic Booking Form Shortcode
 * Creates booking form with dynamic services, categories, and sizes
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('GoWaste_Booking_Shortcode')) {
class GoWaste_Booking_Shortcode {

    public function __construct() {
        add_shortcode('gowaste_booking_form', array($this, 'render_booking_form'));
        add_action('wp_ajax_gowaste_calculate_price', array($this, 'ajax_calculate_price'));
        add_action('wp_ajax_nopriv_gowaste_calculate_price', array($this, 'ajax_calculate_price'));
        add_action('wp_ajax_gowaste_submit_booking', array($this, 'ajax_submit_booking'));
        add_action('wp_ajax_nopriv_gowaste_submit_booking', array($this, 'ajax_submit_booking'));
        add_action('wp_ajax_gowaste_get_categories', array($this, 'ajax_get_categories'));
        add_action('wp_ajax_nopriv_gowaste_get_categories', array($this, 'ajax_get_categories'));
        add_action('wp_ajax_gowaste_get_sizes', array($this, 'ajax_get_sizes'));
        add_action('wp_ajax_nopriv_gowaste_get_sizes', array($this, 'ajax_get_sizes'));
    }

    /**
    * Render dynamic booking form
    */

    public function render_booking_form() {
        wp_enqueue_style('gowaste-booking-style', defined('GOWASTE_BOOKING_URL') ? GOWASTE_BOOKING_URL . 'asstes/css/booking-form.css' : plugins_url('asstes/css/booking-form.css', __FILE__));
        wp_enqueue_script('jquery');
        wp_enqueue_script('gowaste-booking-dynamic', GOWASTE_BOOKING_URL . 'asstes/js/booking-form-dynamic.js', array('jquery'), '1.0', true);
        
        // Get all services
        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-helpers.php';
        $services = gowaste_get_services();

        ob_start();
        ?>
        <div class="gowaste-booking-container">
            <!-- Thank You Popup -->
            <div id="booking-thankyou-popup" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:2em 2.5em;border-radius:8px;max-width:90vw;text-align:center;box-shadow:0 2px 16px #0002;">
                    <h2>Thank You!</h2>
                    <p>Your booking is confirmed.<br><span id="thankyou-booking-id"></span></p>
                    <button onclick="document.getElementById('booking-thankyou-popup').style.display='none'" style="margin-top:1em;padding:0.5em 1.5em;">Close</button>
                </div>
            </div>
            <form id="gowaste-booking-form" method="POST">
                <?php wp_nonce_field('gowaste_booking_nonce'); ?>

                <div class="booking-grid">
                    <ul class="step-list" id="booking-step-list">
                        <li class="step-item active" data-step="step-address">📍<span>Address</span></li>
                        <li class="step-item" data-step="step-service">🗑️<span>Service</span></li>
                        <li class="step-item" data-step="step-category">🔖<span>Category</span></li>
                        <li class="step-item" data-step="step-size">📏<span>Size</span></li>
                        <li class="step-item" data-step="step-dates">📅<span>Hire Dates</span></li>
                        <li class="step-item" data-step="step-customer">👤<span>Customer</span></li>
                        <li class="step-item" data-step="step-payment">💳<span>Payment</span></li>
                    </ul>

                    <div class="step-panels">

                <!-- Step 1: Address -->
                <div class="form-section" data-step="step-address">
                    <h3><span class="step-icon">📍</span> YOUR ADDRESS</h3>
                    <div class="step-controls active">
                        <input 
                            type="text" 
                            name="address" 
                            class="form-control" 
                            placeholder="Enter your address" 
                            required>
                    </div>
                </div>

                <!-- Step 2: Service Type (Dynamic) -->
                <div class="form-section" data-step="step-service">
                    <h3><span class="step-icon">🗑️</span>SERVICE TYPE</h3>
                    <div class="step-controls sub-control">
                        <div class="service-options" id="service-options">
                            <?php foreach ($services as $service) : ?>
                                <label class="option-card">
                                    <input type="radio" name="service_id" value="<?php echo esc_attr($service->id)  ; ?>" required>
                                    <div class="card-content">
                                        <?php if ($service->image_url) : ?>
                                            <img src="<?php echo esc_url($service->image_url); ?>" alt="<?php echo esc_attr($service->service_name); ?>">
                                        <?php else : ?>
                                            <div class="card-placeholder">📦</div>
                                        <?php endif; ?>
                                        <span class="card-title"><?php echo esc_html($service->service_name); ?></span>
                                        <?php if ($service->description) : ?>
                                            <span class="card-desc"><?php echo esc_html($service->description); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Category (Dynamic) -->
                <div class="form-section" data-step="step-category">
                    <h3><span class="step-icon">🔖</span>CATEGORY</h3>
                    <div class="step-controls sub-control">
                        <div class="category-options" id="category-options">
                            <!-- Will be populated by JavaScript -->
                             
                        </div>
                    </div>
                </div>

                <!-- Step 4: Size (Dynamic) -->
                <div class="form-section" data-step="step-size">
                    <h3><span class="step-icon">📏</span>SELECT SIZE & PRICING</h3>
                    <div class="step-controls sub-control">
                        <div class="size-options" id="size-options">
                            <!-- Will be populated by JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Step 5: Hire Dates -->
                <div class="form-section" data-step="step-dates">
                    <h3><span class="step-icon">📅</span>HIRE DATES</h3>
                    <div class="step-controls sub-control">
                        <div class="date-row">
                            <div class="date-field">
                                <label>DROP OFF DATE</label>
                                <input type="date" name="drop_off_date" class="date-input" required>
                            </div>
                            <div class="date-field">
                                <label>PICK UP DATE</label>
                                <input type="date" name="pickup_date" class="date-input" required>
                            </div>
                        </div>
                        <p class="pricing-note">STANDARD PRICING INCLUDES 4 DAYS HIRE. IF YOU REQUIRE ADDITIONAL DAYS, THESE WILL BE CHARGED AT THE PRICE ABOVE.</p>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="form-section customer-info" data-step="step-customer">
                    <h3>CUSTOMER DETAILS</h3>
                    <div class="step-controls sub-control">
                        <div class="form-row">
                            <input 
                                type="text" 
                                name="first_name" 
                                class="form-control" 
                                placeholder="First Name" 
                                required>
                            <input 
                                type="text" 
                                name="last_name" 
                                class="form-control" 
                                placeholder="Last Name" 
                                required>
                        </div>
                        <div class="form-row">
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="Email Address" 
                                required>
                            <input 
                                type="tel" 
                                name="phone" 
                                class="form-control" 
                                placeholder="Phone Number" 
                                required>
                        </div>
                        <textarea 
                            name="special_notes" 
                            class="form-control" 
                            placeholder="Special notes or requests"></textarea>
                    </div>
                </div>

                <!-- Payment/Pricing -->
                <div class="form-section payment-section" data-step="step-payment">
                    <h3><span class="step-icon">💳</span>PAYMENT</h3>
                    <div class="step-controls sub-control">
                        <div id="selected-service-price" style="margin-bottom:10px; display:none;">
                            <strong>Selected Service Price:</strong> <span id="service-price-value">$0.00</span>
                        </div>
                        <div class="price-breakdown">
                            <div class="price-item">
                                <span class="price-label">Base Price:</span>
                                <span class="price-value" id="base-price">$0.00</span>
                            </div>
                            <div class="price-item" id="extra-days-item" style="display:none;">
                                <span class="price-label">Extra Days Charge:</span>
                                <span class="price-value" id="extra-days-price">$0.00</span>
                            </div>
                            <div class="price-item total">
                                <span class="price-label">Estimated Total:</span>
                                <span class="price-value" id="total-price">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-section">
                    <div class="step-controls sub-control">
                        <button type="submit" class="btn-submit">Book Now</button>
                    </div>
                </div>
            </div><!-- .step-panels -->
            </div><!-- .booking-grid -->
            </form>

            <div id="booking-message" class="message"></div>
        </div>

        <script>
            // Pass WordPress AJAX URL to JavaScript
                        // Show thank you popup after booking
                        jQuery(function() {
                            var form = jQuery('#gowaste-booking-form');
                            form.on('submit', function(e) {
                                // Intercept submit to show popup on success
                                var origSuccess = null;
                                if (typeof jQuery.ajaxSettings !== 'undefined') {
                                    origSuccess = jQuery.ajaxSettings.success;
                                }
                                jQuery(document).ajaxSuccess(function(event, xhr, settings) {
                                    if (settings.data && settings.data.indexOf('action=gowaste_submit_booking') !== -1) {
                                        try {
                                            var resp = JSON.parse(xhr.responseText);
                                            if (resp.success) {
                                                var popup = document.getElementById('booking-thankyou-popup');
                                                var idSpan = document.getElementById('thankyou-booking-id');
                                                if (idSpan && resp.data && resp.data.booking_id) {
                                                    idSpan.textContent = 'Booking ID: #' + resp.data.booking_id;
                                                }
                                                popup.style.display = 'flex';
                                            }
                                        } catch(e) {}
                                    }
                                });
                            });
                        });
            var goWasteAjaxUrl = '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';
            var goWasteNonce = '<?php echo esc_js(wp_create_nonce('gowaste_booking_nonce')); ?>';

            // Helper to get number of hire days (inclusive: same day = 1, next day = 2, etc.)
            function getHireDays() {
                var dropOff = jQuery('input[name="drop_off_date"]').val();
                var pickUp = jQuery('input[name="pickup_date"]').val();
                if (!dropOff || !pickUp) return 1;
                var d1 = new Date(dropOff);
                var d2 = new Date(pickUp);
                var diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
                return diff >= 0 ? diff + 1 : 1;
            }


            // Show selected service price above price breakdown (in NZ$ and for all hire days)
            function updateSelectedServicePrice() {
                var serviceId = jQuery('input[name="service_id"]:checked').val();
                var sizeId = jQuery('input[name="size_id"]:checked').val();
                var hireDays = getHireDays();
                if (!serviceId) { jQuery('#selected-service-price').hide(); return; }
                // If a size is selected, use its price
                if (sizeId) {
                    var sizeRadio = jQuery('input[name="size_id"]:checked');
                    var basePrice = parseFloat(sizeRadio.data('base-price')) || 0;
                    var price = basePrice * hireDays;
                    jQuery('#selected-service-price').show();
                    jQuery('#service-price-value').text('$' + price.toFixed(2) + ' (' + hireDays + ' day' + (hireDays > 1 ? 's' : '') + ')');
                    return;
                }
                // Otherwise, fallback to first category/size for the service
                jQuery.ajax({
                    url: goWasteAjaxUrl,
                    type: 'POST',
                    data: {
                        action: 'gowaste_get_categories',
                        service_id: serviceId
                    },
                    success: function(response) {
                        if (response.success && response.data.categories && response.data.categories.length > 0) {
                            var categoryId = response.data.categories[0].id;
                            jQuery.ajax({
                                url: goWasteAjaxUrl,
                                type: 'POST',
                                data: {
                                    action: 'gowaste_get_sizes',
                                    category_id: categoryId
                                },
                                success: function(resp) {
                                    if (resp.success && resp.data.sizes && resp.data.sizes.length > 0) {
                                        var size = resp.data.sizes[0];
                                        var price = parseFloat(size.base_price) * hireDays;
                                        jQuery('#selected-service-price').show();
                                        jQuery('#service-price-value').text('NZ$' + price.toFixed(2) + ' (' + hireDays + ' day' + (hireDays > 1 ? 's' : '') + ')');
                                    } else {
                                        jQuery('#selected-service-price').hide();
                                    }
                                }
                            });
                        } else {
                            jQuery('#selected-service-price').hide();
                        }
                    }
                });
            }

            // Update on service, size, drop off, or pick up change
            jQuery(document).on('change', 'input[name="service_id"], input[name="size_id"], input[name="drop_off_date"], input[name="pickup_date"]', updateSelectedServicePrice);

            // Disable category selection if no categories
            jQuery(document).on('change', 'input[name="service_id"]', function() {
                var serviceId = jQuery(this).val();
                jQuery.ajax({
                    url: goWasteAjaxUrl,
                    type: 'POST',
                    data: {
                        action: 'gowaste_get_categories',
                        service_id: serviceId
                    },
                    success: function(response) {
                        if (!response.success || !response.data.categories || response.data.categories.length === 0) {
                            jQuery('#category-options').html('<div class="no-categories-msg" style="color:#b00;padding:1em 0;">No categories available for this service.</div>');
                        }
                    }
                });
            });

            // Change all currency symbols to NZ$
            jQuery(function() {
                jQuery('.price-label, #selected-service-price strong').each(function() {
                    var html = jQuery(this).html();
                    html = html.replace(/\$|£/g, 'NZ$');
                    jQuery(this).html(html);
                });
            });
        </script>
        <?php
        return ob_get_clean();
    }

    /**
     * AJAX: Get categories for selected service
     */
    public function ajax_get_categories() {
        if (!isset($_POST['service_id'])) {
            wp_send_json_error(['message' => 'Service ID not provided']);
            return;
        }

        $service_id = intval($_POST['service_id']);
        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-helpers.php';
        
        $categories = gowaste_get_categories($service_id);
        
        if (empty($categories)) {
            wp_send_json_error(['message' => 'No categories found for this service']);
            return;
        }

        $output = '';
        foreach ($categories as $category) {
            $output .= sprintf(
                '<label class="option-card" data-category-id="%d"><input type="radio" name="category_id" value="%d" required><div class="card-content">%s<span class="card-title">%s</span>%s</div></label>',
                $category->id,
                $category->id,
                $category->image_url ? '<img src="' . esc_url($category->image_url) . '" alt="' . esc_attr($category->category_name) . '">' : '<div class="card-placeholder">📦</div>',
                esc_html($category->category_name),
                $category->description ? '<span class="card-desc">' . esc_html($category->description) . '</span>' : ''
            );
        }

        wp_send_json_success(['html' => $output, 'categories' => $categories]);
    }

    /**
     * AJAX: Get sizes for selected category
     */
    public function ajax_get_sizes() {
        if (!isset($_POST['category_id'])) {
            wp_send_json_error(['message' => 'Category ID not provided']);
            return;
        }

        $category_id = intval($_POST['category_id']);
        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-helpers.php';
        
        $sizes = gowaste_get_sizes($category_id);
        
        if (empty($sizes)) {
            wp_send_json_error(['message' => 'No sizes found for this category']);
            return;
        }

        $output = '';
        foreach ($sizes as $size) {
            $excess_charge = floatval($size->excess_charge_per_kg ?: 0);
            $output .= sprintf(
                '<label class="option-card" data-size-id="%d" data-price="%s"><input type="radio" name="size_id" value="%d" data-base-price="%s" required><div class="card-content">%s<span class="card-title">%s</span><span class="card-desc">%s<br/>Price: %s | Weight: %s kg | Excess: £%.2f/kg</span></div></label>',
                $size->id,
                floatval($size->base_price),
                $size->id,
                floatval($size->base_price),
                $size->image_url ? '<img src="' . esc_url($size->image_url) . '" alt="' . esc_attr($size->size_name) . '">' : '<div class="card-placeholder">📦</div>',
                esc_html($size->size_name),
                esc_html($size->size_description ?: ''),
                gowaste_format_price($size->base_price),
                intval($size->weight_limit ?: 0),
                $excess_charge
            );
        }

        wp_send_json_success(['html' => $output, 'sizes' => $sizes]);
    }

    /**
     * AJAX: Calculate price based on hire dates
     */
    public function ajax_calculate_price() {
        if (!isset($_POST['size_id']) || !isset($_POST['drop_off_date']) || !isset($_POST['pickup_date'])) {
            wp_send_json_error(['message' => 'Missing required parameters']);
            return;
        }

        $size_id = intval($_POST['size_id']);
        $drop_off_date = sanitize_text_field($_POST['drop_off_date']);
        $pickup_date = sanitize_text_field($_POST['pickup_date']);

        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-helpers.php';
        
        $size = gowaste_get_size($size_id);
        if (!$size) {
            wp_send_json_error(['message' => 'Size not found']);
            return;
        }

        try {
            $drop_off = new DateTime($drop_off_date);
            $pickup = new DateTime($pickup_date);
            
            if ($pickup <= $drop_off) {
                wp_send_json_error(['message' => 'Pickup date must be after drop-off date']);
                return;
            }

            $hire_days = $pickup->diff($drop_off)->days;
            $base_price = floatval($size->base_price);
            $daily_rate = $base_price / 4; // Standard hire is 4 days
            $extra_price = 0;

            // Calculate extra days charge (only if > 4 days)
            if ($hire_days > 4) {
                $additional_days = $hire_days - 4;
                $extra_price = $additional_days * $daily_rate;
            }

            $total_price = $base_price + $extra_price;

            wp_send_json_success([
                'base_price' => $base_price,
                'hire_days' => $hire_days,
                'extra_price' => $extra_price,
                'total_price' => $total_price,
                'daily_rate' => $daily_rate,
                'formatted_base' => gowaste_format_price($base_price),
                'formatted_extra' => gowaste_format_price($extra_price),
                'formatted_total' => gowaste_format_price($total_price)
            ]);
        } catch (Exception $e) {
            wp_send_json_error(['message' => 'Invalid date format']);
        }
    }

    /**
     * AJAX: Submit booking
     */
    public function ajax_submit_booking() {
        check_ajax_referer('gowaste_booking_nonce', 'nonce');

        $address = sanitize_text_field($_POST['address']);
        $service_id = intval($_POST['service_id']);
        $category_id = intval($_POST['category_id']);
        $size_id = intval($_POST['size_id']);
        $drop_off_date = sanitize_text_field($_POST['drop_off_date']);
        $pickup_date = sanitize_text_field($_POST['pickup_date']);
        $first_name = sanitize_text_field($_POST['first_name']);
        $last_name = sanitize_text_field($_POST['last_name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        $special_notes = sanitize_textarea_field($_POST['special_notes']);
        $total_price = isset($_POST['total_price']) ? floatval($_POST['total_price']) : 0;

        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-helpers.php';
        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-functions.php';

        // Save or get customer
        require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-queries.php';
        $customer_data = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
            // 'city' => '', // Add if needed
            // 'postcode' => '', // Add if needed
        ];
        $customer_id = GoWaste_Booking_Queries::save_customer($customer_data);

        if (!$customer_id) {
            wp_send_json_error(['message' => 'Failed to save customer']);
            return;
        }

        // Save booking
        global $wpdb;
        $bookings_table = $wpdb->prefix . 'gowaste_bookings';

        $drop_off = new DateTime($drop_off_date);
        $pickup = new DateTime($pickup_date);
        $hire_days = $drop_off->diff($pickup)->days;

        $result = $wpdb->insert($bookings_table, [
            'customer_id' => $customer_id,
            'service_id' => $service_id,
            'category_id' => $category_id,
            'size_id' => $size_id,
            'address' => $address,
            'drop_off_date' => $drop_off->format('Y-m-d H:i:s'),
            'pickup_date' => $pickup->format('Y-m-d H:i:s'),
            'hire_days' => $hire_days,
            'total_price' => $total_price,
            'special_notes' => $special_notes,
            // 'payment_method' => '', // Payment method is currently not collected
            'payment_status' => 'pending',
            'booking_status' => 'pending'
        ]);

        if (!$result) {
            wp_send_json_error(['message' => 'Failed to create booking']);
        }

        wp_send_json_success([
            'message' => 'Booking created successfully!'
            // 'booking_id' => $wpdb->insert_id
        ]);
    }
}
} // End if (!class_exists)

if (class_exists('GoWaste_Booking_Shortcode')) {
    new GoWaste_Booking_Shortcode();
}
?>
