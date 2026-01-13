<?php
/**
 * GoWaste Booking - Admin Services Management
 * Manages hierarchical Services, Categories, and Sizes
 */

if (!defined('ABSPATH')) {
    exit;
}

class GoWaste_Services_Admin {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_service_menu'));
        add_action('admin_init', array($this, 'handle_service_actions'));
        add_action('wp_ajax_gowaste_get_categories', array($this, 'ajax_get_categories'));
        add_action('wp_ajax_gowaste_get_sizes', array($this, 'ajax_get_sizes'));
        add_action('wp_ajax_gowaste_delete_service', array($this, 'ajax_delete_service'));
        add_action('wp_ajax_gowaste_delete_category', array($this, 'ajax_delete_category'));
        add_action('wp_ajax_gowaste_delete_size', array($this, 'ajax_delete_size'));
    }

    /**
     * Add service management menu
     */
    public function add_service_menu() {
        add_submenu_page(
            'gowaste_bookings',
            'Services Setup',
            'Services Setup',
            'manage_options',
            'gowaste_services_setup',
            array($this, 'services_setup_page')
        );
    }

    /**
     * Handle form submissions
     */
    public function handle_service_actions() {
        if (!isset($_POST['gowaste_action'])) {
            return;
        }

        // Nonce check
        if (
            !isset($_POST['_wpnonce']) ||
            !wp_verify_nonce(wp_unslash($_POST['_wpnonce']), 'gowaste_services')
        ) {
            wp_die('Security check failed');
        }

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $action = sanitize_text_field(wp_unslash($_POST['gowaste_action']));

        // Remove error_log for production
        // error_log('GoWaste: Service action - ' . $action . ' with POST data: ' . json_encode($_POST));

        if ($action === 'add_service') {
            $this->add_service();
        } elseif ($action === 'add_category') {
            $this->add_category();
        } elseif ($action === 'add_size') {
            $this->add_size();
        } elseif ($action === 'update_service') {
            $this->update_service();
        } elseif ($action === 'update_category') {
            $this->update_category();
        } elseif ($action === 'update_size') {
            $this->update_size();
        }
    }

    /**
     * Add new service
     */
    public function add_service() {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';

        $service_name = isset($_POST['service_name']) ? sanitize_text_field(wp_unslash($_POST['service_name'])) : '';
        $description = isset($_POST['description']) ? sanitize_textarea_field(wp_unslash($_POST['description'])) : '';
        $image_url = isset($_POST['image_url']) ? esc_url_raw(wp_unslash($_POST['image_url'])) : '';

        $result = $wpdb->insert($services_table, array(
            'service_name' => $service_name,
            'description' => $description,
            'image_url' => $image_url,
            'is_active' => 1,
        ));

        // Remove error_log for production
        // if ($wpdb->last_error) {
        //     error_log('GoWaste: Service insert error - ' . $wpdb->last_error);
        // }

        wp_redirect(admin_url('admin.php?page=gowaste_services_setup&tab=services&success=1'));
        exit;
    }

    /**
     * Update service
     */
    public function update_service() {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';

        $service_id = intval($_POST['service_id']);
        $service_name = sanitize_text_field($_POST['service_name']);
        $description = sanitize_textarea_field($_POST['description']);
        $image_url = esc_url_raw($_POST['image_url'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $wpdb->update(
            $services_table,
            array(
                'service_name' => $service_name,
                'description' => $description,
                'image_url' => $image_url,
                'is_active' => $is_active
            ),
            array('id' => $service_id)
        );

        wp_redirect(admin_url('admin.php?page=gowaste_services_setup&tab=services&success=1'));
        exit;
    }

    /**
     * Add new category
     */
    public function add_category() {                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
        global $wpdb;
        $categories_table = $wpdb->prefix . 'gowaste_categories';

        // Debug: Log POST data
        error_log('GoWaste: add_category POST: ' . print_r($_POST, true));

        $service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;
        $category_name = isset($_POST['category_name']) ? sanitize_text_field($_POST['category_name']) : '';
        $description = isset($_POST['description']) ? sanitize_textarea_field($_POST['description']) : '';
        $image_url = isset($_POST['image_url']) ? esc_url_raw($_POST['image_url']) : '';

        // Debug: Log sanitized values
        error_log('GoWaste: add_category sanitized: ' . print_r([
            'service_id' => $service_id,
            'category_name' => $category_name,
            'description' => $description,
            'image_url' => $image_url,
        ], true));

        $result = $wpdb->insert($categories_table, array(
            'service_id' => $service_id,
            'category_name' => $category_name,
            'description' => $description,
            'image_url' => $image_url,
            'is_active' => 1,
        ));

        // Debug: Log result and error
        error_log('GoWaste: add_category insert result: ' . print_r($result, true));
        if ($wpdb->last_error) {
            error_log('GoWaste: Category insert error - ' . $wpdb->last_error);
        }

        wp_redirect(admin_url('admin.php?page=gowaste_services_setup&tab=categories&success=1'));
        exit;
    }

    /**
     * Update category
     */
    public function update_category() {
        global $wpdb;
        $categories_table = $wpdb->prefix . 'gowaste_categories';

        $category_id = intval($_POST['category_id']);
        $category_name = sanitize_text_field($_POST['category_name']);
        $description = sanitize_textarea_field($_POST['description']);
        $image_url = esc_url_raw($_POST['image_url'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $wpdb->update(
            $categories_table,
            array(
                'category_name' => $category_name,
                'description' => $description,
                'image_url' => $image_url,
                'is_active' => $is_active
            ),
            array('id' => $category_id)
        );

        wp_redirect(admin_url('admin.php?page=gowaste_services_setup&tab=categories&success=1'));
        exit;
    }

    /**
     * Add new size
     */
    public function add_size() {
        global $wpdb;
        $sizes_table = $wpdb->prefix . 'gowaste_sizes';

        $service_id = intval($_POST['service_id']);
        $category_id = intval($_POST['category_id']);
        $size_name = sanitize_text_field($_POST['size_name']);
        $size_description = sanitize_textarea_field($_POST['size_description']);
        $base_price = floatval($_POST['base_price']);
        $weight_limit = intval($_POST['weight_limit']);
        $image_url = esc_url_raw($_POST['image_url'] ?? '');
        $excess_charge = floatval($_POST['excess_charge_per_kg']);

        $result = $wpdb->insert($sizes_table, array(
            'service_id' => $service_id,
            'category_id' => $category_id,
            'size_name' => $size_name,
            'size_description' => $size_description,
            'base_price' => $base_price,
            'weight_limit' => $weight_limit,
            'excess_charge_per_kg' => $excess_charge,
            'image_url' => $image_url,
            'is_active' => 1,
        ));

        if ($wpdb->last_error) {
            error_log('GoWaste: Size insert error - ' . $wpdb->last_error);
        }

        wp_redirect(admin_url('admin.php?page=gowaste_services_setup&tab=sizes&success=1'));
        exit;
    }

    /**
     * Update size
     */
    public function update_size() {
        global $wpdb;
        $sizes_table = $wpdb->prefix . 'gowaste_sizes';

        $size_id = intval($_POST['size_id']);
        $size_name = sanitize_text_field($_POST['size_name']);
        $size_description = sanitize_textarea_field($_POST['size_description']);
        $base_price = floatval($_POST['base_price']);
        $weight_limit = intval($_POST['weight_limit']);
        $excess_charge = floatval($_POST['excess_charge_per_kg']);
        $image_url = esc_url_raw($_POST['image_url'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        $wpdb->update(
            $sizes_table,
            array(
                'size_name' => $size_name,
                'size_description' => $size_description,
                'base_price' => $base_price,
                'weight_limit' => $weight_limit,
                'excess_charge_per_kg' => $excess_charge,
                'image_url' => $image_url,
                'is_active' => $is_active
            ),
            array('id' => $size_id)
        );

        wp_redirect(admin_url('admin.php?page=gowaste_services_setup&tab=sizes&success=1'));
        exit;
    }

    /**
     * AJAX: Get categories for a service
     */
    public function ajax_get_categories() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $service_id = intval($_GET['service_id']);
        global $wpdb;
        $categories_table = $wpdb->prefix . 'gowaste_categories';

        $categories = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $categories_table WHERE service_id = %d AND is_active = 1 ORDER BY category_name",
            $service_id
        ));

        wp_send_json_success($categories);
    }

    /**
     * AJAX: Get sizes for a category
     */
    public function ajax_get_sizes() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $category_id = intval($_GET['category_id']);
        global $wpdb;
        $sizes_table = $wpdb->prefix . 'gowaste_sizes';

        $sizes = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $sizes_table WHERE category_id = %d AND is_active = 1 ORDER BY size_name",
            $category_id
        ));

        wp_send_json_success($sizes);
    }

    /**
     * AJAX: Delete service
     */
    public function ajax_delete_service() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $service_id = intval($_POST['service_id']);
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';

        $wpdb->delete($services_table, array('id' => $service_id));
        wp_send_json_success(['message' => 'Service deleted']);
    }

    /**
     * AJAX: Delete category
     */
    public function ajax_delete_category() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $category_id = intval($_POST['category_id']);
        global $wpdb;
        $categories_table = $wpdb->prefix . 'gowaste_categories';

        $wpdb->delete($categories_table, array('id' => $category_id));
        wp_send_json_success(['message' => 'Category deleted']);
    }

    /**
     * AJAX: Delete size
     */
    public function ajax_delete_size() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $size_id = intval($_POST['size_id']);
        global $wpdb;
        $sizes_table = $wpdb->prefix . 'gowaste_sizes';

        $wpdb->delete($sizes_table, array('id' => $size_id));
        wp_send_json_success(['message' => 'Size deleted']);
    }

    /**
     * Main services setup page
     */
    public function services_setup_page() {
        $tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'services';
        ?>
        <div class="wrap">
            <h1>GoWaste Services Setup</h1>

            <nav class="nav-tab-wrapper">
                <a href="?page=gowaste_services_setup&tab=services" class="nav-tab <?php echo $tab === 'services' ? 'nav-tab-active' : ''; ?>">Services</a>
                <a href="?page=gowaste_services_setup&tab=categories" class="nav-tab <?php echo $tab === 'categories' ? 'nav-tab-active' : ''; ?>">Categories</a>
                <a href="?page=gowaste_services_setup&tab=sizes" class="nav-tab <?php echo $tab === 'sizes' ? 'nav-tab-active' : ''; ?>">Sizes & Pricing</a>
            </nav>

            <?php
            if (isset($_GET['success'])) {
                echo '<div class="notice notice-success"><p>Changes saved successfully!</p></div>';
            }

            switch ($tab) {
                case 'categories':
                    $this->render_categories_tab();
                    break;
                case 'sizes':
                    $this->render_sizes_tab();
                    break;
                default:
                    $this->render_services_tab();
                    break;
            }
            ?>
        </div>
        <?php
    }

    /**
     * Render Services Tab
     */
    private function render_services_tab() {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';
        $services = $wpdb->get_results("SELECT * FROM $services_table ORDER BY service_name");
        ?>
        <div class="gowaste-services-container">
            <div class="gowaste-form-section">
                <h2>Add New Service</h2>
                <form method="POST" action="<?php echo esc_url(admin_url('admin.php?page=gowaste_services_setup')); ?>" class="gowaste-admin-form">
                    <?php wp_nonce_field('gowaste_services'); ?>
                    <input type="hidden" name="gowaste_action" value="add_service">

                    <table class="form-table">
                        <tr>
                            <th><label for="service_name">Service Name *</label></th>
                            <td>
                                <input type="text" name="service_name" id="service_name" required 
                                       placeholder="e.g., Wheelie Bin, Skip Bin, Front-Load">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="description">Description</label></th>
                            <td>
                                <textarea name="description" id="description" rows="3"
                                          placeholder="Service description"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="image_url">Image URL</label></th>
                            <td>
                                <input type="url" name="image_url" id="image_url" 
                                       placeholder="https://example.com/image.jpg">
                            </td>
                        </tr>
                    </table>

                    <?php submit_button('Add Service'); ?>
                </form>
            </div>

            <div class="gowaste-list-section">
                <h2>All Services</h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Categories</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service) :
                            global $wpdb;
                            $cat_count = $wpdb->get_var($wpdb->prepare(
                                "SELECT COUNT(*) FROM " . $wpdb->prefix . "gowaste_categories WHERE service_id = %d",
                                $service->id
                            ));
                            ?>
                            <tr>
                                <td><strong><?php echo esc_html($service->service_name); ?></strong></td>
                                <td><?php echo esc_html(wp_trim_words($service->description, 10)); ?></td>
                                <td><span class="badge"><?php echo esc_html($cat_count); ?> Categories</span></td>
                                <td><?php echo $service->is_active ? '<span class="badge" style="background:#4CAF50;color:white;">Active</span>' : '<span class="badge" style="background:#f44336;color:white;">Inactive</span>'; ?></td>
                                <td>
                                    <a href="#" class="button button-small edit-service-btn" data-service="<?php echo esc_attr(json_encode($service)); ?>">Edit</a>
                                    <a href="#" class="button button-small button-link-delete delete-service-btn" data-id="<?php echo esc_attr($service->id); ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Edit Service Modal -->
            <div id="edit-service-modal" class="modal" style="display:none;">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Edit Service</h2>
                    <form method="POST" class="gowaste-admin-form">
                        <?php wp_nonce_field('gowaste_services'); ?>
                        <input type="hidden" name="gowaste_action" value="update_service">
                        <input type="hidden" name="service_id" id="edit_service_id">

                        <table class="form-table">
                            <tr>
                                <th><label for="edit_service_name">Service Name *</label></th>
                                <td>
                                    <input type="text" name="service_name" id="edit_service_name" required>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_description">Description</label></th>
                                <td>
                                    <textarea name="description" id="edit_description" rows="3"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_image_url">Image URL</label></th>
                                <td>
                                    <input type="url" name="image_url" id="edit_image_url">
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_is_active">Active</label></th>
                                <td>
                                    <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                                </td>
                            </tr>
                        </table>

                        <?php submit_button('Update Service'); ?>
                    </form>
                </div>
            </div>
        </div>

        <style>
            .modal {
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.4);
            }
            .modal-content {
                background-color: #fefefe;
                margin: 5% auto;
                padding: 20px;
                border: 1px solid #888;
                width: 80%;
                max-width: 500px;
                border-radius: 5px;
            }
            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
            }
            .close:hover { color: black; }
            .badge {
                display: inline-block;
                padding: 3px 8px;
                background: #ddd;
                border-radius: 3px;
                font-size: 12px;
            }
            .gowaste-form-section, .gowaste-list-section {
                margin: 20px 0;
                padding: 15px;
                background: #fff;
                border: 1px solid #ccc;
                border-radius: 5px;
            }
        </style>

        <script>
            jQuery(document).ready(function($) {
                // Edit service modal
                $(document).on('click', '.edit-service-btn', function(e) {
                    e.preventDefault();
                    var service = $(this).data('service');
                    $('#edit_service_id').val(service.id);
                    $('#edit_service_name').val(service.service_name);
                    $('#edit_description').val(service.description);
                    $('#edit_image_url').val(service.image_url);
                    $('#edit_is_active').prop('checked', service.is_active);
                    $('#edit-service-modal').fadeIn();
                });

                // Close modal
                $('.close').on('click', function() {
                    $('#edit-service-modal').fadeOut();
                });

                // Delete service
                $(document).on('click', '.delete-service-btn', function(e) {
                    e.preventDefault();
                    if (confirm('Delete this service? This will also delete all related categories and sizes.')) {
                        var serviceId = $(this).data('id');
                        $.post(ajaxurl, {
                            action: 'gowaste_delete_service',
                            service_id: serviceId
                        }, function() {
                            location.reload();
                        });
                    }
                });
            });
        </script>
        <?php
    }

    /**
     * Render Categories Tab
     */
    private function render_categories_tab() {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';
        $categories_table = $wpdb->prefix . 'gowaste_categories';

        $services = $wpdb->get_results("SELECT * FROM $services_table WHERE is_active = 1 ORDER BY service_name");
        $categories = $wpdb->get_results(
            "SELECT c.*, s.service_name FROM $categories_table c
             JOIN $services_table s ON c.service_id = s.id
             ORDER BY s.service_name, c.category_name"
        );
        ?>
        <div class="gowaste-services-container">
            <div class="gowaste-form-section">
                <h2>Add New Category</h2>
                <form method="POST" action="<?php echo esc_url(admin_url('admin.php?page=gowaste_services_setup')); ?>" class="gowaste-admin-form">
                    <?php wp_nonce_field('gowaste_services'); ?>
                    <input type="hidden" name="gowaste_action" value="add_category">

                    <table class="form-table">
                        <tr>
                            <th><label for="service_id">Service *</label></th>
                            <td>
                                <select name="service_id" id="service_id" required>
                                    <option value="">-- Select Service --</option>
                                    <?php foreach ($services as $service) : ?>
                                        <option value="<?php echo esc_attr($service->id); ?>">
                                            <?php echo esc_html($service->service_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="category_name">Category Name *</label></th>
                            <td>
                                <input type="text" name="category_name" id="category_name" required 
                                       placeholder="e.g., Small, Large, Extra Large">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="image_url">Image URL</label></th>
                            <td>
                                <input type="url" name="image_url" id="image_url" 
                                       placeholder="https://example.com/image.jpg">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="description">Description</label></th>
                            <td>
                                <textarea name="description" id="description" rows="3"
                                          placeholder="Category description"></textarea>
                            </td>
                            
                        </tr>
                    </table>

                    <?php submit_button('Add Category'); ?>
                </form>
            </div>

            <div class="gowaste-list-section">
                <h2>All Categories</h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Sizes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category) :
                            $size_count = $wpdb->get_var($wpdb->prepare(
                                "SELECT COUNT(*) FROM " . $wpdb->prefix . "gowaste_sizes WHERE category_id = %d",
                                $category->id
                            ));
                            ?>
                            <tr>
                                <td><?php echo esc_html($category->service_name); ?></td>
                                <td><strong><?php echo esc_html($category->category_name); ?></strong></td>
                                <td><?php echo esc_html(wp_trim_words($category->description, 10)); ?></td>
                                <td><span class="badge"><?php echo esc_attr($size_count); ?> Sizes</span></td>
                                <td><?php echo $category->is_active ? '<span class="badge" style="background:#4CAF50;color:white;">Active</span>' : '<span class="badge" style="background:#f44336;color:white;">Inactive</span>'; ?></td>
                                <td>
                                    <a href="#" class="button button-small edit-category-btn" data-category="<?php echo esc_attr(json_encode($category)); ?>">Edit</a>
                                    <a href="#" class="button button-small button-link-delete delete-category-btn" data-id="<?php echo esc_attr($category->id); ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Edit Category Modal -->
            <div id="edit-category-modal" class="modal" style="display:none;">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Edit Category</h2>
                    <form method="POST" class="gowaste-admin-form">
                        <?php wp_nonce_field('gowaste_services'); ?>
                        <input type="hidden" name="gowaste_action" value="update_category">
                        <input type="hidden" name="category_id" id="edit_category_id">

                        <table class="form-table">
                            <tr>
                                <th><label for="edit_category_name">Category Name *</label></th>
                                <td>
                                    <input type="text" name="category_name" id="edit_category_name" required>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_image_url">Image URL</label></th>
                                <td>
                                    <input type="url" name="image_url" id="edit_image_url">
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_cat_description">Description</label></th>
                                <td>
                                    <textarea name="description" id="edit_cat_description" rows="3"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_cat_is_active">Active</label></th>
                                <td>
                                    <input type="checkbox" name="is_active" id="edit_cat_is_active" value="1">
                                </td>
                            </tr>
                        </table>

                        <?php submit_button('Update Category'); ?>
                    </form>
                </div>
            </div>
        </div>

        <style>
            .modal {
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.4);
            }
            .modal-content {
                background-color: #fefefe;
                margin: 5% auto;
                padding: 20px;
                border: 1px solid #888;
                width: 80%;
                max-width: 500px;
                border-radius: 5px;
            }
            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
            }
            .close:hover { color: black; }
            .badge {
                display: inline-block;
                padding: 3px 8px;
                background: #ddd;
                border-radius: 3px;
                font-size: 12px;
            }
            .gowaste-form-section, .gowaste-list-section {
                margin: 20px 0;
                padding: 15px;
                background: #fff;
                border: 1px solid #ccc;
                border-radius: 5px;
            }
        </style>

        <script>
            jQuery(document).ready(function($) {
                // Edit category modal
                $(document).on('click', '.edit-category-btn', function(e) {
                    e.preventDefault();
                    var category = $(this).data('category');
                    $('#edit_category_id').val(category.id);
                    $('#edit_category_name').val(category.category_name);
                    $('#edit_image_url').val(category.image_url);
                    $('#edit_cat_description').val(category.description);
                    $('#edit_cat_is_active').prop('checked', category.is_active);
                    $('#edit-category-modal').fadeIn();
                });

                // Close modal
                $('.close').on('click', function() {
                    $('#edit-category-modal').fadeOut();
                });

                // Delete category
                $(document).on('click', '.delete-category-btn', function(e) {
                    e.preventDefault();
                    if (confirm('Delete this category? This will also delete all related sizes.')) {
                        var categoryId = $(this).data('id');
                        $.post(ajaxurl, {
                            action: 'gowaste_delete_category',
                            category_id: categoryId
                        }, function() {
                            location.reload();
                        });
                    }
                });
            });
        </script>
        <?php
    }

    /**
     * Render Sizes Tab
     */
    private function render_sizes_tab() {
        global $wpdb;
        $services_table = $wpdb->prefix . 'gowaste_services';
        $categories_table = $wpdb->prefix . 'gowaste_categories';
        $sizes_table = $wpdb->prefix . 'gowaste_sizes';

        $services = $wpdb->get_results("SELECT * FROM $services_table WHERE is_active = 1 ORDER BY service_name");
        $sizes = $wpdb->get_results(
            "SELECT s.*, c.category_name, sv.service_name FROM $sizes_table s
             JOIN $categories_table c ON s.category_id = c.id
             JOIN $services_table sv ON s.service_id = sv.id
             ORDER BY sv.service_name, c.category_name, s.size_name"
        );
        ?>
        <div class="gowaste-services-container">
            <div class="gowaste-form-section">
                <h2>Add New Size & Pricing</h2>
                <form method="POST" action="<?php echo esc_url(admin_url('admin.php?page=gowaste_services_setup')); ?>" class="gowaste-admin-form">
                    <?php wp_nonce_field('gowaste_services'); ?>
                    <input type="hidden" name="gowaste_action" value="add_size">

                    <table class="form-table">
                        <tr>
                            <th><label for="service_id_size">Service *</label></th>
                            <td>
                                <select name="service_id" id="service_id_size" required>
                                    <option value="">-- Select Service --</option>
                                    <?php foreach ($services as $service) : ?>
                                        <option value="<?php echo esc_attr($service->id); ?>">
                                            <?php echo esc_html($service->service_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="category_id_size">Category *</label></th>
                            <td>
                                <select name="category_id" id="category_id_size" required>
                                    <option value="">-- Select Category --</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="size_name">Size Name *</label></th>
                            <td>
                                <input type="text" name="size_name" id="size_name" required 
                                       placeholder="e.g., 3m³, 7.5m³, 9m³">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="image_url">Image URL</label></th>
                            <td>
                                <input type="url" name="image_url" id="image_url" 
                                       placeholder="https://example.com/image.jpg">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="size_description">Size Description</label></th>
                            <td>
                                <textarea name="size_description" id="size_description" rows="2"
                                          placeholder="e.g., General waste, 450kg limit"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="base_price">Base Price (£) *</label></th>
                            <td>
                                <input type="number" name="base_price" id="base_price" step="0.01" required>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="weight_limit">Weight Limit (kg)</label></th>
                            <td>
                                <input type="number" name="weight_limit" id="weight_limit">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="excess_charge">Excess Charge per kg (£)</label></th>
                            <td>
                                <input type="number" name="excess_charge_per_kg" id="excess_charge" step="0.01">
                            </td>
                        </tr>
                    </table>

                    <?php submit_button('Add Size'); ?>
                </form>
            </div>

            <div class="gowaste-list-section">
                <h2>All Sizes & Pricing</h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Category</th>
                            <th>Size</th>
                            <th>Description</th>
                            <th>Base Price</th>
                            <th>Weight Limit</th>
                            <th>Excess Charge</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sizes as $size) : ?>
                            <tr>
                                <td><?php echo esc_html($size->service_name); ?></td>
                                <td><?php echo esc_html($size->category_name); ?></td>
                                <td><strong><?php echo esc_html($size->size_name); ?></strong></td>
                                <td><?php echo esc_html(wp_trim_words($size->size_description, 8)); ?></td>
                                <td>£<?php echo number_format($size->base_price, 2); ?></td>
                                <td><?php echo esc_attr($size->weight_limit ? $size->weight_limit . ' kg' : '-'); ?></td>
                                <td><?php echo $size->excess_charge_per_kg ? '£' . number_format($size->excess_charge_per_kg, 2) : '-'; ?></td>
                                <td><?php echo $size->is_active ? '<span class="badge" style="background:#4CAF50;color:white;">Active</span>' : '<span class="badge" style="background:#f44336;color:white;">Inactive</span>'; ?></td>
                                <td>
                                    <a href="#" class="button button-small edit-size-btn" data-size="<?php echo esc_attr(json_encode($size)); ?>">Edit</a>
                                    <a href="#" class="button button-small button-link-delete delete-size-btn" data-id="<?php echo esc_attr($size->id); ?>">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Edit Size Modal -->
            <div id="edit-size-modal" class="modal" style="display:none;">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Edit Size & Pricing</h2>
                    <form method="POST" class="gowaste-admin-form">
                        <?php wp_nonce_field('gowaste_services'); ?>
                        <input type="hidden" name="gowaste_action" value="update_size">
                        <input type="hidden" name="size_id" id="edit_size_id">

                        <table class="form-table">
                            <tr>
                                <th><label for="edit_size_name">Size Name *</label></th>
                                <td>
                                    <input type="text" name="size_name" id="edit_size_name" required>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_image_url">Image URL</label></th>
                                <td>
                                    <input type="url" name="image_url" id="edit_image_url">
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_size_desc">Size Description</label></th>
                                <td>
                                    <textarea name="size_description" id="edit_size_desc" rows="2"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_base_price">Base Price (£) *</label></th>
                                <td>
                                    <input type="number" name="base_price" id="edit_base_price" step="0.01" required>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_weight_limit">Weight Limit (kg)</label></th>
                                <td>
                                    <input type="number" name="weight_limit" id="edit_weight_limit">
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_excess_charge">Excess Charge per kg (£)</label></th>
                                <td>
                                    <input type="number" name="excess_charge_per_kg" id="edit_excess_charge" step="0.01">
                                </td>
                            </tr>
                            <tr>
                                <th><label for="edit_size_is_active">Active</label></th>
                                <td>
                                    <input type="checkbox" name="is_active" id="edit_size_is_active" value="1">
                                </td>
                            </tr>
                        </table>

                        <?php submit_button('Update Size'); ?>
                    </form>
                </div>
            </div>
        </div>

        <style>
            .modal {
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.4);
            }
            .modal-content {
                background-color: #fefefe;
                margin: 5% auto;
                padding: 20px;
                border: 1px solid #888;
                width: 80%;
                max-width: 600px;
                border-radius: 5px;
                max-height: 90vh;
                overflow-y: auto;
            }
            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
            }
            .close:hover { color: black; }
            .badge {
                display: inline-block;
                padding: 3px 8px;
                background: #ddd;
                border-radius: 3px;
                font-size: 12px;
            }
            .gowaste-form-section, .gowaste-list-section {
                margin: 20px 0;
                padding: 15px;
                background: #fff;
                border: 1px solid #ccc;
                border-radius: 5px;
            }
        </style>

        <script>
            jQuery(document).ready(function($) {
                // Load categories based on service selection
                $('#service_id_size').on('change', function() {
                    var serviceId = $(this).val();
                    if (serviceId) {
                        $.get(ajaxurl, {
                            action: 'gowaste_get_categories',
                            service_id: serviceId
                        }, function(response) {
                            if (response.success) {
                                var options = '<option value="">-- Select Category --</option>';
                                $.each(response.data, function(i, cat) {
                                    options += '<option value="' + cat.id + '">' + cat.category_name + '</option>';
                                });
                                $('#category_id_size').html(options);
                            }
                        });
                    }
                });

                // Edit size modal
                $(document).on('click', '.edit-size-btn', function(e) {
                    e.preventDefault();
                    var size = $(this).data('size');
                    $('#edit_size_id').val(size.id);
                    $('#edit_size_name').val(size.size_name);
                    $('#edit_size_desc').val(size.size_description);
                    $('#edit_base_price').val(size.base_price);
                    $('#edit_weight_limit').val(size.weight_limit);
                    $('#edit_excess_charge').val(size.excess_charge_per_kg);
                    $('#edit_size_is_active').prop('checked', size.is_active);
                    $('#edit-size-modal').fadeIn();
                });

                // Close modal
                $('.close').on('click', function() {
                    $('#edit-size-modal').fadeOut();
                });

                // Delete size
                $(document).on('click', '.delete-size-btn', function(e) {
                    e.preventDefault();
                    if (confirm('Delete this size and pricing?')) {
                        var sizeId = $(this).data('id');
                        $.post(ajaxurl, {
                            action: 'gowaste_delete_size',
                            size_id: sizeId
                        }, function() {
                            location.reload();
                        });
                    }
                });
            });
        </script>
        <?php
    }
}

new GoWaste_Services_Admin();
?>
