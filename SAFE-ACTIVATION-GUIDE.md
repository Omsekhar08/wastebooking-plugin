# GoWaste Booking Plugin - Safe Activation Guide

## Pre-Activation Checklist

Before activating the GoWaste Booking plugin, verify the following:

### 1. WordPress Requirements
- [ ] WordPress version: 5.0 or higher
- [ ] PHP version: 7.4 or higher
- [ ] MySQL version: 5.7 or higher
- [ ] WordPress is fully updated

### 2. Database Access
- [ ] Database user has CREATE TABLE privileges
- [ ] Database user has ALTER TABLE privileges
- [ ] Database connection is working properly

### 3. Backup
- [ ] Full WordPress database backup completed
- [ ] Full WordPress files backup completed
- [ ] Backup location verified and accessible

### 4. No Conflicts
- [ ] No other "gowaste" plugins installed
- [ ] No custom theme modifications related to "booking"
- [ ] No custom code in wp-config.php that might conflict

---

## Activation Steps

### Step 1: Upload Plugin
```bash
# Upload the gowaste-booking folder to:
/wp-content/plugins/gowaste-booking/
```

### Step 2: Activate in WordPress Admin
1. Go to **WordPress Admin > Plugins**
2. Find "GoWaste Booking"
3. Click **Activate**
4. You should see: "Plugin activated successfully"

### Step 3: Verify Activation
The plugin creates 5 database tables automatically:
- `wp_gowaste_services`
- `wp_gowaste_categories`
- `wp_gowaste_sizes`
- `wp_gowaste_bookings`
- `wp_gowaste_customers`

To verify, run this in your WordPress terminal or via phpMyAdmin:
```sql
SHOW TABLES LIKE 'wp_gowaste_%';
```

You should see all 5 tables listed.

### Step 4: Check Admin Menu
1. Go to **WordPress Admin > Dashboard**
2. Look for **GoWaste Bookings** in the left sidebar
3. Click to expand submenu items:
   - All Bookings
   - Add New Booking
   - Customers
   - Reports
   - Services Setup

### Step 5: Add First Service
1. Go to **GoWaste Bookings > Services Setup**
2. Click **Services** tab
3. Add a test service:
   - Name: "Test Wheelie Bin"
   - Description: "Test service"
   - Image URL: (leave blank for now)
4. Click **Add Service**
5. Verify it appears in the Services list

### Step 6: Add Test Category
1. Click **Categories** tab
2. Select the service you just created
3. Add a test category:
   - Name: "Standard"
   - Description: "Standard size"
4. Click **Add Category**
5. Verify it appears in the list

### Step 7: Add Test Size
1. Click **Sizes & Pricing** tab
2. Select service and category you created
3. Add a test size:
   - Name: "3m³"
   - Description: "3 cubic meters"
   - Base Price: £25.00
   - Weight Limit: 500
   - Excess Charge/kg: £0.10
4. Click **Add Size**
5. Verify it appears in the list

### Step 8: Test Booking Form
1. Create a new WordPress page or post
2. Add the shortcode:
   ```
   [gowaste_booking_form]
   ```
3. View the page on the frontend
4. Verify the booking form displays with:
   - Your test service visible
   - Step 1-7 form wizard
   - Service image or placeholder (📦)
   - All fields functioning

### Step 9: Monitor Error Log
Check for any errors in WordPress debug log:
```bash
tail -f /var/www/html/wordpress/wp-content/debug.log
```

You should see:
- Table creation logs (on first activation)
- No errors related to "gowaste"

### Step 10: Security Check
1. Verify admin pages are behind "manage_options" capability
2. Try accessing `/wp-admin/admin.php?page=gowaste_bookings` as non-admin user
3. You should get "You do not have permission to access this page"

---

## Activation Symptoms - What to Expect

### ✅ Expected Results
- Plugin activates without errors
- "GoWaste Bookings" menu appears in admin
- All 5 database tables created
- Services Setup page loads
- Booking form shortcode works
- No changes to other plugins
- No changes to WordPress core
- No changes to theme

### ⚠️ Warning Signs (Issues)
- Error messages in debug.log
- Tables not created (check database privileges)
- Admin menu doesn't appear
- Booking form shows blank page
- Other plugins stop working (unlikely, but check plugin conflicts)

---

## Post-Activation Configuration

### 1. Add Real Services
1. Go to **GoWaste Bookings > Services Setup**
2. Add your actual services (Wheelie Bin, Skip, etc.)
3. Add categories for each service
4. Add sizes with pricing for each category

### 2. Configure Booking Page
1. Create a new WordPress page
2. Title: "Book Now" or "Make a Booking"
3. Add shortcode: `[gowaste_booking_form]`
4. Publish
5. Add link to main navigation

### 3. Display Bookings
1. Create a staff-only page for viewing bookings
2. Go to **GoWaste Bookings > All Bookings**
3. Staff can view all booking information

### 4. View Reports
1. Go to **GoWaste Bookings > Reports**
2. View booking statistics and revenue

---

## Deactivation & Cleanup

### To Temporarily Disable
1. Go to **WordPress Admin > Plugins**
2. Find "GoWaste Booking"
3. Click **Deactivate**
4. All data is preserved in database

### To Delete (Permanent)
1. Go to **WordPress Admin > Plugins**
2. Find "GoWaste Booking"
3. Click **Delete**
4. Choose whether to delete files
5. **Note:** Database tables and data are NOT deleted (for safety)

### To Delete Database Data Manually
```sql
-- Drop all GoWaste tables (WARNING: deletes all data)
DROP TABLE IF EXISTS wp_gowaste_bookings;
DROP TABLE IF EXISTS wp_gowaste_customers;
DROP TABLE IF EXISTS wp_gowaste_sizes;
DROP TABLE IF EXISTS wp_gowaste_categories;
DROP TABLE IF EXISTS wp_gowaste_services;
```

---

## Troubleshooting Activation Issues

### Issue: "Plugin activation error"
**Solution:**
1. Check PHP error log: `tail -f /var/log/php-fpm/www-error.log`
2. Check WordPress debug log: `/wp-content/debug.log`
3. Ensure file permissions: `chmod -R 755 /wp-content/plugins/gowaste-booking/`

### Issue: Tables not created
**Solution:**
1. Check database privileges: User must have CREATE TABLE permission
2. Manually run table creation via MySQL:
   ```bash
   wp shell # WordPress CLI
   # Or via phpMyAdmin
   ```
3. Ensure database is accessible

### Issue: Admin menu not showing
**Solution:**
1. Clear WordPress cache (if using caching plugin)
2. Logout and login again
3. Check user role is "Administrator"

### Issue: Booking form shows blank
**Solution:**
1. Check WordPress debug.log
2. Ensure services/categories/sizes are created in admin
3. Check jQuery is enqueued (required by form)
4. Verify shortcode is correct: `[gowaste_booking_form]`

### Issue: AJAX not working
**Solution:**
1. Check `/wp-admin/admin-ajax.php` is accessible
2. Verify WordPress nonce is being generated correctly
3. Check browser console for JavaScript errors
4. Ensure CORS headers are correct

---

## What This Plugin DOES NOT Do

- ❌ Does NOT modify WordPress core
- ❌ Does NOT modify themes
- ❌ Does NOT modify other plugins
- ❌ Does NOT change WordPress options (except activation)
- ❌ Does NOT access wp_posts or wp_users unnecessarily
- ❌ Does NOT install scripts outside plugin directory
- ❌ Does NOT collect user data beyond booking information
- ❌ Does NOT send unsolicited emails (only booking confirmations)
- ❌ Does NOT modify .htaccess
- ❌ Does NOT modify wp-config.php
- ❌ Does NOT conflict with other booking plugins (uses unique table prefix)

---

## Safe Coexistence with Other Plugins

This plugin safely works alongside:
- **WooCommerce** - Uses separate tables, no conflicts
- **Elementor** - Shortcode works in Elementor editor
- **All Caching Plugins** - Tables are standard WordPress format
- **All SEO Plugins** - No SEO modifications made
- **All Security Plugins** - No security features overridden
- **All Backup Plugins** - Tables included in standard backups

---

## Support & Questions

For issues or questions:
1. Check debug.log for error messages
2. Review SECURITY-AUDIT.md for technical details
3. Check ARCHITECTURE.md for code structure
4. Review inline code comments

---

**Last Updated:** January 9, 2026  
**Plugin Version:** 1.1.0  
**Status:** ✅ Safe for Production
