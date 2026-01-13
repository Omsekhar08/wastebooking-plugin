# GoWaste Booking Plugin - Complete Implementation Guide

## Plugin Structure Overview

Your WordPress plugin is now fully structured and ready to use. Here's a complete breakdown:

---

## 📁 FOLDER & FILE STRUCTURE

```
gowaste-booking/
├── 📄 gowaste-booking.php              (Main plugin file - entry point)
│
├── 📁 admin/
│   └── 📄 gowaste-admin-pages.php      (Admin dashboard & management pages)
│
├── 📁 includes/
│   ├── 📄 gowaste-booking-db.php       (Database table creation & setup)
│   ├── 📄 gowaste-booking-queries.php  (All database CRUD operations)
│   ├── 📄 gowaste-booking-shortcodes.php (Public booking form + AJAX)
│   ├── 📄 gowaste-booking-user.php     (Customer portal functions)
│   └── 📄 gowaste-booking-functions.php (Legacy/backward compatibility)
│
├── 📁 asstes/
│   ├── 📄 admin.css                   (Admin panel styling)
│   └── 📄 admin.js                    (Admin JavaScript interactions)
│
├── 📄 README.md                       (Full documentation)
└── 📄 QUICK-START.md                  (Quick reference guide)
```

---

## 🗄️ DATABASE STRUCTURE

### Table 1: wp_gowaste_bookings
**Purpose:** Stores all booking records

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Unique booking ID |
| customer_id | BIGINT (FK) | Link to customer |
| address | VARCHAR(255) | Service address |
| bin_type | VARCHAR(50) | 'residential' or 'commercial' |
| skip_size | VARCHAR(50) | '30m', '60m', or '80m' |
| waste_type | VARCHAR(100) | 'general_waste' or 'specific' |
| drop_off_date | DATETIME | Service start date |
| pickup_date | DATETIME | Service end date |
| payment_status | VARCHAR(50) | 'pending', 'completed', 'failed' |
| booking_status | VARCHAR(50) | 'pending', 'confirmed', 'completed', 'cancelled' |
| total_price | DECIMAL(10,2) | Calculated price |
| special_notes | TEXT | Customer notes |
| created_at | TIMESTAMP | Record creation time |
| updated_at | TIMESTAMP | Last update time |

### Table 2: wp_gowaste_customers
**Purpose:** Stores customer information

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Unique customer ID |
| user_id | BIGINT (FK) | Link to WordPress user |
| first_name | VARCHAR(100) | Customer first name |
| last_name | VARCHAR(100) | Customer last name |
| email | VARCHAR(100) | Unique email address |
| phone | VARCHAR(20) | Contact number |
| address | VARCHAR(255) | Customer address |
| city | VARCHAR(100) | City |
| postcode | VARCHAR(20) | Postal code |
| created_at | TIMESTAMP | Registration date |
| updated_at | TIMESTAMP | Last update |

### Table 3: wp_gowaste_services
**Purpose:** Stores service pricing configuration

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (PK) | Service ID |
| service_name | VARCHAR(100) | Display name |
| bin_type | VARCHAR(50) | 'residential' or 'commercial' |
| skip_size | VARCHAR(50) | '30m', '60m', or '80m' |
| waste_type | VARCHAR(100) | 'general_waste' or 'specific' |
| base_price | DECIMAL(10,2) | Starting price |
| price_per_day | DECIMAL(10,2) | Daily rate |
| is_active | TINYINT(1) | Active status |
| created_at | TIMESTAMP | Creation date |
| updated_at | TIMESTAMP | Last update |

---

## 📋 FORM FIELDS (Based on Image)

### 1. Your Address Section
- **Address Input**: Text field for service location
- **Postcode Input**: Postal code field

### 2. Bin Type Selection
- **Residential**: For household/domestic waste
- **Commercial**: For business/commercial waste

### 3. Skip Size Selection
- **30m Skip**: Smallest option, lowest price
- **60m Skip**: Medium option
- **80m Skip**: Largest option, highest price

### 4. Waste Type Selection
- **General Waste**: Regular household/office waste
- **Specific**: Construction waste (brick, concrete, stone, debris)

### 5. Hire Dates
- **Drop Off Date**: When skip is delivered
- **Pick Up Date**: When skip is collected
- Pricing automatically includes 4 days; additional days charged at daily rate

### 6. Customer Details
- First Name
- Last Name
- Email Address
- Phone Number
- Special Notes/Requests

### 7. Payment Section
- Displays calculated total price automatically
- Price updates as user changes selections

---

## 🔧 CORE FUNCTIONS & CLASSES

### Class: GoWaste_Booking_DB
**File:** `includes/gowaste-booking-db.php`

```php
GoWaste_Booking_DB::create_tables()        // Creates all tables
GoWaste_Booking_DB::insert_default_services() // Adds default pricing
GoWaste_Booking_DB::drop_tables()          // Removes tables
```

### Class: GoWaste_Booking_Queries
**File:** `includes/gowaste-booking-queries.php`

```php
save_customer($customer_data)               // Create/update customer
create_booking($booking_data)               // Create new booking
get_booking($booking_id)                    // Get booking details
get_all_bookings($filters, $limit, $offset) // List bookings with filters
get_customer_bookings($customer_id)         // Get customer's bookings
update_booking_status($booking_id, $status) // Update status
calculate_booking_price(...)                // Calculate total price
get_service_price(...)                      // Get pricing for service
count_bookings_by_status()                  // Get status statistics
delete_booking($booking_id)                 // Delete booking
```

### Class: GoWaste_Booking_Shortcode
**File:** `includes/gowaste-booking-shortcodes.php`

```php
render_booking_form()    // Display frontend form
ajax_calculate_price()   // AJAX price calculation
ajax_submit_booking()    // AJAX booking submission
```

### Class: GoWaste_Booking_Admin
**File:** `admin/gowaste-admin-pages.php`

```php
add_admin_menu()         // Create admin menu items
bookings_page()          // All bookings listing
booking_detail_page()    // Single booking details
new_booking_page()       // Manual booking creation
customers_page()         // Customer listing
services_page()          // Service pricing management
reports_page()           // Statistics & reports
```

### Class: GoWaste_Booking_User
**File:** `includes/gowaste-booking-user.php`

```php
my_bookings_shortcode()  // Display customer's bookings
ajax_cancel_booking()    // Cancel pending booking
```

---

## 🎯 PRICING CALCULATION

**Formula:**
```
Total Price = Base Price + (Number of Days × Daily Rate)

Where:
Number of Days = Pickup Date - Drop Off Date
```

**Example:**
- Service: Residential 30m General Waste
- Base Price: £50
- Daily Rate: £5/day
- Drop Off: 2025-01-20
- Pick Up: 2025-01-24
- Days: 4
- Total: £50 + (4 × £5) = £70

**Default Prices:**

| Bin Type | Size | General | General/Day | Specific | Specific/Day |
|----------|------|---------|------------|----------|-------------|
| Residential | 30m | £50 | £5 | £60 | £6 |
| Residential | 60m | £75 | £7.50 | £85 | £8.50 |
| Residential | 80m | £100 | £10 | £110 | £11 |
| Commercial | 30m | £75 | £7.50 | £90 | £9 |
| Commercial | 60m | £110 | £11 | £130 | £13 |
| Commercial | 80m | £150 | £15 | £170 | £17 |

---

## 🎨 FORM STYLING

The booking form includes:
- **Dark theme** (black background, yellow accents)
- **Responsive design** (works on mobile, tablet, desktop)
- **Interactive elements** (radio buttons with visual feedback)
- **Dynamic pricing** (updates as user selects options)
- **Form validation** (required fields, date validation)

### Color Scheme
- **Background:** #1a1a1a (dark)
- **Text:** #ffffff (white)
- **Accents:** #ffff00 (bright yellow)
- **Borders:** #333, #444 (dark grays)

---

## 🚀 GETTING STARTED (Step by Step)

### Step 1: Activate Plugin
1. Go to WordPress Admin → Plugins
2. Find "GoWaste Booking"
3. Click "Activate"
→ Database tables created automatically

### Step 2: Add Booking Form to Website
1. Create new page or edit existing
2. Add shortcode: `[gowaste_booking_form]`
3. Publish page

### Step 3: Test the Form
1. Visit the page with the shortcode
2. Fill in the form
3. Test price calculations
4. Submit test booking

### Step 4: Check Admin Panel
1. Go to WordPress Admin → GoWaste Bookings
2. Verify test booking appears in list
3. Click on booking to see full details

### Step 5: Configure Pricing (Optional)
1. Go to GoWaste Bookings → Services & Pricing
2. Edit any service to change prices
3. Changes apply automatically to future bookings

### Step 6: Add Customer Portal (Optional)
1. Create page for logged-in users
2. Add shortcode: `[gowaste_my_bookings]`
3. Customers can view and cancel their bookings

---

## 🔗 HOOKS & ACTIONS

### Hook: gowaste_booking_created
Fires when a new booking is created.

```php
add_action('gowaste_booking_created', function($booking_id) {
    // Send notifications, update stock, etc.
});
```

### Hook: gowaste_booking_created_notification
Fires to send email notifications.

```php
add_action('gowaste_booking_created_notification', function($booking_id) {
    $booking = gowaste_get_booking($booking_id);
    // Send emails to customer and admin
});
```

---

## 📧 EMAIL NOTIFICATIONS

**Automatic Emails Sent:**

1. **Customer Confirmation**
   - Sent to customer email
   - Contains booking ID and summary
   - Shows service details and price

2. **Admin Notification**
   - Sent to admin email
   - Contains customer details
   - Contains booking summary

**Edit Email Content:**
Edit `gowaste_booking_created_notification` hook in `gowaste-booking.php`

---

## 🛡️ SECURITY FEATURES

✅ **Nonce Verification** - CSRF protection on all forms
✅ **Input Sanitization** - All inputs sanitized before use
✅ **Capability Checks** - Only admins can access admin pages
✅ **User Verification** - Only customers can see their own bookings
✅ **SQL Prepared Statements** - Protection against SQL injection

---

## 📱 RESPONSIVE DESIGN

The booking form automatically adjusts for:
- ✅ Desktop (full width, side-by-side elements)
- ✅ Tablet (single column, optimized spacing)
- ✅ Mobile (full width, stacked layout)

---

## 🔍 ADMIN DASHBOARD FEATURES

### Main Bookings Page
- View all bookings in table format
- Status indicators (pending, confirmed, completed, cancelled)
- Payment status badges
- Quick view/delete actions
- Statistics boxes showing status counts

### Booking Details
- Full booking information
- Customer details
- Service details
- Update booking status
- Update payment status
- Delete option

### Add Manual Booking
- Create booking directly from admin
- Useful for phone orders
- Same form as customer-facing form

### Customers Page
- List all customers
- Contact information
- Join date
- Search/sort capability

### Services & Pricing
- View all service combinations
- Edit pricing
- Activate/deactivate services
- 12 pre-configured services

### Reports
- Total booking count
- Total revenue (paid bookings)
- Pending payment amount

---

## 📝 SHORTCODES

### Booking Form
```
[gowaste_booking_form]
```
Displays the booking form that customers use to request services.

### My Bookings (Customer Portal)
```
[gowaste_my_bookings]
```
Displays logged-in customer's booking history. Shows:
- All their bookings
- Status of each booking
- Service details
- Price
- Ability to cancel pending bookings

---

## 🧪 TESTING CHECKLIST

- [ ] Plugin activated successfully
- [ ] Database tables created
- [ ] Booking form displays on page
- [ ] Form validation works (required fields)
- [ ] Price calculation works (updates on change)
- [ ] Form submission creates booking
- [ ] Booking appears in admin
- [ ] Admin can view booking details
- [ ] Admin can update booking status
- [ ] Emails are sent to customer and admin
- [ ] Customer portal shows bookings
- [ ] Customer can cancel pending booking

---

## 🐛 TROUBLESHOOTING

### Problem: Form not showing
**Solution:**
1. Check page has correct shortcode: `[gowaste_booking_form]`
2. Verify plugin is activated
3. Clear WordPress cache
4. Check browser console for JavaScript errors

### Problem: Price not calculating
**Solution:**
1. Open browser dev tools (F12)
2. Check Console tab for errors
3. Make sure jQuery is loaded
4. Verify services are configured in admin

### Problem: Bookings not appearing in admin
**Solution:**
1. Check plugin is activated
2. Go to admin → GoWaste Bookings
3. Verify database tables exist (check WordPress database)
4. Check WordPress error log

### Problem: Emails not sending
**Solution:**
1. Verify admin email in Settings
2. Check hosting supports mail() function
3. Consider using "WP Mail SMTP" plugin
4. Check spam folder

---

## 📚 FILE DESCRIPTIONS

| File | Purpose | Key Classes |
|------|---------|-------------|
| gowaste-booking.php | Plugin entry point, hooks setup | N/A |
| gowaste-booking-db.php | Database table creation | GoWaste_Booking_DB |
| gowaste-booking-queries.php | Database operations | GoWaste_Booking_Queries |
| gowaste-booking-shortcodes.php | Frontend booking form | GoWaste_Booking_Shortcode |
| gowaste-booking-user.php | Customer portal | GoWaste_Booking_User |
| gowaste-admin-pages.php | Admin dashboard | GoWaste_Booking_Admin |
| admin.css | Admin styling | N/A |
| admin.js | Admin interactions | N/A |

---

## 🔐 USER CAPABILITIES

**Required for Admin Pages:**
- `manage_options` (Administrator only)

**Customer Access:**
- `[gowaste_my_bookings]` - Login required
- Customers only see their own bookings

---

## 🎓 CUSTOMIZATION EXAMPLES

### Example 1: Add Custom Field
1. Add field to form: `includes/gowaste-booking-shortcodes.php`
2. Add column to table: `includes/gowaste-booking-db.php`
3. Update save function: `includes/gowaste-booking-queries.php`

### Example 2: Change Email Template
Edit the `gowaste_booking_created_notification` hook in `gowaste-booking.php`

### Example 3: Add Admin Email
Edit email sending code in `gowaste-booking.php`

### Example 4: Custom Pricing Logic
Create filter in `gowaste-booking-queries.php` `calculate_booking_price()` function

---

## 📊 FEATURE SUMMARY

✅ Complete booking system
✅ 3 database tables with proper relationships
✅ Admin dashboard with full CRUD operations
✅ Public booking form with dynamic pricing
✅ Customer portal
✅ Email notifications
✅ Responsive design
✅ Security features (nonce, sanitization)
✅ 12 pre-configured services
✅ Flexible pricing system
✅ Status management
✅ Payment tracking

---

## 🚀 NEXT STEPS

1. Activate the plugin
2. Add booking form to your website
3. Test the form
4. Configure prices if needed
5. Customize styling (optional)
6. Add customer portal (optional)
7. Set up email notifications

---

**Last Updated:** January 2025
**Version:** 1.0.0
**Status:** Ready for Production
