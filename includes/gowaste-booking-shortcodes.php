<?php
/**
 * GoWaste Booking - Public Booking Form Shortcode
 * Creates booking form for frontend users
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * DEPRECATED: This file is not used anymore
 * Use gowaste-booking-shortcodes-dynamic.php instead
 */

class GoWaste_Booking_Shortcode_Legacy {

    public function __construct() {
        add_shortcode('gowaste_booking_form_normal', array($this, 'render_booking_form_norm'));
        add_action('wp_ajax_gowaste_calculate_price', array($this, 'ajax_calculate_price'));
        add_action('wp_ajax_nopriv_gowaste_calculate_price', array($this, 'ajax_calculate_price'));
        add_action('wp_ajax_gowaste_submit_booking', array($this, 'ajax_submit_booking'));
        add_action('wp_ajax_nopriv_gowaste_submit_booking', array($this, 'ajax_submit_booking'));
    }

    /**
     * Render booking form
     */
    public function render_booking_form_normal() {
        wp_enqueue_style('gowaste-booking-style', defined('GOWASTE_BOOKING_URL') ? GOWASTE_BOOKING_URL . 'asstes/css/booking-form.css' : plugins_url('asstes/css/booking-form.css', __FILE__));
        wp_enqueue_script('jquery');
        ob_start();
        ?>
        <div class="gowaste-booking-container">
            <h2>Book Online</h2>
            <p class="booking-intro">Follow these simple steps below</p>

            <form id="gowaste-booking-form" method="POST">
                <?php wp_nonce_field('gowaste_booking_nonce'); ?>

                <div class="booking-grid">
                    <ul class="step-list" id="booking-step-list">
                        <li class="step-item active" data-step="step-address">📍<span>Address</span></li>
                        <li class="step-item" data-step="step-bin">🗑️<span>Service</span></li>
                        <li class="step-item" data-step="step-category">🔖<span>Category</span></li>
                        <li class="step-item" data-step="step-size">📏<span>Size</span></li>
                        <!-- waste step removed -->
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

                <!-- Step 2: Bin Type -->
                <div class="form-section" data-step="step-bin">
                    <h3><span class="step-icon">🗑️</span>SERVICE TYPE</h3>
                    <div class="step-controls sub-control">
                        <div class="bin-type-options">
                            <label class="option-card">
                                <input type="radio" name="bin_type" value="wheelie-bin" required>
                                <div class="card-content">
                                    <img src="<?php echo esc_url( defined('GOWASTE_BOOKING_URL') ? GOWASTE_BOOKING_URL . 'asstes/images/GoWaste_Skip_3m.png' : plugins_url('asstes/images/GoWaste_Skip_3m.png', __FILE__) ); ?>" alt="<?php echo esc_attr('Wheelie Bin'); ?>">
                                    <span class="card-title">Wheelie Bin</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="bin_type" value="front-load" required>
                                <div class="card-content">
                                    <img src="<?php echo esc_url( defined('GOWASTE_BOOKING_URL') ? GOWASTE_BOOKING_URL . 'asstes/images/GoWaste_Skip_7.5m.png' : plugins_url('asstes/images/GoWaste_Skip_7.5m.png', __FILE__) ); ?>" alt="<?php echo esc_attr('Front-Load Bin'); ?>">
                                    <span class="card-title">Front-Load Bin</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="bin_type" value="skip-bin" required>
                                <div class="card-content">
                                    <img src="<?php echo esc_url( defined('GOWASTE_BOOKING_URL') ? GOWASTE_BOOKING_URL . 'asstes/images/GoWaste_Skip_9m.png' : plugins_url('asstes/images/GoWaste_Skip_9m.png', __FILE__) ); ?>" alt="<?php echo esc_attr('Skip Bin Hire'); ?>">
                                    <span class="card-title">Skip Bin Hire</span>
                                </div>
                            </label>
                        </div>
                       
                    </div>
                </div>

                <div class="form-section" data-step="step-category">
                    <h3><span class="step-icon"></span> Category Type</h3>
                    <div class="step-controls sub-control">
                        <div class="size-options">
                            <label class="size-card" data-allowed="wheelie-bin,skip-bin">
                                <input type="radio" name="category_type" value="small" required>
                                <div class="size-content">
                                    <span class="size-title">Small</span>
                                </div>
                            </label>
                            <label class="size-card" data-allowed="front-load,skip-bin">
                                <input type="radio" name="category_type" value="large" required>
                                <div class="size-content">
                                    <span class="size-title">Large</span>
                                </div>
                            </label>
                            <label class="size-card" data-allowed="skip-bin">
                                <input type="radio" name="category_type" value="xlarge" required>
                                <div class="size-content">
                                    <span class="size-title">Extra Large</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Skip Size -->
                <div class="form-section" data-step="step-size">
                    <h3><span class="step-icon">📏</span> SELECT SIZE</h3>
                    <div class="step-controls sub-control">
                        <div class="size-list" data-cat="small" style="display:none;">
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="3m_general" required>
                                <div class="card-content">
                                    <span class="card-title">3m³ General</span>
                                    <span class="card-desc">$360 incl GST — 450kg limit. Excess $0.38/kg</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="3m_green" required>
                                <div class="card-content">
                                    <span class="card-title">3m³ Green</span>
                                    <span class="card-desc">$250 incl GST — 450kg limit. Excess $0.20/kg</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="3m_hardfill" required>
                                <div class="card-content">
                                    <span class="card-title">3m³ Hardfill</span>
                                    <span class="card-desc">$255 incl GST — 3000kg limit. Excess $0.05/kg</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="3m_soil" required>
                                <div class="card-content">
                                    <span class="card-title">3m³ Soil</span>
                                    <span class="card-desc">$255 incl GST — 3000kg limit. Excess $0.05/kg</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="3m_mix" required>
                                <div class="card-content">
                                    <span class="card-title">3m³ Hardfill/Soil Mix</span>
                                    <span class="card-desc">$255 incl GST — 3000kg limit. Excess $0.05/kg</span>
                                </div>
                            </label>
                        </div>

                        <div class="size-list" data-cat="large" style="display:none;">
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="7_5m_general" required>
                                <div class="card-content">
                                    <span class="card-title">7.5m³ General</span>
                                    <span class="card-desc">$485 incl GST — 1000kg limit. Excess $0.38/kg</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="7_5m_green" required>
                                <div class="card-content">
                                    <span class="card-title">7.5m³ Green</span>
                                    <span class="card-desc">$290 incl GST — 1000kg limit. Excess $0.20/kg</span>
                                </div>
                            </label>
                        </div>

                        <div class="size-list" data-cat="xlarge" style="display:none;">
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="9m_general" required>
                                <div class="card-content">
                                    <span class="card-title">9.0m³ General</span>
                                    <span class="card-desc">$550 incl GST — 1200kg limit. Excess $0.38/kg</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="skip_size" value="9m_green" required>
                                <div class="card-content">
                                    <span class="card-title">9.0m³ Green</span>
                                    <span class="card-desc">$310 incl GST — 1200kg limit. Excess $0.20/kg</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Waste Type -->
                <!-- <div class="form-section">
                    <h3><span class="step-icon">♻️</span> WASTE TYPE</h3>
                    <div class="step-controls sub-control">
                        <div class="waste-options">
                            <label class="option-card">
                                <input type="radio" name="waste_type" value="general_waste" required>
                                <div class="card-content">
                                    <span class="card-title">General Waste</span>
                                    <span class="card-desc">FOR EVERYDAY HOUSEHOLD OR COMMERCIAL WASTE</span>
                                </div>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="waste_type" value="specific" required>
                                <div class="card-content">
                                    <span class="card-title">Specific</span>
                                    <span class="card-desc">BRICK, CONCRETE, STONE, DEBRIS</span>
                                </div>
                            </label>
                        </div>
                        <p class="warning-text">INCORRECT DISPOSAL ON WASTE CONTAMINATION WILL BE SUBJECT TO AN ADDITIONAL FEE.</p>
                       
                    </div>
                </div> -->

                <!-- Step 5: Hire Dates -->
                <div class="form-section" data-step="step-dates">
                    <h3><span class="step-icon">📅</span> HIRE DATES</h3>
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
                    <h3><span class="step-icon">💳</span> PAYMENT</h3>
                    <div class="step-controls sub-control">
                        <div class="price-display">
                            <span class="price-label">Estimated Price:</span>
                            <span class="price-value" id="total-price">£0.00</span>
                        </div>
                       
                    </div>
                </div>

                <!-- Submit Button (revealed after final step) -->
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
            (function(){
                const stepList = document.getElementById('booking-step-list');
                const items = Array.from(stepList.querySelectorAll('.step-item'));
                const panels = Array.from(document.querySelectorAll('.form-section[data-step]'));

                const orderedSteps = items.map(i => i.dataset.step);

                function showStep(step){
                    const idx = orderedSteps.indexOf(step);
                    if(idx === -1) return;

                    items.forEach((it, i) => {
                        it.classList.toggle('active', i === idx);
                        it.classList.toggle('completed', i < idx);
                    });

                    panels.forEach(p => {
                        const pIdx = orderedSteps.indexOf(p.dataset.step);
                        if(pIdx <= idx){
                            p.style.display = 'block';
                        } else {
                            p.style.display = 'none';
                        }
                    });
                }

                function goToNext(currentStep){
                    const idx = orderedSteps.indexOf(currentStep);
                    if(idx < 0) return;
                    const next = orderedSteps[idx+1];
                    if(next) showStep(next);
                }

                // initial display
                showStep('step-address');

                items.forEach(it => it.addEventListener('click', () => showStep(it.dataset.step)));

                // Size filtering for category selectors (category_type inputs control which size-list is shown)
                const binRadios = document.querySelectorAll('input[name="bin_type"]');
                const categoryRadios = document.querySelectorAll('input[name="category_type"]');
                const sizeLists = document.querySelectorAll('.size-list');

                function updateCategoryVisibility(){
                    // show only categories allowed by selected bin type
                    const selectedBin = document.querySelector('input[name="bin_type"]:checked');
                    const binVal = selectedBin ? selectedBin.value : null;
                    document.querySelectorAll('.size-card').forEach(card => {
                        const allowed = (card.dataset.allowed||'').split(',').map(s=>s.trim());
                        if(!binVal || allowed.includes(binVal)){
                            card.style.display = '';
                            const inp = card.querySelector('input'); if(inp) inp.disabled = false;
                        } else {
                            card.style.display = 'none';
                            const inp = card.querySelector('input'); if(inp) inp.disabled = true;
                        }
                    });
                }

                binRadios.forEach(r => r.addEventListener('change', function(){ updateCategoryVisibility(); goToNext('step-bin'); }));
                updateCategoryVisibility();

                // When user selects a category type, show the matching size-list and advance
                function showSizeListFor(cat){
                    sizeLists.forEach(sl => sl.style.display = (sl.dataset.cat === cat) ? 'block' : 'none');
                }

                categoryRadios.forEach(r => r.addEventListener('change', function(){
                    if(this.checked){
                        showSizeListFor(this.value);
                        goToNext('step-category');
                    }
                }));

                // If a category is pre-selected on load, show its sizes
                const pre = document.querySelector('input[name="category_type"]:checked');
                if(pre) showSizeListFor(pre.value);

                // Auto-advance rules
                const addressInput = document.querySelector('input[name="address"]');
                if(addressInput){
                    let addrTimer;
                    addressInput.addEventListener('input', function(){
                        clearTimeout(addrTimer);
                        addrTimer = setTimeout(()=>{
                            if(addressInput.value && addressInput.value.trim().length>2){
                                goToNext('step-address');
                            }
                        }, 350);
                    });
                }

                const sizeInputs = document.querySelectorAll('input[name="skip_size"]');
                sizeInputs.forEach(i => i.addEventListener('change', () => goToNext('step-size')));

                const dropInput = document.querySelector('input[name="drop_off_date"]');
                const pickInput = document.querySelector('input[name="pickup_date"]');
                function checkDates(){
                    if(dropInput && pickInput && dropInput.value && pickInput.value){
                        goToNext('step-dates');
                    }
                }
                if(dropInput) dropInput.addEventListener('change', checkDates);
                if(pickInput) pickInput.addEventListener('change', checkDates);

                // Customer details -> advance when main required fields filled
                const firstName = document.querySelector('input[name="first_name"]');
                const email = document.querySelector('input[name="email"]');
                const phone = document.querySelector('input[name="phone"]');
                function checkCustomer(){
                    if((firstName && firstName.value.trim()) && (email && email.value.trim()) && (phone && phone.value.trim())){
                        goToNext('step-customer');
                    }
                }
                [firstName, email, phone].forEach(el => { if(el) el.addEventListener('input', checkCustomer); });

            })();
        </script>
        <?php
        return ob_get_clean();
    }

    /**
     * AJAX calculate price
     */
    public function ajax_calculate_price() {
        check_ajax_referer('gowaste_nonce', 'nonce');

        $bin_type = sanitize_text_field($_POST['bin_type']);
        $skip_size = sanitize_text_field($_POST['skip_size']);
        $waste_type = sanitize_text_field($_POST['waste_type']);
        $drop_off_date = sanitize_text_field($_POST['drop_off_date']);
        $pickup_date = sanitize_text_field($_POST['pickup_date']);

        $price = GoWaste_Booking_Queries::calculate_booking_price(
            $bin_type,
            $skip_size,
            $waste_type,
            $drop_off_date,
            $pickup_date
        );

        wp_send_json_success(array('price' => $price));
    }

    /**
     * AJAX submit booking
     */
    public function ajax_submit_booking() {
        check_ajax_referer('gowaste_nonce', 'nonce');

        try {
            // Save customer
            $customer_id = GoWaste_Booking_Queries::save_customer(array(
                'first_name' => sanitize_text_field($_POST['first_name']),
                'last_name' => sanitize_text_field($_POST['last_name']),
                'email' => sanitize_email($_POST['email']),
                'phone' => sanitize_text_field($_POST['phone']),
                'address' => sanitize_text_field($_POST['address']),
                'postcode' => sanitize_text_field($_POST['postcode']),
            ));

            // Create booking
            $booking_id = GoWaste_Booking_Queries::create_booking(array(
                'customer_id' => $customer_id,
                'address' => sanitize_text_field($_POST['address']),
                'bin_type' => sanitize_text_field($_POST['bin_type']),
                'skip_size' => sanitize_text_field($_POST['skip_size']),
                'waste_type' => sanitize_text_field($_POST['waste_type']),
                'drop_off_date' => sanitize_text_field($_POST['drop_off_date']),
                'pickup_date' => sanitize_text_field($_POST['pickup_date']),
                'special_notes' => sanitize_textarea_field($_POST['special_notes'] ?? ''),
            ));

            do_action('gowaste_booking_created', $booking_id);

            wp_send_json_success(array('booking_id' => $booking_id));
        } catch (Exception $e) {
            wp_send_json_error(array('message' => $e->getMessage()));
        }
    }
}

// This class is deprecated and should not be instantiated
// The dynamic version is used instead
// new GoWaste_Booking_Shortcode_Legacy();
?>
