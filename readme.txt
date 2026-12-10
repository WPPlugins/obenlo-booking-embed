=== Obenlo Booking Embed ===
Contributors: olouisbiz
Tags: booking, appointments, experiences, events, obenlo
Requires at least: 5.8
Tested up to: 7.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed your Obenlo Public Page and bookable services, experiences, stays, rentals, or events on any WordPress page or post.

== Description ==
Obenlo Booking Embed lets businesses embed their live Obenlo Public Page (`https://obenlo.com/@yourhandle/`) on their WordPress website with a single shortcode.

Usage:
`[obenlo_booking handle="yourhandle"]`

Optional height parameter (default 760px):
`[obenlo_booking handle="yourhandle" height="850"]`

== External services ==
This plugin connects to **Obenlo** (`https://obenlo.com`), an external booking and local discovery platform operated by Obenlo LLC, in order to display a business's live Obenlo Public Page and booking checkout inside an embedded `<iframe>`.

Whenever a visitor loads a WordPress page or post containing the `[obenlo_booking]` shortcode, the visitor's browser makes a request to `https://obenlo.com/@<handle>/?embed=1`, transmitting the configured `@handle` along with standard HTTP request data (such as IP address, browser User-Agent, and referrer). No data is sent from WordPress unless the `[obenlo_booking]` shortcode is rendered on a page.

This service is provided by Obenlo LLC:
* [Obenlo Terms of Service](https://obenlo.com/terms/)
* [Obenlo Privacy Policy](https://obenlo.com/privacy/)

== Installation ==
1. Upload the `obenlo-booking-embed` folder to `/wp-content/plugins/`.
2. Activate the plugin through the Plugins menu in WordPress.
3. Add `[obenlo_booking handle="yourhandle"]` to any page or post.

== Changelog ==
= 1.0.0 =
* Initial release with `[obenlo_booking]` shortcode support.
