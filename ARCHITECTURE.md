# GoWaste Booking Plugin - Architecture & Flow Diagrams

## 1. PLUGIN ARCHITECTURE

```
┌─────────────────────────────────────────────────────────────┐
│                     WordPress Plugin                          │
│            gowaste-booking.php (Main Entry Point)             │
└────────────────┬────────────────────────────────────────────┘
                 │
        ┌────────┴────────┐
        │                 │
┌───────▼──────────┐  ┌──▼──────────────────┐
│ On Activation    │  │  On Deactivation    │
│ - Create Tables  │  │ - Drop Tables       │
│ - Add Services   │  │ (Optional)          │
└──────────────────┘  └─────────────────────┘
        │
        │ Loads Supporting Files
        │
    ┌───┴────────────────────────────────┬──────────────┬──────────────┐
    │                                    │              │              │
┌───▼────────────────┐  ┌───────────────▼──┐  ┌───────▼──────┐  ┌──▼─────────┐
│   Database Setup   │  │  Admin Functions │  │ Frontend Form│  │   User     │
│                    │  │                  │  │              │  │  Functions │
│ - Tables Creation  │  │ - Admin Pages    │  │ - Shortcode  │  │            │
│ - Services Config  │  │ - Manage Bookings│  │ - AJAX Calls │  │ - Bookings │
│ - Queries Class    │  │ - Reports        │  │ - Pricing    │  │ - Portal   │
└────────────────────┘  └──────────────────┘  └──────────────┘  └────────────┘
```

---

## 2. CUSTOMER BOOKING FLOW

```
START
  │
  ├─ Customer visits booking page
  │  └─ Page loads [gowaste_booking_form] shortcode
  │
  ├─ Customer fills form:
  │  ├─ Address & Postcode
  │  ├─ Bin Type (Residential/Commercial)
  │  ├─ Skip Size (30m/60m/80m)
  │  ├─ Waste Type (General/Specific)
  │  ├─ Drop Off Date
  │  ├─ Pick Up Date
  │  ├─ Customer Details
  │  └─ Special Notes
  │
  ├─ Price calculates automatically
  │  └─ JavaScript detects change
  │     └─ AJAX calls ajax_calculate_price
  │        └─ Returns calculated price
  │           └─ Updates total on page
  │
  ├─ Customer submits form
  │  └─ Form validates (client-side)
  │     └─ AJAX posts to ajax_submit_booking
  │        └─ Server validates & sanitizes inputs
  │           └─ Saves customer record
  │              └─ Creates booking record
  │                 └─ Calculates final price
  │                    └─ Sends emails
  │                       └─ Returns success message
  │
  └─ Booking confirmation shown with ID
     │
     ├─ Email sent to customer
     └─ Email sent to admin
     
END
```

---

## 3. DATABASE RELATIONSHIPS

```
┌──────────────────────────────┐
│   wp_gowaste_customers        │
├──────────────────────────────┤
│ id (PK)                       │
│ user_id (FK)                  │
│ first_name                    │
│ last_name                     │
│ email                         │
│ phone                         │
│ address                       │
│ city                          │
│ postcode                      │
│ created_at                    │
└──────────────────────────────┘
           │
           │ (1 to Many)
           │ customer_id
           │
           ▼
┌──────────────────────────────┐
│   wp_gowaste_bookings         │
├──────────────────────────────┤
│ id (PK)                       │
│ customer_id (FK) ─────────────┤─ REFERENCES customers.id
│ address                       │
│ bin_type                      │
│ skip_size                     │
│ waste_type                    │
│ drop_off_date                 │
│ pickup_date                   │
│ payment_status                │
│ booking_status                │
│ total_price                   │
│ special_notes                 │
│ created_at                    │
│ updated_at                    │
└──────────────────────────────┘


┌──────────────────────────────┐
│   wp_gowaste_services         │
├──────────────────────────────┤
│ id (PK)                       │
│ service_name                  │
│ bin_type                      │
│ skip_size                     │
│ waste_type                    │
│ base_price                    │
│ price_per_day                 │
│ is_active                     │
│ created_at                    │
└──────────────────────────────┘
           │
           │ (Referenced for pricing)
           │ when calculating bookings
           │
           ▼
┌──────────────────────────────┐
│   Price Calculation           │
│   = base_price +              │
│     (days × price_per_day)    │
└──────────────────────────────┘
```

---

## 4. ADMIN WORKFLOW

```
WordPress Admin Dashboard
            │
            │ GoWaste Bookings Menu
            │
        ┌───┴──────────────────┬─────────────────┬────────────┬─────────────┐
        │                      │                 │            │             │
        ▼                      ▼                 ▼            ▼             ▼
    All Bookings         New Booking         Customers    Services        Reports
        │                    │                   │           │             │
    ┌───┴───┐            ┌───┴───┐          ┌───┴─┐      ┌──┴──┐      ┌──┴──┐
    │       │            │       │          │     │      │     │      │    │
    List   View          Manual  Submit    View  Filter  Edit  View   Stats Info
 Bookings Detail       Creation Form    Bookings        Prices
    │
    ├─ Update Status (Pending/Confirmed/Completed/Cancelled)
    ├─ Update Payment (Pending/Completed/Failed)
    └─ Delete Booking
```

---

## 5. FILE RELATIONSHIPS

```
gowaste-booking.php (Main)
    │
    ├─ Loads: gowaste-booking-db.php
    │  ├─ Class: GoWaste_Booking_DB
    │  └─ Creates: Database tables
    │
    ├─ Loads: gowaste-booking-queries.php
    │  ├─ Class: GoWaste_Booking_Queries
    │  └─ Methods: All database operations
    │
    ├─ Loads: gowaste-admin-pages.php
    │  ├─ Class: GoWaste_Booking_Admin
    │  └─ Admin Pages:
    │     ├─ All Bookings
    │     ├─ New Booking
    │     ├─ Customers
    │     ├─ Services
    │     └─ Reports
    │
    ├─ Loads: gowaste-booking-shortcodes.php
    │  ├─ Class: GoWaste_Booking_Shortcode
    │  ├─ Shortcode: [gowaste_booking_form]
    │  ├─ AJAX: Price calculation
    │  └─ AJAX: Booking submission
    │
    └─ Loads: gowaste-booking-user.php
       ├─ Class: GoWaste_Booking_User
       ├─ Shortcode: [gowaste_my_bookings]
       └─ AJAX: Cancel booking
```

---

## 6. PRICING CALCULATION FLOW

```
User selects service options
│
├─ Bin Type: residential/commercial
├─ Skip Size: 30m/60m/80m
├─ Waste Type: general_waste/specific
├─ Drop Off Date: YYYY-MM-DD
└─ Pick Up Date: YYYY-MM-DD
│
    JavaScript detects change
    │
    └─ Triggers AJAX call
       │
       └─ Sends data to:
          ajax_calculate_price()
          │
          ├─ Validates nonce
          ├─ Sanitizes inputs
          └─ Calls:
             GoWaste_Booking_Queries::
             calculate_booking_price()
             │
             ├─ Looks up service:
             │  SELECT * FROM services WHERE
             │    bin_type = ? AND
             │    skip_size = ? AND
             │    waste_type = ?
             │
             ├─ Gets service data:
             │  ├─ base_price
             │  └─ price_per_day
             │
             ├─ Calculates days:
             │  days = pickup_date - drop_off_date
             │
             ├─ Calculates total:
             │  total = base_price +
             │          (days × price_per_day)
             │
             └─ Returns price
                │
                └─ JavaScript receives
                   │
                   └─ Updates display:
                      £X.XX
```

---

## 7. EMAIL NOTIFICATION FLOW

```
Booking Created
│
└─ Fires action:
   gowaste_booking_created($booking_id)
   │
   └─ Fires action:
      gowaste_booking_created_notification($booking_id)
      │
      ├─ Gets booking from database
      │  └─ GoWaste_Booking_Queries::get_booking()
      │
      ├─ Prepares customer email:
      │  ├─ To: customer email
      │  ├─ Subject: Booking confirmation
      │  └─ Body: Booking details
      │     └─ wp_mail() sends
      │
      └─ Prepares admin email:
         ├─ To: admin email
         ├─ Subject: New booking notification
         └─ Body: Customer & booking details
            └─ wp_mail() sends
```

---

## 8. USER ROLE & CAPABILITIES

```
WordPress Users
│
├─ Administrator
│  └─ Capability: manage_options
│     ├─ Can access: GoWaste Bookings admin
│     ├─ Can view: All bookings
│     ├─ Can manage: Customer records
│     ├─ Can update: Pricing
│     ├─ Can view: Reports
│     └─ Can delete: Bookings
│
├─ Editor
│  └─ Capability: Not manage_options
│     └─ Cannot: Access admin pages
│
├─ Author
│  └─ Capability: Not manage_options
│     └─ Cannot: Access admin pages
│
└─ Subscriber/Customer
   └─ Capability: Not manage_options
      ├─ Can: View booking form
      ├─ Can: Submit bookings
      ├─ Can: View own bookings (shortcode)
      └─ Can: Cancel own pending bookings
```

---

## 9. FORM SUBMISSION VALIDATION

```
Form Submitted
│
├─ Client-side validation
│  ├─ All required fields filled? ✓
│  ├─ Email format valid? ✓
│  ├─ Dates in future? ✓
│  └─ Pickup > Drop off? ✓
│
└─ Server-side validation
   ├─ Nonce verification
   │  └─ Check WordPress nonce token
   │
   ├─ Input sanitization
   │  ├─ Text fields: sanitize_text_field()
   │  ├─ Email: sanitize_email()
   │  ├─ Textarea: sanitize_textarea_field()
   │  └─ Integers: intval()
   │
   ├─ Data validation
   │  ├─ Email format valid?
   │  ├─ Dates parseable?
   │  ├─ Bin type valid?
   │  └─ Skip size valid?
   │
   └─ Database operations
      ├─ Save customer: prepare statements
      ├─ Create booking: prepare statements
      └─ Calculate price: lookup service & calculate
```

---

## 10. ADMIN BOOKING DETAIL VIEW

```
Booking #123 Details
│
├─ Customer Information
│  ├─ Name
│  ├─ Email
│  └─ Phone
│
├─ Service Details
│  ├─ Address
│  ├─ Bin Type
│  ├─ Skip Size
│  ├─ Waste Type
│  ├─ Drop Off Date
│  ├─ Pick Up Date
│  ├─ Special Notes
│  └─ Total Price
│
├─ Status Management
│  ├─ Booking Status Dropdown
│  │  ├─ Pending
│  │  ├─ Confirmed
│  │  ├─ Completed
│  │  └─ Cancelled
│  │
│  └─ Payment Status Dropdown
│     ├─ Pending
│     ├─ Completed
│     └─ Failed
│
├─ Actions
│  ├─ Update Status (POST)
│  ├─ Update Payment (POST)
│  └─ Delete (with confirmation)
│
└─ Creation Info
   ├─ Created: Date & Time
   └─ Updated: Date & Time
```

---

## 11. SHORTCODE USAGE LOCATIONS

```
WordPress Pages/Posts
│
├─ Booking Page (Public)
│  │
│  ├─ Shortcode: [gowaste_booking_form]
│  │
│  ├─ Displays: Complete booking form
│  ├─ Access: Anyone (public)
│  ├─ Features:
│  │  ├─ Form inputs
│  │  ├─ Dynamic pricing
│  │  ├─ Form submission
│  │  └─ Success messages
│  │
│  └─ Stores: Bookings in database
│
└─ My Account / Dashboard Page (Member)
   │
   ├─ Shortcode: [gowaste_my_bookings]
   │
   ├─ Displays: Customer's booking history
   ├─ Access: Logged-in users only
   ├─ Features:
   │  ├─ List of all their bookings
   │  ├─ Status badges
   │  ├─ View booking details
   │  ├─ Cancel pending bookings
   │  └─ Responsive table
   │
   └─ Actions: View, Cancel
```

---

## 12. SECURITY LAYERS

```
Request from User
│
├─ Layer 1: Nonce Verification
│  └─ Check: wp_verify_nonce()
│
├─ Layer 2: Input Sanitization
│  ├─ Text: sanitize_text_field()
│  ├─ Email: sanitize_email()
│  ├─ Numbers: intval()
│  └─ HTML: wp_kses_post()
│
├─ Layer 3: User Capability Check
│  └─ Check: current_user_can('manage_options')
│
├─ Layer 4: SQL Prepared Statements
│  └─ $wpdb->prepare() & %d, %s placeholders
│
├─ Layer 5: Data Validation
│  ├─ Format checks
│  ├─ Range checks
│  └─ Existence checks
│
└─ Layer 6: Error Handling
   ├─ Try-catch blocks
   └─ Graceful error messages
```

---

## Summary Diagram

```
        WordPress Install
                │
                ▼
        ┌───────────────┐
        │ GoWaste Plugin│
        └───────┬───────┘
                │
        ┌───────┴─────────┐
        │                 │
        ▼                 ▼
    Frontend          Backend
        │                 │
        │           ┌─────┴─────┐
        │           │           │
        ▼           ▼           ▼
    Shortcode   Database    Admin Panel
        │       Tables      Management
        │           │           │
        ▼           ▼           ▼
    Booking     Queries      CRUD Ops
    Form          └───┬───┘      │
        │             │          │
        │             ▼          ▼
        │        Customers    Reports
        │        Bookings     Services
        └────────┬──────────────┘
                 │
                 ▼
            Email Notifications
```

---

**Document Version:** 1.0
**Last Updated:** January 2025
**Status:** Complete & Production Ready
