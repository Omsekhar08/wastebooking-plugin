# Admin Quick Start Guide - GoWaste Booking System

## What Has Changed?

The booking system now features **dynamic services, categories, and sizes management** instead of hardcoded values. Admins can add/edit/delete services, categories, and pricing directly from the WordPress dashboard!

## How to Access Services Setup

1. Login to WordPress Admin
2. Go to **GoWaste Bookings** menu (left sidebar)
3. Click **Services Setup**

You'll see three tabs:
- **Services** - Manage service types
- **Categories** - Manage categories within services
- **Sizes & Pricing** - Manage sizes and pricing

---

## Step-by-Step: Adding a Service

### Example: Add "Wheelie Bin" Service

1. Click **Services** tab
2. Under "Add New Service", fill in:
   - **Service Name:** Wheelie Bin
   - **Description:** Standard residential wheelie bin collection service
   - **Image URL:** (Leave blank if no image, or paste URL to wheelie bin image)
3. Click **Add Service**

✅ Service created! Now you can add categories to it.

---

## Step-by-Step: Adding a Category

### Example: Add "Small" Category to Wheelie Bin

1. Click **Categories** tab
2. Under "Add New Category", fill in:
   - **Service:** Wheelie Bin (dropdown)
   - **Category Name:** Small
   - **Description:** Small wheelie bin for light household waste
3. Click **Add Category**

✅ Category created! Now you can add sizes to it.

---

## Step-by-Step: Adding Size & Pricing

### Example: Add "3m³ General" Size with Pricing

1. Click **Sizes & Pricing** tab
2. Under "Add New Size & Pricing":
   - **Service:** Wheelie Bin
   - **Category:** Small
   - **Size Name:** 3m³ General
   - **Size Description:** General household waste, 450kg limit
   - **Base Price:** 360 (£360 for 4-day hire)
   - **Weight Limit:** 450 (kg)
   - **Excess Charge per kg:** 0.38 (£0.38 per kg over limit)
3. Click **Add Size**

✅ Size and pricing added!

---

## Pricing Explained

### Base Price
- Price for **4-day hire** (standard period)
- Example: £360 = 4 days

### Weight Limit
- Maximum weight included
- Example: 450kg included in £360

### Excess Charge
- Cost per kg over the weight limit
- Example: £0.38 per kg over 450kg

### Calculation
```
4-day hire:  £360
5-day hire:  £360 + (1 day × £90/day) = £450
6-day hire:  £360 + (2 days × £90/day) = £540
```

---

## Complete Example: Full Service Setup

### Service Structure
```
📦 WHEELIE BIN (Service)
├── 🏠 SMALL (Category)
│   ├── 💚 3m³ General - £360 base, 450kg limit, £0.38/kg excess
│   ├── 💚 3m³ Green - £250 base, 450kg limit, £0.20/kg excess
│   └── 💚 3m³ Hardfill - £255 base, 3000kg limit, £0.05/kg excess
├── 📦 LARGE (Category)
│   ├── 🟦 7.5m³ General - £485 base, 1000kg limit, £0.38/kg excess
│   └── 🟦 7.5m³ Green - £290 base, 1000kg limit, £0.20/kg excess
└── 🟥 EXTRA LARGE (Category)
    ├── ⬛ 9m³ General - £550 base, 1200kg limit, £0.38/kg excess
    └── ⬛ 9m³ Green - £310 base, 1200kg limit, £0.20/kg excess

📦 SKIP BIN (Service)
├── 🏠 MEDIUM (Category)
│   ├── 💚 6m³ General - £400 base
│   └── 💚 6m³ Green - £280 base
└── 🟥 LARGE (Category)
    ├── ⬛ 10m³ General - £600 base
    └── ⬛ 10m³ Green - £400 base
```

### Setup Steps:
1. **Add Service:** "Wheelie Bin"
2. **Add Service:** "Skip Bin"
3. **Add Categories:** Small, Large, Extra Large (to Wheelie Bin)
4. **Add Categories:** Medium, Large (to Skip Bin)
5. **Add All Sizes & Pricing** to each category

✅ Done! The booking form will automatically show all your services, categories, and pricing!

---

## Editing Services

### To Edit a Service:
1. Go to **Services** tab
2. Find the service in the list
3. Click **Edit** button
4. Modify details
5. Click **Update Service**

### To Delete a Service:
1. Go to **Services** tab
2. Click **Delete** button (⚠️ Also deletes all categories and sizes!)
3. Confirm deletion

---

## Editing Categories

### To Edit a Category:
1. Go to **Categories** tab
2. Click **Edit** button
3. Modify details
4. Click **Update Category**

### To Delete a Category:
1. Click **Delete** button (⚠️ Also deletes all sizes in this category!)
2. Confirm deletion

---

## Editing Sizes & Pricing

### To Edit a Size:
1. Go to **Sizes & Pricing** tab
2. Click **Edit** button
3. Modify pricing or details
4. Click **Update Size**

### To Delete a Size:
1. Click **Delete** button
2. Confirm deletion

---

## How Customers See It

When customers use the booking form, they see:

### Form Flow:
1. **📍 Address** - Enter address
2. **🗑️ Service** - Choose service (all your services appear here!)
3. **🔖 Category** - Choose category (only for selected service!)
4. **📏 Size** - Choose size (shows price, weight limit, excess charges!)
5. **📅 Hire Dates** - Choose dates (price auto-calculates!)
6. **👤 Customer** - Enter name, email, phone
7. **💳 Payment** - Shows calculated total price
8. **Submit** - Book!

---

## Tips & Best Practices

### ✅ DO
- ✅ Add descriptive names (customers see these)
- ✅ Set accurate weights and excess charges
- ✅ Use consistent pricing (similar sizes should have similar logic)
- ✅ Upload service images (makes form more attractive)
- ✅ Keep categories organized (e.g., Small, Medium, Large)

### ❌ DON'T
- ❌ Leave base price blank (required!)
- ❌ Use confusing category names (keep it simple)
- ❌ Mix units (use kg for weights, £ for prices)
- ❌ Create duplicate services/categories
- ❌ Delete a service you still need (no undo!)

---

## FAQ

**Q: Can I change prices without losing bookings?**  
A: Yes! Old bookings keep their original prices. New bookings use new prices.

**Q: What if I delete a size by mistake?**  
A: You'll need to add it again. There's no undo.

**Q: Can customers see inactive services?**  
A: No, only active services/categories/sizes show in the booking form.

**Q: Can I have the same category in multiple services?**  
A: Currently no, each category belongs to one service. Create separate categories if needed.

**Q: How do I show images in the form?**  
A: Upload the image to your WordPress media library, copy the URL, and paste it in the Service Image URL field.

**Q: Can customers override the price?**  
A: No, prices are calculated automatically from your settings.

---

## Database Location

All data is stored in WordPress database tables:
- `wp_gowaste_services` - Services
- `wp_gowaste_categories` - Categories
- `wp_gowaste_sizes` - Sizes & Pricing
- `wp_gowaste_bookings` - Customer bookings (includes service/category/size IDs and total price)

---

## Support

If you encounter issues:

1. **No Services Showing** 
   - Make sure you added at least one service
   - Check if services are marked as "Active"

2. **Form Not Loading**
   - Clear browser cache
   - Check WordPress debug log
   - Verify shortcode: `[gowaste_booking_form]`

3. **Price Not Calculating**
   - Check if size has a base price
   - Check if dates are selected
   - Check browser console for JavaScript errors

---

**Last Updated:** January 2026  
**Version:** 1.0.0
