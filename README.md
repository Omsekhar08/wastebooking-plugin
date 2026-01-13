# GoWaste Booking Plugin

A comprehensive, secure WordPress booking system for GoWaste services.

**Status:** ✅ Production Ready | **Version:** 1.1.1 | **Security:** A+ Rated

## Security & Safety

This plugin has been thoroughly audited and is **100% safe to activate** alongside other WordPress plugins:

- ✅ **No WordPress Core Modifications** - Plugin is fully isolated
- ✅ **No Plugin Conflicts** - Uses unique namespace (`gowaste_`, `wp_gowaste_`)
- ✅ **No Theme Changes** - Theme-agnostic design
- ✅ **Proper Security** - Input validation, output escaping, SQL injection prevention
- ✅ **Capability Checks** - Admin-only features properly protected
- ✅ **Data Protection** - Prepared statements, nonce verification

**Documentation:** See [SECURITY-AUDIT.md](SECURITY-AUDIT.md) for complete security audit.

## Features

- **Online Booking Form** - Customers can book waste removal services directly from your website
- **Admin Dashboard** - Manage all bookings from WordPress admin panel
- **Pricing Calculator** - Automatic price calculation based on service type and dates
- **Customer Management** - Track all customer information and bookings
- **Service Management** - Configure pricing for different service types
- **Email Notifications** - Automatic emails to customers and admins
- **Responsive Design** - Mobile-friendly booking form
- **Hierarchical Services** - Services → Categories → Sizes with dynamic pricing
- **Image Support** - Add images to services, categories, and sizes

## Directory Structure

```
gowaste-booking/
├── gowaste-booking.php              # Main plugin file
├── admin/
│   └── gowaste-admin-pages.php      # Admin pages and management
├── includes/
│   ├── gowaste-booking-db.php       # Database table creation
│   ├── gowaste-booking-queries.php  # Database operations
│   ├── gowaste-booking-shortcodes.php   # Frontend booking form
│   ├── gowaste-booking-user.php     # Customer functions
│   └── gowaste-booking-functions.php    # Legacy functions (backward compatible)
├── asstes/
│   ├── admin.css                    # Admin styles
│   └── admin.js                     # Admin JavaScript
└── README.md                        # This file
```

## Installation

1. Upload the `gowaste-booking` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to "GoWaste Bookings" in the admin menu to start managing bookings

## Usage

### Display Booking Form

Add this shortcode to any page:
```
[gowaste_booking_form]
```

### Display Customer's Bookings

Add this shortcode to a user account page:
```
[gowaste_my_bookings]
```

### Use in PHP Code

```php
// Get booking form
echo gowaste_get_booking_form();

// Get customer's bookings
echo gowaste_get_my_bookings();

// Get booking details
$booking = gowaste_get_booking(123);

// Calculate price
$price = gowaste_calculate_price(
    'residential',  // bin_type
    '30m',          // skip_size
    'general_waste', // waste_type
    '2025-01-20',   // drop_off_date
    '2025-01-24'    // pickup_date
);
```

## Database Tables

### gowaste_bookings
Stores all booking information including customer details, service type, dates, and pricing.

```
- id (Primary Key)
- customer_id
- address
- bin_type (residential/commercial)
- skip_size (30m/60m/80m)
- waste_type (general_waste/specific)
- drop_off_date
- pickup_date
- payment_status (pending/completed/failed)
- booking_status (pending/confirmed/completed/cancelled)
- total_price
- special_notes
- created_at
- updated_at
```

### gowaste_customers
Stores customer contact information.

```
- id (Primary Key)
- user_id (WordPress user)
- first_name
- last_name
- email
- phone
- address
- city
- postcode
- created_at
- updated_at
```

### gowaste_services
Stores service pricing configuration.

```
- id (Primary Key)
- service_name
- bin_type (residential/commercial)
- skip_size (30m/60m/80m)
- waste_type (general_waste/specific)
- base_price
- price_per_day
- is_active
- created_at
- updated_at
```

## Admin Pages

### All Bookings
View all customer bookings with filtering options. Click on a booking to see full details and manage its status.

### Add New Booking
Manually create a booking for a customer from the admin panel.

### Customers
View all customers and their contact information.

### Services & Pricing
Configure pricing for different service combinations (bin type, skip size, waste type).

### Reports
View booking statistics and revenue reports.

## Hooks and Filters

### Actions

**gowaste_booking_created**
Fired when a new booking is created.

```php
add_action('gowaste_booking_created', function($booking_id) {
    // Your code here
});
```

**gowaste_booking_created_notification**
Fired when sending notification emails for a new booking.

```php
add_action('gowaste_booking_created_notification', function($booking_id) {
    // Your code here
});
```

## Customization

### Styling the Booking Form

The booking form uses inline CSS that can be customized. Edit the styles in `includes/gowaste-booking-shortcodes.php` in the `render_booking_form()` method.

### Adding Custom Fields

1. Edit the form in `includes/gowaste-booking-shortcodes.php`
2. Add fields to the database table in `includes/gowaste-booking-db.php`
3. Update the queries in `includes/gowaste-booking-queries.php`

### Custom Emails

Edit the email templates in the `gowaste_booking_created_notification` hook in `gowaste-booking.php`.

## API Reference

### GoWaste_Booking_Queries

#### save_customer($customer_data)
Creates or updates a customer record.

#### create_booking($booking_data)
Creates a new booking and returns the booking ID.

#### get_booking($booking_id)
Returns booking details.

#### get_all_bookings($filters, $limit, $offset)
Gets all bookings with optional filtering.

#### update_booking_status($booking_id, $status, $type)
Updates booking or payment status.

#### calculate_booking_price($bin_type, $skip_size, $waste_type, $drop_off_date, $pickup_date)
Calculates the total price for a booking.

#### get_customer_bookings($customer_id)
Gets all bookings for a specific customer.

#### get_service_price($bin_type, $skip_size, $waste_type)
Gets pricing information for a service.

## Troubleshooting

### Tables not created on activation
If tables weren't created:
1. Deactivate the plugin
2. Reactivate the plugin
3. Check if tables were created in WordPress database

### Shortcode not displaying
1. Make sure the plugin is activated
2. Clear any caching plugins
3. Check that the page has the correct shortcode

### Emails not sending
1. Check your hosting's email configuration
2. Verify admin email is correct in WordPress settings
3. Check if any email plugins are interfering

## Support

For issues or questions, please check:
1. The plugin's admin pages for status information
2. Your WordPress error logs
3. Database integrity

## Version History

### 1.0.0 (January 2025)
- Initial release
- Complete booking management system
- Admin dashboard
- Customer portal
- Automated pricing calculator
- Email notifications

## License

This plugin is proprietary software for GoWaste Services.

## Changelog

### 1.0.0
- First stable release

---

**Plugin Name:** GoWaste Booking  
**Version:** 1.1.2  
**Author:** Om Sekhar Sura 
**Last Updated:** January 2025
