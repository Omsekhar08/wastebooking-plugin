# GoWaste Booking Plugin - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

### Step 1: Activate Plugin
1. Go to **WordPress Admin > Plugins**
2. Find "GoWaste Booking"
3. Click **Activate**

### Step 2: Add Test Service
1. Go to **GoWaste Bookings > Services Setup > Services**
2. Enter:
   - Name: "Wheelie Bin"
   - Description: "Standard wheelie bin rental"
3. Click **Add Service**

### Step 3: Add Test Category
1. Click **Categories** tab
2. Select your service
3. Enter:
   - Name: "Standard"
   - Description: "Standard size"
4. Click **Add Category**

### Step 4: Add Test Size
1. Click **Sizes & Pricing** tab
2. Select service and category
3. Enter:
   - Name: "240L"
   - Base Price: £25.00
   - Weight Limit: 500
   - Excess Charge: £0.10/kg
4. Click **Add Size**

### Step 5: Add Booking Form to Page
1. Create new page or edit existing
2. Add shortcode:
   ```
   [gowaste_booking_form]
   ```
3. Publish/Update page
4. View page to see booking form working! ✅

---

## 📋 Admin Pages Overview

### GoWaste Bookings Menu

```
GoWaste Bookings (Main Menu)
├─ All Bookings ............ View all customer bookings
├─ Add New Booking ......... Manually add booking
├─ Customers ............... View all customer info
├─ Reports ................. View booking statistics
└─ Services Setup .......... Configure pricing
   ├─ Services ............ Add/edit/delete services
   ├─ Categories .......... Add/edit/delete categories
   └─ Sizes & Pricing ..... Add/edit/delete sizes
```

### Each Page Explained

#### All Bookings
- **View:** All customer bookings in table format
- **Columns:** Booking ID, Customer, Service, Date, Price, Status
- **Actions:** View details, mark as completed, delete
- **Filters:** By status (pending, confirmed, completed)

#### Add New Booking
- **Use:** Manually create bookings in admin
- **Fields:** Same as frontend form
- **Save:** Creates booking immediately
- **Notify:** Customer receives email confirmation

#### Customers
- **View:** All customer contact information
- **Columns:** Name, Email, Phone, Bookings, City
- **Export:** Copy contact info to external tool
- **Filter:** Search by name or email

#### Reports
- **View:** Booking statistics and revenue
- **Shows:** Total bookings, revenue, average value
- **Charts:** Bookings by month, revenue by service
- **Export:** Can be copied to Excel

#### Services Setup
- **Services Tab:** Add/edit/delete service types
  - Example: Wheelie Bin, Skip, Front-Load
  - Field: Service name, description, image URL
- **Categories Tab:** Add/edit/delete categories for services
  - Example: Small, Standard, Large
  - Field: Category name, description, image URL
- **Sizes Tab:** Add/edit/delete sizes with pricing
  - Field: Size name, base price, weight limit, excess charge, image URL

---

## 💰 Pricing System

### How Pricing Works

```
Base Price = Standard 4-day rental
Extra Days = (Base Price ÷ 4) × additional days

Example:
- Base Price: £40.00 (includes 4 days)
- Days booked: 7 (4 standard + 3 extra)
- Daily rate: £40 ÷ 4 = £10/day
- Extra charge: £10 × 3 = £30.00
- Total: £40 + £30 = £70.00
```

### Setting Up Pricing

1. Go to **Services Setup > Sizes & Pricing**
2. Select Service and Category
3. Enter details:
   - **Size Name:** e.g., "3m³", "240L", "Large"
   - **Base Price:** £ for 4 days (e.g., 25.00)
   - **Weight Limit:** kg capacity (e.g., 500)
   - **Excess Charge:** £/kg over limit (e.g., 0.10)
   - **Image URL:** Image link (optional)

---

## 🎨 Customizing the Form

### Booking Form Steps

The booking form has 7 steps:

1. **Address** - Delivery address
2. **Service** - Type of bin/service
3. **Category** - Size category
4. **Size & Pricing** - Specific size with price
5. **Dates** - Drop-off and pickup dates
6. **Customer Details** - Name, email, phone, notes
7. **Payment** - Price breakdown and submit

### Styling the Form

Edit `/asstes/css/booking-form.css`:
- `.booking-form` - Main form container
- `.form-section` - Each step
- `.option-card` - Service/category/size option
- `.price-breakdown` - Pricing display
- `.step-controls` - Form controls

### Adding Images

For each service, category, and size:
1. Host image on CDN or external site
2. Get full image URL (e.g., https://example.com/image.png)
3. Paste URL in "Image URL" field
4. Save - image appears on form immediately! ✅

### Placeholder Images

If no image provided:
- Services use: 📦 emoji
- Categories use: 📦 emoji
- Sizes use: 📦 emoji

---

## 📧 Email Notifications

### Booking Confirmation Email

**Sent to:** Customer email address  
**When:** After booking submission  
**Contains:**
- Booking ID
- Service details
- Dates
- Total price
- Contact information

### Admin Notification Email

**Sent to:** WordPress admin email  
**When:** After booking submission  
**Contains:**
- Booking ID
- Customer information
- Service details
- Next steps instructions

### Customize Emails

Edit in `gowaste-booking.php`:
```php
// Look for 'gowaste_booking_created_notification' action
// Around line 104-131
// Modify $subject and $message variables
```

---

## 🔍 Troubleshooting

### Problem: Booking form not showing

**Cause:** Services/categories/sizes not created

**Solution:**
1. Go to **Services Setup > Services**
2. Add at least one service ✅
3. Click **Categories** tab
4. Select your service
5. Add at least one category ✅
6. Click **Sizes & Pricing** tab
7. Select service and category
8. Add at least one size ✅
9. Go to booking form page
10. Refresh page - form should now show! ✅

### Problem: AJAX not working (form doesn't load data)

**Cause:** JavaScript error or AJAX endpoint issue

**Solution:**
1. Open page in browser
2. Press F12 to open DevTools
3. Go to **Console** tab
4. Look for red errors
5. Check WordPress is loading jQuery
6. Check `/wp-admin/admin-ajax.php` is accessible

### Problem: Emails not sending

**Cause:** WordPress mail not configured

**Solution:**
1. Install "WP Mail SMTP" plugin
2. Configure with your email service
3. Send test email from plugin settings
4. Test booking should now send email ✅

### Problem: Can't add service/category/size

**Cause:** Database issue or permission error

**Solution:**
1. Check user is Administrator
2. Check database has write permission
3. Review `/wp-content/debug.log` for errors
4. Check PHP error log
5. Try again after clearing browser cache

### Problem: Form shows "Unauthorized" on submit

**Cause:** Security nonce verification failed

**Solution:**
1. Clear browser cookies
2. Refresh page
3. Try submitting again
4. Check WordPress security settings

---

## 🗂️ Database Overview

### Tables Created

```
wp_gowaste_services
├─ id ...................... Service ID
├─ service_name ............ Name (Wheelie Bin, Skip, etc.)
├─ description ............ Long description
├─ image_url .............. Image link
├─ is_active .............. 1 or 0 (visible or hidden)
└─ timestamps ............. Created and updated times

wp_gowaste_categories (linked to services)
├─ id ...................... Category ID
├─ service_id .............. Which service this belongs to
├─ category_name .......... Name (Small, Large, etc.)
├─ description ............ Description
├─ image_url .............. Image link
└─ is_active .............. Visible or hidden

wp_gowaste_sizes (linked to categories)
├─ id ...................... Size ID
├─ service_id .............. Service
├─ category_id ............ Category
├─ size_name .............. Name (3m³, 240L, etc.)
├─ base_price ............. Price for 4 days
├─ weight_limit ........... Max weight in kg
├─ excess_charge_per_kg ... Extra £/kg over limit
├─ image_url .............. Image link
└─ is_active .............. Visible or hidden

wp_gowaste_bookings
├─ id ...................... Booking ID
├─ customer_id ............ Customer making booking
├─ service_id .............. Service booked
├─ category_id ............ Category booked
├─ size_id ................ Size booked
├─ address ................ Delivery address
├─ drop_off_date ......... When bin delivered
├─ pickup_date ........... When bin picked up
├─ hire_days ............. Total days
├─ total_price ........... Total cost
├─ payment_status ........ pending/paid
├─ booking_status ........ pending/confirmed/completed
└─ timestamps ............ Created and updated times

wp_gowaste_customers
├─ id ...................... Customer ID
├─ user_id ................ WordPress user (if registered)
├─ first_name ............ Customer first name
├─ last_name ............ Customer last name
├─ email ................. Email address (unique)
├─ phone ................ Phone number
├─ address .............. Customer address
└─ timestamps ........... Created and updated times
```

### Backup & Recovery

**Backup Database:**
```bash
mysqldump -u wordpress -p wordpress > backup.sql
```

**Restore Database:**
```bash
mysql -u wordpress -p wordpress < backup.sql
```

**Delete All GoWaste Data:**
```sql
DROP TABLE wp_gowaste_bookings;
DROP TABLE wp_gowaste_customers;
DROP TABLE wp_gowaste_sizes;
DROP TABLE wp_gowaste_categories;
DROP TABLE wp_gowaste_services;
```

---

## 🔐 Security Tips

### Best Practices

1. **Keep WordPress Updated** - Regular WordPress updates patch vulnerabilities
2. **Keep Plugins Updated** - Check for updates monthly
3. **Use Strong Passwords** - Complex admin passwords prevent unauthorized access
4. **Limit Admin Users** - Only give admin access to trusted people
5. **Regular Backups** - Backup weekly in case of issues
6. **Check Bookings** - Review bookings for spam or unusual activity
7. **Monitor Emails** - Verify customers actually receive confirmations

### Security Features

- ✅ All form data validated before saving
- ✅ SQL injection protection (prepared statements)
- ✅ XSS protection (output escaping)
- ✅ Admin pages require authentication
- ✅ Nonce verification on critical operations
- ✅ Password hashing for user accounts
- ✅ Table prefixing prevents naming conflicts

---

## 📞 Support & Maintenance

### Regular Maintenance Tasks

**Weekly:**
- [ ] Review new bookings
- [ ] Check customer emails are working
- [ ] Monitor admin menu for errors

**Monthly:**
- [ ] Review reports for unusual activity
- [ ] Check database size
- [ ] Clear debug.log if large
- [ ] Check for WordPress updates

**Quarterly:**
- [ ] Verify all services/categories/sizes active
- [ ] Check pricing is accurate
- [ ] Review customer feedback

**Annually:**
- [ ] Full backup and test restore
- [ ] Security audit
- [ ] Performance review

### Common Admin Tasks

**Add New Service:**
1. Services Setup > Services tab
2. Fill in name, description, image
3. Click Add Service ✅

**Edit Service:**
1. Services Setup > Services tab
2. Click Edit on service
3. Change fields
4. Click Update ✅

**Delete Service:**
1. Services Setup > Services tab
2. Click Delete on service
3. Confirm deletion ✅
4. Note: Deletes all linked categories and sizes

**View All Bookings:**
1. GoWaste Bookings > All Bookings
2. See all customer bookings
3. Click booking to view details ✅

**Export Customer Contacts:**
1. GoWaste Bookings > Customers
2. Select all customers
3. Copy/paste to Excel ✅

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| README.md | Overview and features |
| SECURITY-AUDIT.md | Complete security audit |
| SAFE-ACTIVATION-GUIDE.md | Step-by-step activation guide |
| PLUGIN-HEALTH-CHECK.md | System health and requirements |
| QUICK-START.md | Getting started (this file) |
| ARCHITECTURE.md | Technical design overview |

---

## Version History

### v1.1.0 (Current)
- ✅ Full security audit completed
- ✅ Image support for services, categories, sizes
- ✅ Hierarchical service structure
- ✅ Dynamic pricing system
- ✅ 7-step booking form wizard
- ✅ Comprehensive documentation

### v1.0.0 (Initial)
- Basic booking form
- Service management
- Admin dashboard

---

**Need Help?**

1. Check this Quick Reference Guide
2. Read SECURITY-AUDIT.md for technical details
3. Check SAFE-ACTIVATION-GUIDE.md for activation issues
4. Review PLUGIN-HEALTH-CHECK.md for system requirements
5. Check WordPress debug.log for error messages

---

**Status:** ✅ Production Ready  
**Last Updated:** January 9, 2026  
**Plugin Version:** 1.1.0
