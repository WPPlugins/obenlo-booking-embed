=== Obenlo Booking ===
Contributors: olouisbiz
Tags: booking, appointments, experiences, events, obenlo
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed your Obenlo Public Page and bookable services, experiences, stays, rentals, or events on any WordPress page or post.

== Description ==
Obenlo Booking lets businesses embed their live Obenlo Public Page (`https://obenlo.com/@yourhandle/`) on their WordPress website with a single shortcode.

**Why Obenlo Booking?**

* **Free Public Page ($0/mo):** Launch or claim your Obenlo Host Profile at [obenlo.com](https://obenlo.com/host-dashboard/) with zero upfront monthly fees.
* **Real-Time Direct Booking:** Accept appointments, classes, experiences, rentals, events, and stays right from your WordPress pages.
* **0% Guest Booking Fees & Direct Payouts:** Keep bookings seamless with automated payouts via Stripe and PayPal.
* **1-Click Shortcode Setup:** Save your default `@handle` once in WP Admin and paste `[obenlo_booking]` anywhere.

Usage:
`[obenlo_booking handle="yourhandle"]`

Optional height parameter (default 1050px):
`[obenlo_booking handle="yourhandle" height="1200"]`

== External services ==
This plugin connects to **Obenlo** (`https://obenlo.com`), an external booking and local discovery platform operated by Obenlo LLC, in order to display a business's live Obenlo Public Page and booking checkout inside an embedded `<iframe>`.

Whenever a visitor loads a WordPress page or post containing the `[obenlo_booking]` shortcode, the visitor's browser makes a request to `https://obenlo.com/@<handle>/?embed=1`, transmitting the configured `@handle` along with standard HTTP request data (such as IP address, browser User-Agent, and referrer). No data is sent from WordPress unless the `[obenlo_booking]` shortcode is rendered on a page.

This service is provided by Obenlo LLC:
* [Obenlo Terms of Service](https://obenlo.com/terms/)
* [Obenlo Privacy Policy](https://obenlo.com/privacy/)

== Installation ==
1. Upload the `obenlo-booking-embed` folder to `/wp-content/plugins/`.
2. Activate the plugin through the Plugins menu in WordPress.
3. Open **Obenlo Booking** in your WordPress Admin sidebar to create/claim your Obenlo Host Profile, save your default `@handle`, and copy `[obenlo_booking]`.
4. Add `[obenlo_booking]` (or `[obenlo_booking handle="yourhandle"]`) to any page or post.

== Screenshots ==
1. Obenlo Booking settings and 1-click shortcode generator inside WordPress Admin.
2. Quick Settings & Guide access directly from the WordPress Plugins list.

== Changelog ==
= 1.2.1 =
* Increased default embed height from `760px` to `1050px` (minimum `700px`) so the full Public Page and `Powered by Obenlo.com` footer display cleanly out of the box without vertical scrolling.

= 1.2.0 =
* Added **Default Tab** setting (`Services`, `Experiences`, `Stays`, `Rentals`, `Events`, `Products`, `Offers`, `About`, `Reviews`) and `[obenlo_booking tab="..."]` shortcode override.
* Improved embed presentation with a full-width framed container (`alignwide`) for block themes.

= 1.1.0 =
* Added **Obenlo Booking** WordPress Admin sidebar menu and Plugins **Settings & Guide** link.
* Added default `@handle` and height settings so `[obenlo_booking]` works without repeating attributes.
* Added step-by-step usage guide, copy-ready shortcode box, and direct links to create or claim an Obenlo Host Profile.

= 1.0.0 =
* Initial release with `[obenlo_booking]` shortcode support.
