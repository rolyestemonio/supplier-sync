# Supplier Sync Plugin

A lightweight WordPress plugin that manages and syncs supplier data, integrates with WooCommerce, and adds a custom “Supplier Shipping” method when products require it.

---

## Setup Instructions

1. **Upload the Plugin**
    - Copy the entire `supplier-sync` folder into `/wp-content/plugins/`.
    - Or zip it and install via **WordPress Admin → Plugins → Add New → Upload Plugin**.

2. **Activate the Plugin**
    - Go to **Plugins → Installed Plugins**.
    - Click **Activate** on **Supplier Sync**.

3. **Verify Custom Post Type**
    - After activation, a new post type **Suppliers** should appear in your WordPress admin sidebar.

4. **ACF (Advanced Custom Fields)**
    - The plugin uses ACF fields (`email`, `phone`, `category`) for supplier data.
    - Make sure ACF is installed and active.

---

## Theme Setup (Required)

1. Make sure the Twenty Twenty-Five theme is installed.
    - You can install it from: Appearance → Themes → Add New → Search “Twenty Twenty-Five”

2. Install the Twenty Twenty-Five Child Theme (e.g., twentytwentyfive-child).
    - The child theme ensures your custom table styles and shortcode layouts match the parent theme’s look.
    - Activate the child theme under Appearance → Themes → Twenty Twenty-Five Child. 
    - The supplier shortcode and plugin styling will automatically use the Twenty Twenty-Five CSS framework.

## Parent Theme

This plugin has been tested with the **Twenty Twenty-Five** WordPress theme.  
If you are using a **child theme**, make sure your child theme’s CSS is active.  
We included a lightweight table styling in the child theme stylesheet for admin and front-end display.

---

## How to Trigger the Sync

You can trigger the supplier sync manually or automatically:

### Option 1: Manual (via URL)
Visit this URL while logged in as an admin: https://yourdomain.com/wp-admin/?run_supplier_sync=1


This simulates fetching supplier data (from static JSON or array) and automatically:
- Creates or updates supplier posts (based on name/email).
- Updates their ACF fields (`email`, `phone`, `category`).

### Option 2: Cron (Optional)
You can also schedule the sync with WP-Cron or your hosting’s cron job:

This simulates fetching supplier data (from static JSON or array) and automatically:
- Creates or updates supplier posts (based on name/email).
- Updates their ACF fields (`email`, `phone`, `category`).

### Option 2: Cron (Optional)
You can also schedule the sync with WP-Cron or your hosting’s cron job:
wget -q -O - https://yourdomain.com/wp-admin/?run_supplier_sync=1 >/dev/null 2>&1


---

## How to View Suppliers

1. Go to **WordPress Admin → Suppliers**.
2. You’ll see a list of suppliers with columns:
    - **Name**
    - **Email**
    - **Phone**
    - **Category**
3. Click a supplier to view or edit details.
4. Supplier data is stored as a custom post type (`supplier`).

---

## WooCommerce Custom Shipping Logic

- A new shipping method called **Supplier Shipping** is automatically registered.
- It **only appears during checkout** if at least one product in the cart has:
    - The checkbox “Requires Supplier Shipping” checked under **Product → General Tab**.
- Default rate: `$10.00` flat.
- This value can be easily customized in `includes/shipping.php`.

---

## Notes & Assumptions

- This plugin assumes you have **WooCommerce** and **Advanced Custom Fields** active.
- Supplier data is simulated using a hardcoded JSON array in `includes/sync.php`.
- You can later replace it with a real API call (e.g., external CRM or ERP).
- The plugin follows WordPress coding standards and is fully namespaced to prevent conflicts.
- Compatible with PHP 7.4+ and WordPress 6.0+.

---

##  Developer Notes

### ✅ Quick Test Checklist
- [x] Suppliers CPT appears in Admin
- [x] Manual Sync URL works
- [x] ACF fields populate correctly
- [x] Supplier Shipping appears when product checkbox is enabled
- [x] Frontend shortcode `[supplier_list]` displays supplier table  
