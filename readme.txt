=== Delivery Date & Time Slots for WooCommerce – HDWebmobile ===
Contributors: htrxuan
Donate link: https://paypal.me/htrxuan/20
Tags: delivery date, delivery time, order delivery, shipping schedule, checkout delivery
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.8
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let customers choose a delivery date and time slot at checkout, with blocked days, holidays and lead time. Block and Classic checkout.

== Description ==

HDWebmobile Checkout Delivery Scheduler adds a "Delivery date" and "Delivery time slot" dropdown to checkout, so shoppers can choose exactly when they want their order delivered. Merchants control which weekdays are never available (e.g. no Sunday delivery), block out specific dates (holidays, stock-take days), and set how many days of lead time are needed before the first available delivery date.

The plugin registers its fields using WooCommerce's own native Checkout Fields API on the block-based Checkout, and a traditional hook-based implementation on the classic Checkout. Both paths save to the same order data, so the chosen date and time slot appear on the admin order screen and in order emails regardless of which Checkout your store uses.

= Key Features =
* Supports both the classic (shortcode) Checkout and the block-based Checkout
* Native field rendering with zero custom JavaScript on the block-based Checkout, using WooCommerce's own Checkout Fields API
* Blocked weekdays (e.g. no Sunday/Monday delivery) and specific blackout dates (holidays, stock-take days)
* Configurable lead time (minimum days ahead) and how many days ahead to offer
* Delivery date and time slot are shown automatically in order emails and on the admin Edit Order screen, using WooCommerce's own order-field display
* Every submitted value is re-validated on the server against the live availability rules, so a tampered or stale value can never be saved
* Works for guests and logged-in shoppers alike

= Scope & Limitations =
* No per-slot capacity limits — every time slot is offered on every valid date regardless of how many orders have already picked it; there's no "this slot is full" cutoff in this version
* Time slots are a fixed global list, not date-specific — the same slots are offered for every valid date; slots that vary by day of week aren't supported

= Enjoying this plugin? =
If it helps your site, please consider [leaving an honest review on WordPress.org](https://wordpress.org/support/plugin/hdwebmobile-checkout-delivery-scheduler/reviews/#new-post) -- it helps other WordPress users find it. Found a problem or have an idea? Please [open a support topic](https://wordpress.org/support/plugin/hdwebmobile-checkout-delivery-scheduler/) first so it can be fixed.

= Need help with your store? =
This plugin is made by [HD Web Mobile](https://hdwebmobile.com/), a small WordPress and WooCommerce studio. If you'd like it set up or customised for your site, or your site has a speed, checkout or PHP update problem, there are [fixed-price fixes and custom work](https://hdwebmobile.com/pricing/). Questions about the plugin itself are always answered for free here in the support forum.

== External services ==

This plugin can connect to the WordPress.org Plugin Directory API (api.wordpress.org), but only after an administrator clicks "Look up on WordPress.org" on the WooCommerce > HDWebmobile page. The lookup asks which plugins by the author "htrxuan" are listed on WordPress.org, so newly released HDWebmobile plugins can be installed from that page. It runs at most twice a day, only while an administrator who can install plugins views that page, and it can be turned off again with "Stop looking up". The request contains only the author name, plus the information WordPress sends with every request (your site's address and WordPress version in the user agent). No store, order or customer data is sent. WordPress.org privacy policy: https://wordpress.org/about/privacy/

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/hdwebmobile-checkout-delivery-scheduler` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress. WooCommerce must already be installed and active.
3. Go to **WooCommerce > HDWebmobile > Checkout Delivery Scheduler** to configure lead time, blocked weekdays, blackout dates, and time slots.

== Frequently Asked Questions ==

= Does it work with High-Performance Order Storage (HPOS)? =
Yes. The plugin declares HPOS compatibility and uses the WooCommerce order API, so it works with both HPOS and the older posts-based order storage.

= Does it work with the block-based Cart and Checkout? =
Yes. On the block-based Checkout it uses WooCommerce's own Checkout Fields API. On the classic checkout it uses the classic hooks. Both save to the same order data.

= Will it work with my theme? =
It extends WooCommerce's own cart and checkout, so it follows your theme's styling on both classic and block themes.

= Does it send data to external services? =
No store, order or customer data is sent anywhere, and there is no tracking. The only remote request is an optional WordPress.org plugin lookup that an administrator can turn on; see the External services section.

== How to Use ==

= 1. Configure availability =
Go to **WooCommerce > HDWebmobile > Checkout Delivery Scheduler** (Screenshot 1). Set how many days of lead time are needed, how many days ahead to offer, which weekdays are never available, and list any blackout dates (one per line). Add your time slots as plain text, one per line (e.g. "9:00 AM - 12:00 PM").

= 2. Customers choose at checkout =
On checkout, shoppers see "Delivery date" and "Delivery time slot" dropdowns (Screenshot 2), populated only with dates that respect your blocked weekdays and blackout dates. Both fields are required.

= 3. View the chosen delivery info =
The selected date and time slot appear automatically on the order confirmation page, in order emails, and on the admin Edit Order screen (Screenshot 3), since they're saved as standard WooCommerce order fields.

== Screenshots ==

1. The settings page: lead time, blocked weekdays, blackout dates, and time slots.
2. The Delivery date and Delivery time slot dropdowns on checkout.
3. The chosen delivery date and time slot shown on the admin Edit Order screen.

== Changelog ==

= 1.0.8 =
* Fixed: a delivery date and time slot are no longer asked for when the cart holds only virtual products (on the checkout block this needs WooCommerce 9.9 or later).

= 1.0.7 =
* The plugin's settings screen now links to a paid setup service, and can ask once for a WordPress.org review after the plugin has been used successfully. The request can be dismissed for good.

= 1.0.6 =
* Clearer plugin name and short description. No functional changes.

= 1.0.5 =
* New: an optional "Look up on WordPress.org" button on the WooCommerce > HDWebmobile page. When an administrator turns it on, newly released HDWebmobile plugins can be installed from that page. It is off by default; see External services in this readme.

= 1.0.4 =
* Improved: on the WooCommerce > HDWebmobile page, other HDWebmobile plugins that are on WordPress.org open WordPress's own plugin details window, where they can be installed. Plugins that are installed but inactive can be activated from their card.

= 1.0.3 =
* Declares compatibility with the WooCommerce Cart and Checkout blocks.
* The WooCommerce > HDWebmobile page is now a card grid with one card per plugin; each card opens its own view, and the page's styles and scripts load only on that page.

= 1.0.2 =
* The WooCommerce > HDWebmobile Overview page now has a short introduction to Store Guardian, a separate paid plugin that test-buys from your checkout every hour. It is hidden once Store Guardian is active. No changes to this plugin's own features.

= 1.0.1 =
* Renamed the plugin to "HDWebmobile Checkout Delivery Scheduler" (new slug: hdwebmobile-checkout-delivery-scheduler).
* Rewrote the description and corrected the settings-page location (WooCommerce > HDWebmobile > Checkout Delivery Scheduler).

= 1.0.0 =
* Initial release: blocked weekdays, blackout dates, configurable lead time, support for both classic and block-based Checkout, server-side validation of every submission.

== Upgrade Notice ==

= 1.0.8 =
Fixed: a delivery date and time slot are no longer asked for when the cart holds only virtual products (on the checkout block this needs WooCommerce 9.9 or later).
