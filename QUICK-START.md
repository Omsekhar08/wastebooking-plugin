# GoWaste Booking Plugin - Quick Start Guide

## Getting Started

### 1. Activate the Plugin
- Go to WordPress Admin → Plugins
- Find "GoWaste Booking" in the list
- Click "Activate"

### 2. Database Setup
- The plugin automatically creates tables on activation:
  - `wp_gowaste_bookings` - Stores all bookings
  - `wp_gowaste_customers` - Stores customer info
  - `wp_gowaste_services` - Stores pricing

### 3. Add Booking Form to Your Website

**Method 1: Add via Page**
1. Go to WordPress Admin → Pages → Add New
2. Type your page title (e.g., "Book Our Service")
3. Add shortcode: `[gowaste_booking_form]`
4. Publish the page

**Method 2: Add via Widget**
If using a theme that supports widgets, you can add the shortcode via a text widget.

### 4. View Bookings in Admin

1. Go to WordPress Admin → GoWaste Bookings
2. View all bookings in the main list
3. Click on any booking to see full details
4. Update booking status, payment status, or delete

### 5. Configure Services & Pricing

1. Go to WordPress Admin → GoWaste Bookings → Services & Pricing
2. The default services are already configured with starting prices:
   - Residential: £50-£110 base price
   - Commercial: £75-£170 base price
3. Edit any service to change pricing

### 6. View Reports

1. Go to WordPress Admin → GoWaste Bookings → Reports
2. See total bookings, revenue, and pending payments

---

## Form Fields Explained

### Address Section
- Customer's delivery address and postcode for service

### Bin Type
- **Residential**: For household waste
- **Commercial**: For business waste

### Skip Size
- **30m Skip**: Smallest capacity
- **60m Skip**: Medium capacity
- **80m Skip**: Largest capacity

### Waste Type
- **General Waste**: Standard household/business waste
- **Specific**: Construction debris, concrete, bricks, stone

### Hire Dates
- **Drop Off**: Date when skip is delivered
- **Pick Up**: Date when skip is collected
- Standard pricing includes 4 days; additional days charged per day

### Payment Section
- Shows estimated total price
- Price is calculated automatically based on selections
- Pricing formula: Base Price + (Days × Price Per Day)

---

## Default Pricing

### Residential
- 30m Skip: £50 base + £5/day
- 60m Skip: £75 base + £7.50/day
- 80m Skip: £100 base + £10/day

### Commercial
- 30m Skip: £75 base + £7.50/day
- 60m Skip: £110 base + £11/day
- 80m Skip: £150 base + £15/day

---

## Customer Journey

1. **Customer visits booking page**
   - Fills in address
   - Selects bin type (residential/commercial)
   - Chooses skip size (30m/60m/80m)
   - Selects waste type (general/specific)
   - Picks drop-off and pick-up dates
   - Price calculates automatically
   - Enters contact details
   - Submits booking

2. **Confirmation**
   - Customer sees success message
   - Gets booking ID
   - Receives confirmation email

3. **Admin Notification**
   - Administrator receives email about new booking
   - Can view in admin panel
   - Can update status and payment

4. **Customer Portal** (Optional)
   - Use shortcode `[gowaste_my_bookings]` on account page
   - Customers can view their bookings
   - Can cancel pending bookings

---

## Common Tasks

### Create a Booking Manually
1. GoWaste Bookings → Add New Booking
2. Fill in all customer and service details
3. Click "Create Booking"

### Change Booking Status
1. Click on booking in the list
2. Select new status (Pending/Confirmed/Completed/Cancelled)
3. Click "Update Status"

### Mark as Paid
1. Click on booking details
2. Change payment status to "Completed"
3. Click "Update Payment"

### Delete a Booking
1. Click on booking in the list
2. Click "Delete" or go to details and use "Delete Booking" button
3. Confirm deletion

### Update Service Pricing
1. GoWaste Bookings → Services & Pricing
2. Find the service you want to edit
3. Click "Edit"
4. Update base price and/or price per day
5. Save changes

---

## Shortcodes Reference

```
[gowaste_booking_form]          - Display booking form
[gowaste_my_bookings]           - Display customer's bookings (login required)
```

---

## Template Tags (for developers)

```php
<?php
// Display booking form
echo gowaste_get_booking_form();

// Display customer bookings
echo gowaste_get_my_bookings();

// Get single booking data
$booking = gowaste_get_booking(123);
echo $booking->total_price;

// Calculate price manually
$price = gowaste_calculate_price(
    'residential',
    '30m',
    'general_waste',
    '2025-01-20',
    '2025-01-24'
);
echo 'Price: £' . $price;
?>
```

---

## Email Notifications

The plugin automatically sends:

**To Customer:**
- Booking confirmation with booking ID
- Service details and total price

**To Admin:**
- New booking notification
- Customer contact information

Edit email templates in `gowaste-booking.php` → Search for "gowaste_booking_created_notification"

---

## Troubleshooting

### Booking form not showing?
✓ Check page has correct shortcode: `[gowaste_booking_form]`
✓ Clear browser cache
✓ Try in incognito mode
✓ Check plugin is activated

### Prices not calculating?
✓ JavaScript console shows errors? Check browser dev tools
✓ Make sure jQuery is loaded
✓ Check services are configured in admin

### Emails not sending?
✓ Check admin email is correct: WordPress Settings
✓ Hosting must support mail() function
✓ Check spam folder
✓ Use a mail plugin like "WP Mail SMTP"

### Can't access admin pages?
✓ Verify user has "manage_options" capability
✓ Check user role is Administrator

---

## File Structure Quick Reference

```
gowaste-booking/
├── gowaste-booking.php          ← Main plugin file
├── admin/
│   └── gowaste-admin-pages.php  ← Admin management pages
├── includes/
│   ├── gowaste-booking-db.php   ← Database tables setup
│   ├── gowaste-booking-queries.php ← Database operations
│   ├── gowaste-booking-shortcodes.php ← Booking form & AJAX
│   └── gowaste-booking-user.php ← Customer functions
├── asstes/
│   ├── admin.css                ← Admin panel styling
│   └── admin.js                 ← Admin JavaScript
└── README.md                    ← Full documentation
```

---

## Next Steps

1. ✅ Plugin activated
2. ✅ Add booking form to a page
3. ✅ Test the booking form
4. ✅ Configure pricing if needed
5. ✅ Set up customer portal (optional)
6. ✅ Customize styling (optional)
7. ✅ Add to navigation menu

---

**Need Help?**
Check the full README.md for detailed documentation or review the code comments in each file.

---

Last Updated: January 2025
