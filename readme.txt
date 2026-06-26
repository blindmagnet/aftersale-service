=== After-Sale Service Manager ===
Contributors: ghazale
Tags: warranty, after-sale, repair, installation, serial number, sms, service
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A complete after-sale service management system: serial numbers, installation requests, warranty tracking, repair management, and SMS notifications.

== Description ==

**After-Sale Service Manager** gives product-based businesses a full after-sale workflow inside WordPress — without any third-party SaaS.

**Core modules:**

* **Serial Numbers** — Maintain a database of product serials with status (available / installed / blocked)
* **Installation Requests** — Customers request installation via shortcode; admin assigns a technician and records the install date
* **Warranty Management** — Automatic warranty period calculation (configurable months); Jalali date display for Iranian users
* **Repair Requests** — Customer-submitted repair tickets with admin status tracking
* **Service History** — Complete per-product history: installations, repairs, part replacements, periodic services
* **SMS Notifications** — Automated pattern-based SMS via FaraPayamak on every key event
* **Customer Dashboard** — One shortcode gives customers access to warranty check, forms, and their full service history

= Shortcodes =

* `[ass_installation_form]` — Installation request form
* `[ass_warranty_check]` — Warranty check by serial number
* `[ass_repair_form]` — Repair request form
* `[ass_service_history]` — Service history lookup
* `[ass_customer_dashboard]` — Complete customer portal

= For Developers =

Clean OOP structure — one class per concern, singleton bootstrap, nonce-protected AJAX, `dbDelta`-based schema management. All SMS credentials stored in `wp_options`, never hardcoded.

== Installation ==

1. Upload the `aftersale-service` folder to `/wp-content/plugins/`
2. Activate through **Plugins → Installed Plugins**
3. Go to **After-Sale Service → SMS Settings** and enter your FaraPayamak username and password
4. Create pages and add the desired shortcodes

== Frequently Asked Questions ==

= Which SMS provider does this use? =

FaraPayamak (فراپیامک) via their REST BaseServiceNumber API. You need a FaraPayamak account and registered SMS patterns.

= Does it support Jalali (Shamsi) dates? =

Yes — all dates are displayed in Jalali format using built-in conversion.

= Is it compatible with WooCommerce? =

It works independently of WooCommerce. Integration with WooCommerce products is on the roadmap.

= Where are SMS credentials stored? =

In `wp_options` under `ass_sms_settings`. They are never stored in plugin files.

== Screenshots ==

1. Admin dashboard — overview of serials, pending installations, and repairs
2. Serial number management — list with search and status filter
3. Installation request detail — technician assignment and warranty calculation
4. SMS settings page
5. Customer dashboard (frontend)

== Changelog ==

= 1.0.0 =
* Initial release
* Serial number, installation, warranty, repair, service history modules
* FaraPayamak SMS integration
* 5 shortcodes
* Full admin panel

== Upgrade Notice ==

= 1.0.0 =
Initial release.
