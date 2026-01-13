# GoWaste Booking System - Dynamic Services/Categories/Sizes

## Overview

This updated booking system features a hierarchical structure for managing services, categories, and sizes with pricing. The system automatically populates the booking form based on what the admin configures.

## Database Structure

### Hierarchy
```
Service (Parent)
├── Category (Child of Service)
│   └── Size (Child of Category, with Pricing)
```

### Tables

#### 1. **wp_gowaste_services**
- `id` - Unique ID
- `service_name` - Name (e.g., "Wheelie Bin", "Skip Bin", "Front-Load")
- `description` - Service description
- `image_url` - Optional image URL
- `is_active` - Active/Inactive status
- `display_order` - Display order
- `created_at` - Timestamp
- `updated_at` - Timestamp

#### 2. **wp_gowaste_categories**
- `id` - Unique ID
- `service_id` - Foreign key to services table
- `category_name` - Name (e.g., "Small", "Large", "Extra Large")
- `description` - Category description
- `is_active` - Active/Inactive status
- `display_order` - Display order
- `created_at` - Timestamp
- `updated_at` - Timestamp

#### 3. **wp_gowaste_sizes**
- `id` - Unique ID
- `category_id` - Foreign key to categories table
- `service_id` - Foreign key to services table (for quick lookup)
- `size_name` - Size name (e.g., "3m³", "7.5m³", "9m³")
- `size_description` - Description (e.g., "General waste, 450kg limit")
- `base_price` - Base price in pounds
- `weight_limit` - Weight limit in kg
- `excess_charge_per_kg` - Charge per kg over limit
- `is_active` - Active/Inactive status
- `display_order` - Display order
- `created_at` - Timestamp
- `updated_at` - Timestamp

#### 4. **wp_gowaste_bookings** (Updated)
- `id` - Unique ID
- `customer_id` - Foreign key to customers table
- `service_id` - Selected service
- `category_id` - Selected category
- `size_id` - Selected size
- `address` - Delivery address
- `drop_off_date` - Pickup date/time
- `pickup_date` - Return date/time
- `hire_days` - Number of days hired
- `total_price` - Calculated total price
- `payment_status` - pending/completed/failed
- `booking_status` - pending/confirmed/completed/cancelled
- `special_notes` - Customer notes
- `created_at` - Timestamp
- `updated_at` - Timestamp

## Admin Dashboard

### Location
WordPress Admin → GoWaste Bookings → **Services Setup**

### Three Tabs

#### 1. **Services Tab**
- Add new services (e.g., Wheelie Bin, Skip Bin)
- Edit existing services
- Delete services (cascades to categories and sizes)
- Upload service images
- Set description
- Activate/Deactivate services

#### 2. **Categories Tab**
- Add categories to services (e.g., Small, Large for each service)
- Edit category details
- Delete categories (cascades to sizes)
- Set descriptions
- Activate/Deactivate categories

#### 3. **Sizes & Pricing Tab**
- Add sizes to categories
- Set base price per hire period (4 days)
- Set weight limits
- Set excess charges per kg
- Edit pricing information
- Delete sizes
- Activate/Deactivate sizes

## Helper Functions

All functions in `includes/gowaste-booking-helpers.php`:

### Retrieve Functions

```php
// Get all active services
gowaste_get_services()

// Get service by ID
gowaste_get_service($service_id)

// Get categories for a service
gowaste_get_categories($service_id)

// Get category by ID
gowaste_get_category($category_id)

// Get sizes for a category
gowaste_get_sizes($category_id)

// Get size by ID
gowaste_get_size($size_id)

// Get all sizes for a service
gowaste_get_sizes_by_service($service_id)

// Get hierarchical data (services → categories → sizes)
gowaste_get_all_services_hierarchical()
```

### Calculation Function

```php
// Calculate price based on hire dates
gowaste_calculate_price($size_id, $drop_off_date, $pickup_date)
// Returns: base price if ≤4 days, or base + extra charges for additional days
```

### Formatting

```php
// Format price as currency
gowaste_format_price($price)
// Returns: £XX.XX
```

## Frontend Booking Form

### Shortcode
```php
[gowaste_booking_form]
```

### How It Works

1. **Address Step** - User enters delivery address
2. **Service Step** - Dynamically loads services from database
3. **Category Step** - Dynamically loads categories for selected service
4. **Size Step** - Dynamically loads sizes for selected category with prices
5. **Dates Step** - User selects hire dates
6. **Price Calculation** - Automatically calculates:
   - Base price (4-day hire)
   - Extra charges for additional days (base_price / 4 per day)
   - Total price displayed in real-time
7. **Customer Step** - Enter personal details
8. **Payment Step** - Review total price
9. **Booking Submission** - Save to database

### Form Flow
```
[Service Selection]
        ↓
[Category Selection]
        ↓
[Size Selection + Price Display]
        ↓
[Date Selection + Price Calculation]
        ↓
[Customer Details]
        ↓
[Review & Submit]
```

## JavaScript (AJAX) Features

### File: `asstes/js/booking-form-dynamic.js`

**Automatic Features:**
- Step navigation with validation
- Auto-advance to next step when section complete
- Dynamic AJAX loading of:
  - Categories when service selected
  - Sizes when category selected
  - Prices when dates selected
- Real-time price calculation

**AJAX Actions:**
- `gowaste_get_categories` - Fetch categories for service
- `gowaste_get_sizes` - Fetch sizes for category
- `gowaste_calculate_price` - Calculate price based on dates
- `gowaste_submit_booking` - Submit booking to database

## Pricing Logic

### Price Calculation Formula

```
Base Price = Fixed price for first 4 days
Hire Days = Pickup Date - Drop-off Date

If Hire Days ≤ 4:
    Total = Base Price

If Hire Days > 4:
    Daily Rate = Base Price / 4
    Additional Days = Hire Days - 4
    Extra Charge = Additional Days × Daily Rate
    Total = Base Price + Extra Charge
```

### Example
```
Size: 3m³ General
Base Price: £360 (4-day hire)

Hire 4 days: £360
Hire 5 days: £360 + (1 × £90) = £450
Hire 8 days: £360 + (4 × £90) = £720
```

## Integration Files

### New Files Created
1. `/admin/gowaste-admin-services.php` - Admin management
2. `/includes/gowaste-booking-helpers.php` - Helper functions
3. `/includes/gowaste-booking-shortcodes-dynamic.php` - Dynamic form
4. `/asstes/js/booking-form-dynamic.js` - Frontend logic

### Modified Files
1. `/includes/gowaste-booking-db.php` - New tables
2. `/gowaste-booking.php` - Include new files
3. `/asstes/css/booking-form.css` - Updated styles

## API Endpoints (AJAX)

### Admin-Only Endpoints
```
wp-admin/admin-ajax.php?action=gowaste_get_categories
wp-admin/admin-ajax.php?action=gowaste_get_sizes
wp-admin/admin-ajax.php?action=gowaste_delete_service
wp-admin/admin-ajax.php?action=gowaste_delete_category
wp-admin/admin-ajax.php?action=gowaste_delete_size
```

### Public Endpoints
```
wp-admin/admin-ajax.php?action=gowaste_get_categories (POST)
wp-admin/admin-ajax.php?action=gowaste_get_sizes (POST)
wp-admin/admin-ajax.php?action=gowaste_calculate_price (POST)
wp-admin/admin-ajax.php?action=gowaste_submit_booking (POST)
```

## Usage Example

### Add Service via Admin
1. Go to WordPress Admin
2. Navigate to GoWaste Bookings → Services Setup
3. Click **Services** tab
4. Fill in "Add New Service":
   - Service Name: "Wheelie Bin"
   - Description: "Standard residential wheelie bin service"
   - Image URL: (optional)
5. Click **Add Service**

### Add Category
1. Click **Categories** tab
2. Select Service: "Wheelie Bin"
3. Category Name: "Small"
4. Click **Add Category**

### Add Size & Pricing
1. Click **Sizes & Pricing** tab
2. Select Service: "Wheelie Bin"
3. Select Category: "Small"
4. Fill in:
   - Size Name: "3m³"
   - Size Description: "General waste, 450kg limit"
   - Base Price: "360" (£360 for 4 days)
   - Weight Limit: "450"
   - Excess Charge: "0.38" (£0.38 per kg over limit)
5. Click **Add Size**

### Form Display
All filled data automatically appears in booking form with dynamic interactions.

## Database Queries

### Get All Services with Categories and Sizes
```sql
SELECT s.*, c.category_name, sz.size_name, sz.base_price
FROM wp_gowaste_services s
LEFT JOIN wp_gowaste_categories c ON s.id = c.service_id
LEFT JOIN wp_gowaste_sizes sz ON c.id = sz.category_id
WHERE s.is_active = 1
ORDER BY s.display_order, c.display_order, sz.display_order
```

### Get Sizes for Category
```sql
SELECT * FROM wp_gowaste_sizes
WHERE category_id = %d AND is_active = 1
ORDER BY display_order, size_name
```

### Get Total Revenue by Service
```sql
SELECT s.service_name, COUNT(b.id) as bookings, SUM(b.total_price) as revenue
FROM wp_gowaste_bookings b
JOIN wp_gowaste_sizes sz ON b.size_id = sz.id
JOIN wp_gowaste_categories c ON b.category_id = c.id
JOIN wp_gowaste_services s ON b.service_id = s.id
WHERE b.booking_status != 'cancelled'
GROUP BY b.service_id
```

## Security Features

1. **Nonce Verification** - All AJAX requests verified with WordPress nonces
2. **Permission Checks** - Only admins can manage services
3. **Sanitization** - All inputs sanitized using WordPress functions
4. **Validation** - Form validation on both frontend and backend

## Performance Optimization

1. **Hierarchical Loading** - Categories and sizes loaded only when needed
2. **Caching Ready** - Can be cached using WordPress transients
3. **Indexed Database** - Foreign keys and active status indexed
4. **Lazy Loading** - AJAX prevents loading all data at once

## Troubleshooting

### Form Not Displaying
- Check shortcode: `[gowaste_booking_form]`
- Verify CSS/JS files are loaded
- Check browser console for errors

### No Services Showing
- Verify services exist in WordPress Admin
- Check `is_active` status is 1
- Clear WordPress cache

### Price Not Calculating
- Verify size has base_price set
- Check hire dates are selected
- Verify JavaScript is loaded (check browser console)

### AJAX Errors
- Verify nonces are correct
- Check WordPress AJAX endpoint is accessible
- Enable WordPress debug mode for details

## Future Enhancements

- Service availability calendar
- Discount codes/coupons
- Package pricing
- Insurance options
- Custom fields per service
- Automated email confirmations
- Payment gateway integration

---

**Version:** 1.0.0  
**Last Updated:** January 2026
