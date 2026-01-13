# Code Reference - GoWaste Dynamic Services

## Helper Functions API

### Located: `/includes/gowaste-booking-helpers.php`

---

## Service Functions

### `gowaste_get_services()`
**Purpose:** Get all active services  
**Returns:** Array of service objects  
**Parameters:** None

```php
$services = gowaste_get_services();
// Returns:
// [
//   Object { id: 1, service_name: "Wheelie Bin", ... },
//   Object { id: 2, service_name: "Skip Bin", ... }
// ]

// Usage
foreach ($services as $service) {
    echo $service->id;              // 1
    echo $service->service_name;    // "Wheelie Bin"
    echo $service->description;     // "..."
    echo $service->image_url;       // "https://..."
    echo $service->is_active;       // 1
}
```

### `gowaste_get_service($service_id)`
**Purpose:** Get single service by ID  
**Returns:** Service object or null  
**Parameters:**
- `$service_id` (int) - Service ID

```php
$service = gowaste_get_service(1);
if ($service) {
    echo $service->service_name;
}
```

---

## Category Functions

### `gowaste_get_categories($service_id)`
**Purpose:** Get all active categories for a service  
**Returns:** Array of category objects  
**Parameters:**
- `$service_id` (int) - Service ID

```php
$categories = gowaste_get_categories(1);
// Returns categories only for service_id = 1

foreach ($categories as $category) {
    echo $category->id;                 // 5
    echo $category->service_id;         // 1
    echo $category->category_name;      // "Small"
    echo $category->description;        // "..."
}
```

### `gowaste_get_category($category_id)`
**Purpose:** Get single category by ID  
**Returns:** Category object or null  
**Parameters:**
- `$category_id` (int) - Category ID

```php
$category = gowaste_get_category(5);
if ($category) {
    echo $category->category_name;
}
```

---

## Size Functions

### `gowaste_get_sizes($category_id)`
**Purpose:** Get all active sizes for a category  
**Returns:** Array of size objects  
**Parameters:**
- `$category_id` (int) - Category ID

```php
$sizes = gowaste_get_sizes(5);
// Returns sizes only for category_id = 5

foreach ($sizes as $size) {
    echo $size->id;                    // 10
    echo $size->category_id;           // 5
    echo $size->service_id;            // 1
    echo $size->size_name;             // "3m³"
    echo $size->size_description;      // "General waste, 450kg limit"
    echo $size->base_price;            // 360.00
    echo $size->weight_limit;          // 450
    echo $size->excess_charge_per_kg;  // 0.38
}
```

### `gowaste_get_size($size_id)`
**Purpose:** Get single size by ID  
**Returns:** Size object or null  
**Parameters:**
- `$size_id` (int) - Size ID

```php
$size = gowaste_get_size(10);
if ($size) {
    echo gowaste_format_price($size->base_price); // "£360.00"
}
```

### `gowaste_get_sizes_by_service($service_id)`
**Purpose:** Get all sizes for a service (all categories)  
**Returns:** Array of size objects  
**Parameters:**
- `$service_id` (int) - Service ID

```php
$all_sizes = gowaste_get_sizes_by_service(1);
// Returns all sizes for service_id = 1
// (even if from different categories)
```

### `gowaste_get_sizes_with_category($category_id)`
**Purpose:** Get sizes with category and service names  
**Returns:** Array of size objects with extra fields  
**Parameters:**
- `$category_id` (int) - Category ID

```php
$sizes = gowaste_get_sizes_with_category(5);

foreach ($sizes as $size) {
    echo $size->size_name;          // "3m³"
    echo $size->category_name;      // "Small"
    echo $size->service_name;       // "Wheelie Bin"
    echo $size->image_url;          // From service
    echo $size->base_price;         // 360.00
}
```

---

## Hierarchical Data Function

### `gowaste_get_all_services_hierarchical()`
**Purpose:** Get all services with nested categories and sizes  
**Returns:** Array of service objects with nested arrays  
**Parameters:** None

```php
$all = gowaste_get_all_services_hierarchical();

// Structure:
// [
//   {
//     id: 1,
//     service_name: "Wheelie Bin",
//     categories: [
//       {
//         id: 5,
//         category_name: "Small",
//         sizes: [
//           { id: 10, size_name: "3m³", base_price: 360 },
//           { id: 11, size_name: "5m³", base_price: 450 }
//         ]
//       }
//     ]
//   }
// ]

// Usage:
foreach ($all as $service) {
    echo $service->service_name; // "Wheelie Bin"
    
    foreach ($service->categories as $category) {
        echo $category->category_name; // "Small"
        
        foreach ($category->sizes as $size) {
            echo $size->size_name;      // "3m³"
            echo $size->base_price;     // 360
        }
    }
}
```

---

## Pricing Calculation

### `gowaste_calculate_price($size_id, $drop_off_date, $pickup_date)`
**Purpose:** Calculate total price based on hire dates  
**Returns:** Float (price in pounds)  
**Parameters:**
- `$size_id` (int) - Size ID
- `$drop_off_date` (string) - Date like "2026-01-20"
- `$pickup_date` (string) - Date like "2026-01-24"

```php
// 4-day hire (standard)
$price = gowaste_calculate_price(10, '2026-01-20', '2026-01-24');
echo $price; // 360 (base price)

// 5-day hire
$price = gowaste_calculate_price(10, '2026-01-20', '2026-01-25');
echo $price; // 450 (360 + 90)

// 8-day hire
$price = gowaste_calculate_price(10, '2026-01-20', '2026-01-28');
echo $price; // 720 (360 + 360)

// With currency format:
echo gowaste_format_price($price); // "£720.00"
```

**How It Works:**
```
If hire_days ≤ 4:
    return base_price

If hire_days > 4:
    daily_rate = base_price / 4
    extra_days = hire_days - 4
    return base_price + (extra_days * daily_rate)
```

---

## Formatting Function

### `gowaste_format_price($price)`
**Purpose:** Format price as currency  
**Returns:** String (formatted price)  
**Parameters:**
- `$price` (float) - Price in pounds

```php
echo gowaste_format_price(360);      // "£360.00"
echo gowaste_format_price(450.50);   // "£450.50"
echo gowaste_format_price(0.38);     // "£0.38"
```

---

## Database Queries

### Raw SQL Examples

**Get all active services:**
```sql
SELECT * FROM wp_gowaste_services 
WHERE is_active = 1 
ORDER BY display_order, service_name
```

**Get categories for service:**
```sql
SELECT * FROM wp_gowaste_categories 
WHERE service_id = 1 AND is_active = 1 
ORDER BY display_order, category_name
```

**Get sizes for category with pricing:**
```sql
SELECT * FROM wp_gowaste_sizes 
WHERE category_id = 5 AND is_active = 1 
ORDER BY display_order, size_name
```

**Get full hierarchy:**
```sql
SELECT 
    s.id as service_id,
    s.service_name,
    c.id as category_id,
    c.category_name,
    sz.id as size_id,
    sz.size_name,
    sz.base_price
FROM wp_gowaste_services s
LEFT JOIN wp_gowaste_categories c ON s.id = c.service_id
LEFT JOIN wp_gowaste_sizes sz ON c.id = sz.category_id
WHERE s.is_active = 1 
    AND (c.is_active = 1 OR c.is_active IS NULL)
    AND (sz.is_active = 1 OR sz.is_active IS NULL)
ORDER BY s.display_order, c.display_order, sz.display_order
```

**Get bookings with service details:**
```sql
SELECT 
    b.*,
    s.service_name,
    c.category_name,
    sz.size_name,
    cust.first_name,
    cust.last_name,
    cust.email
FROM wp_gowaste_bookings b
JOIN wp_gowaste_services s ON b.service_id = s.id
JOIN wp_gowaste_categories c ON b.category_id = c.id
JOIN wp_gowaste_sizes sz ON b.size_id = sz.id
JOIN wp_gowaste_customers cust ON b.customer_id = cust.id
ORDER BY b.created_at DESC
```

**Get revenue by service:**
```sql
SELECT 
    s.service_name,
    COUNT(b.id) as total_bookings,
    SUM(b.total_price) as total_revenue,
    AVG(b.total_price) as avg_price
FROM wp_gowaste_bookings b
JOIN wp_gowaste_services s ON b.service_id = s.id
WHERE b.booking_status != 'cancelled'
GROUP BY b.service_id
ORDER BY total_revenue DESC
```

---

## AJAX Handlers

### Located: `/includes/gowaste-booking-shortcodes-dynamic.php`

### `gowaste_get_categories`
**Type:** POST AJAX  
**Access:** Public + Admin  
**Parameters:** `service_id` (int)  
**Response:** JSON

```javascript
jQuery.post(ajaxurl, {
    action: 'gowaste_get_categories',
    service_id: 1
}, function(response) {
    if (response.success) {
        console.log(response.data.html);       // HTML for form
        console.log(response.data.categories); // Array of objects
    }
});
```

**Response:**
```json
{
    "success": true,
    "data": {
        "html": "<label class='option-card'>...</label>",
        "categories": [
            {
                "id": 5,
                "service_id": 1,
                "category_name": "Small",
                "description": "...",
                "is_active": 1,
                "display_order": 0,
                "created_at": "2026-01-08 10:00:00",
                "updated_at": "2026-01-08 10:00:00"
            }
        ]
    }
}
```

### `gowaste_get_sizes`
**Type:** POST AJAX  
**Access:** Public + Admin  
**Parameters:** `category_id` (int)  
**Response:** JSON

```javascript
jQuery.post(ajaxurl, {
    action: 'gowaste_get_sizes',
    category_id: 5
}, function(response) {
    if (response.success) {
        console.log(response.data.html);  // HTML for form
        console.log(response.data.sizes); // Array of objects
    }
});
```

### `gowaste_calculate_price`
**Type:** POST AJAX  
**Access:** Public + Admin  
**Parameters:**
- `size_id` (int)
- `drop_off_date` (string) - YYYY-MM-DD
- `pickup_date` (string) - YYYY-MM-DD

**Response:** JSON

```javascript
jQuery.post(ajaxurl, {
    action: 'gowaste_calculate_price',
    size_id: 10,
    drop_off_date: '2026-01-20',
    pickup_date: '2026-01-24'
}, function(response) {
    if (response.success) {
        console.log(response.data.base_price);   // 360
        console.log(response.data.hire_days);    // 4
        console.log(response.data.extra_price);  // 0
        console.log(response.data.total_price);  // 360
        console.log(response.data.daily_rate);   // 90
    }
});
```

### `gowaste_submit_booking`
**Type:** POST AJAX  
**Access:** Public + Admin  
**Parameters:**
- `address` (string)
- `service_id` (int)
- `category_id` (int)
- `size_id` (int)
- `drop_off_date` (string)
- `pickup_date` (string)
- `first_name` (string)
- `last_name` (string)
- `email` (email)
- `phone` (string)
- `special_notes` (string) - Optional
- `total_price` (float)
- `nonce` (string)

**Response:** JSON

```javascript
jQuery.post(ajaxurl, {
    action: 'gowaste_submit_booking',
    address: '123 Main St',
    service_id: 1,
    category_id: 5,
    size_id: 10,
    drop_off_date: '2026-01-20',
    pickup_date: '2026-01-24',
    first_name: 'John',
    last_name: 'Doe',
    email: 'john@example.com',
    phone: '01234567890',
    special_notes: 'Please call before',
    total_price: 360.00,
    nonce: nonce_value
}, function(response) {
    if (response.success) {
        console.log(response.data.message);    // "Booking created successfully!"
        console.log(response.data.booking_id); // 42
    }
});
```

---

## Admin AJAX Handlers

### Located: `/admin/gowaste-admin-services.php`

### `gowaste_delete_service`
**Type:** POST AJAX  
**Access:** Admin Only  
**Parameters:** `service_id` (int)  
**Response:** JSON

```javascript
jQuery.post(ajaxurl, {
    action: 'gowaste_delete_service',
    service_id: 1
}, function(response) {
    if (response.success) {
        location.reload(); // Refresh page
    }
});
```

### `gowaste_delete_category`
**Type:** POST AJAX  
**Access:** Admin Only  
**Parameters:** `category_id` (int)  
**Response:** JSON

### `gowaste_delete_size`
**Type:** POST AJAX  
**Access:** Admin Only  
**Parameters:** `size_id` (int)  
**Response:** JSON

---

## Custom Hooks & Filters

### None currently defined, but can be added:

```php
// For future extensions:

// Action hook after booking created:
do_action('gowaste_booking_created', $booking_id, $booking_data);

// Filter price calculation:
$price = apply_filters('gowaste_calculate_price', $calculated_price, $size_id, $hire_days);

// Action hook before booking submission:
do_action('gowaste_before_booking_submit', $booking_data);

// Filter admin services list:
$services = apply_filters('gowaste_admin_services_list', $services);
```

---

## Class References

### GoWaste_Booking_Shortcode
**File:** `/includes/gowaste-booking-shortcodes-dynamic.php`

**Methods:**
- `render_booking_form()` - Output HTML form
- `ajax_get_categories()` - AJAX handler
- `ajax_get_sizes()` - AJAX handler
- `ajax_calculate_price()` - AJAX handler
- `ajax_submit_booking()` - AJAX handler

### GoWaste_Services_Admin
**File:** `/admin/gowaste-admin-services.php`

**Methods:**
- `add_service_menu()` - Register admin menu
- `handle_service_actions()` - Process form submissions
- `add_service()` - Create new service
- `update_service()` - Update service
- `add_category()` - Create new category
- `update_category()` - Update category
- `add_size()` - Create new size
- `update_size()` - Update size
- `ajax_get_categories()` - AJAX handler
- `ajax_get_sizes()` - AJAX handler
- `ajax_delete_service()` - AJAX handler
- `ajax_delete_category()` - AJAX handler
- `ajax_delete_size()` - AJAX handler
- `services_setup_page()` - Main admin page
- `render_services_tab()` - Services interface
- `render_categories_tab()` - Categories interface
- `render_sizes_tab()` - Sizes interface

---

## Data Validation

### Form Validation (Frontend)
- Required fields marked with `required` attribute
- Email validation via `type="email"`
- Date validation via `type="date"`

### Server-Side Validation
- Nonce verification
- Capability checking (manage_options)
- Input sanitization:
  - `sanitize_text_field()` - Text inputs
  - `sanitize_textarea_field()` - Textareas
  - `sanitize_email()` - Email
  - `esc_url_raw()` - URLs
  - `intval()` - IDs and integers
  - `floatval()` - Prices

---

## Security Considerations

1. **Nonces:** All form submissions verified
2. **Capabilities:** Admin functions check `manage_options`
3. **Sanitization:** All inputs cleaned
4. **Escaping:** All outputs escaped for context
5. **Database:** Prepared statements with placeholders
6. **CORS:** None needed (same-domain AJAX)

---

## Performance Tips

1. Use `gowaste_get_all_services_hierarchical()` when you need everything
2. Use specific getters when you need partial data
3. Consider caching hierarchical data:
   ```php
   $all = wp_cache_get('gowaste_services_all');
   if (empty($all)) {
       $all = gowaste_get_all_services_hierarchical();
       wp_cache_set('gowaste_services_all', $all, '', 3600); // 1 hour
   }
   ```
4. Database indexed on: `is_active`, `service_id`, `category_id`

---

**Last Updated:** January 8, 2026  
**Version:** 1.0.0
