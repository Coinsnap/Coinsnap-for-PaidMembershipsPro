=== Bitcoin payment for Paid Memberships Pro ===
Contributors: coinsnap
Tags: bitcoin, lightning, paid memberships pro, membership, btcpay
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accept Bitcoin and Lightning for Paid Memberships Pro memberships, subscriptions, recurring plans, day passes and restricted content.

== Description ==

= Add Bitcoin and Lightning payments to Paid Memberships Pro =

Coinsnap for Paid Memberships Pro adds Bitcoin as a payment option to the existing Paid Memberships Pro checkout and membership workflow.

Members can pay with **Bitcoin via Lightning or on-chain** for membership levels, subscriptions, recurring plans, time-based access, supporter memberships, consulting access and restricted content.

Coinsnap can be offered alongside existing gateways such as Stripe or PayPal, or used as a standalone Bitcoin payment option.

Coinsnap is **Bitcoin payment software for merchants** and a brand of **Onlineshop24 d.o.o., Serbia**.

= Key features =

* Accept **Bitcoin and Lightning payments** in Paid Memberships Pro
* Support for **Lightning and Bitcoin on-chain**
* Works with PMPro membership levels and checkout
* Suitable for one-time memberships, subscriptions, recurring plans and time-based access
* Support for day passes, monthly access and custom membership durations
* Use Bitcoin alongside Stripe, PayPal and other gateways
* Support for **Coinsnap** and **BTCPay Server**
* BTCPay Server setup wizard
* Customizable Bitcoin payment-button text
* Redirect and custom return URL after payment
* Payment-status mapping for Expired, Processing and Settled
* Optional **Bitcoin discount**
* Membership activation after successful payment
* No own Lightning node required when using Coinsnap
* Non-custodial / self-custody payment model
* Optional bank settlement through supported Coinsnap partners
* Open source and free to install

= Typical use cases =

Use Coinsnap for Paid Memberships Pro for:

* monthly memberships
* annual memberships
* day passes
* short-term access
* restricted articles and premium content
* member-only downloads
* online courses
* community access
* supporter memberships
* paid consulting or one-on-one sessions
* low-priced memberships and micro-subscriptions
* global membership programs

= How it works =

1. Install and activate Paid Memberships Pro. It is no longer in the WordPress.org plugin directory: download it from https://www.paidmembershipspro.com/ and upload the ZIP under Plugins → Add New → Upload Plugin.
2. Install and activate Coinsnap for Paid Memberships Pro.
3. Go to **Memberships → Settings → Payments**.
4. Select Coinsnap as a payment gateway.
5. Open the Coinsnap gateway settings.
6. Choose Coinsnap or BTCPay Server.
7. Enter the required connection details.
8. Configure payment button, redirects and payment-status mapping.
9. Create or configure your membership levels.
10. Make a test Bitcoin payment.

= Coinsnap or BTCPay Server =

The add-on supports:

* **Coinsnap** — accept Bitcoin without operating your own Bitcoin or Lightning payment infrastructure.
* **BTCPay Server** — connect your own self-hosted BTCPay Server.

= Memberships and recurring plans =

Bitcoin can be used with membership levels, subscriptions and recurring plans configured in Paid Memberships Pro.

A successful Bitcoin payment can activate the configured membership period.

Bitcoin payments are not automatically renewed like a stored-card subscription. A member may need to complete the next Bitcoin payment manually unless the selected Lightning setup provides compatible subscription functionality.

= Bitcoin discount =

The current Coinsnap Paid Memberships Pro product supports an optional **Bitcoin discount**.

A fixed or percentage-based discount can be used to encourage members to choose Bitcoin.

= Payment status mapping =

Coinsnap tracks three payment states:

* **Expired**
* **Processing**
* **Settled**

These can be mapped to the corresponding Paid Memberships Pro order/payment statuses.

= Checkout and redirects =

The Bitcoin payment option can be customized in PMPro checkout.

You can change the payment-button text, enable automatic redirect after successful payment and configure a custom return or thank-you URL.

= Settlement =

With Coinsnap, payments can be settled to a compatible Bitcoin or Lightning wallet.

One option is the [Coinsnap Wallet](https://coinsnap.io/wallet/).

Coinsnap follows a non-custodial / self-custody approach and does not hold merchant Bitcoin.

Depending on the merchant setup and supported partner integrations, Bitcoin payments can also be automatically converted and settled to a bank account.

= Fees =

Coinsnap charges a **1% transaction fee**. The fee is handled separately through the merchant's Coinsnap balance and is not deducted from the Bitcoin payment.

= More information =

* Product page: https://coinsnap.io/wp-add-ons/paid-memberships-pro/
* User Guide: https://coinsnap.io/user-guides/paid-memberships-pro-bitcoin-user-guide/
* WordPress Plugin Directory: https://wordpress.org/plugins/coinsnap-for-paid-memberships-pro/
* Demo: https://paidmembershippro.coinsnap.org/
* GitHub: https://github.com/Coinsnap/Coinsnap-for-PaidMembershipsPro
* Coinsnap Wallet: https://coinsnap.io/wallet/
* Coinsnap API: https://docs.coinsnap.io/
* Coinsnap account: https://app.coinsnap.io/register

== Installation ==

1. Install and activate **Paid Memberships Pro**. It is no longer in the WordPress.org plugin directory: download it from https://www.paidmembershipspro.com/ and upload the ZIP under **Plugins → Add New → Upload Plugin**.
2. In WordPress, go to **Plugins → Add New**.
3. Search for **Bitcoin payment for Paid Memberships Pro**.
4. Install and activate the Coinsnap add-on.
5. Go to **Memberships → Settings → Payments**.
6. Select Coinsnap and open the Coinsnap settings.
7. Connect Coinsnap or BTCPay Server.
8. Configure payment button, redirects and status mapping.
9. Save the settings.
10. Make a test membership purchase with Bitcoin.

== Frequently Asked Questions ==

= Can Paid Memberships Pro accept Bitcoin payments? =

Yes. Coinsnap adds Bitcoin and Lightning payments directly to Paid Memberships Pro checkout.

= Can members pay with both Lightning and Bitcoin on-chain? =

Yes. The integration supports both Lightning and Bitcoin on-chain.

= Can I use Bitcoin for recurring membership plans? =

Yes. Bitcoin can be used with recurring membership plans defined in Paid Memberships Pro. Bitcoin payments are not automatically renewed like stored-card subscriptions, so a new Bitcoin payment may be required for the next membership period.

= Can I use Bitcoin for one-time or short-term access? =

Yes. Examples include one-time memberships, monthly access, day passes and other custom membership durations.

= Can Bitcoin be offered alongside Stripe or PayPal? =

Yes. Coinsnap can be offered alongside other PMPro gateways or used as a standalone Bitcoin option.

= Can I use my own BTCPay Server? =

Yes. BTCPay Server is supported as an alternative to Coinsnap.

= Does the plugin support a Bitcoin discount? =

Yes. The current Coinsnap product documentation includes an optional fixed or percentage-based Bitcoin discount.

= Can I customize the payment button and return page? =

Yes. The plugin supports customizable checkout text and redirect/return URL settings.

= When is a membership activated? =

The membership is activated after the Bitcoin payment is successfully settled.

= Do I need my own Lightning node? =

No. When using Coinsnap, no own Lightning node or Bitcoin payment server is required.

= Does Coinsnap hold my Bitcoin? =

No. Coinsnap follows a non-custodial / self-custody approach and does not hold merchant Bitcoin.

= Can payments be settled to a bank account? =

Depending on the merchant setup and supported partner integrations, Bitcoin payments can be converted and settled to a bank account.

= What does Coinsnap cost? =

Coinsnap charges a 1% transaction fee.

== Screenshots ==

1. Install Bitcoin payment for Paid Memberships Pro from the WordPress Plugin Directory
2. Paid Memberships Pro payment settings
3. Select Coinsnap as payment gateway
4. Choose Coinsnap or BTCPay Server
5. BTCPay Server setup wizard
6. Customize Bitcoin checkout button and redirect settings
7. Configure payment-status mapping
8. Paid Memberships Pro membership checkout
9. Bitcoin and Lightning payment QR code
10. Successful payment and membership activation

== Changelog ==

= 1.1.2 :: 2026-12-17 =
* Fix: With several Coinsnap plugins active on one site, the connection check in the settings could fail.
* Update: "Redirect after payment" is switched on by default. Sites that saved it as off keep it off.
* Fix: The payment button at checkout shows a default text when none is set.
* Update: Invoices carry the plugin name and the WordPress version, so payments are easier to match in Coinsnap or BTCPay Server.
* Fix: Issues reported by the WordPress Plugin Check are resolved.

= 1.1.1 :: 2026-12-01 =
* Fix: A new Coinsnap store that has no webhook yet can be connected. Before, the connection check said "API connection is not established" and the webhook was never registered.
* Fix: Coinsnap payments no longer need the CoinGecko exchange rates service. Before, checkout and the connection check failed when that service was down or limited requests. With BTCPay Server the rates are still loaded.
* Fix: When the payment server refuses the webhook or the connection, the connection check shows its reason, for example "Webhook URL must be a valid HTTPS URL." The reason for a refused webhook or invoice is also written to the PHP error log. Members still see only a general message.
* Fix: The log no longer says "a stale webhook could not be deleted" when the old webhook was deleted.
* Fix: Paid Memberships Pro is found when it is installed in a folder with another name (for example after a download from GitHub). Before, the plugin said Paid Memberships Pro was missing and deactivated itself.
* Fix: The "Paid Memberships Pro is missing" message is shown with the admin notices, says where to download Paid Memberships Pro, and no longer appears next to "Plugin activated." Before, it was printed above the page, also for visitors.
* Fix: A new order no longer makes Coinsnap the site's default gateway, and the checkout of other gateways keeps its billing address and payment fields.
* Added: Each invoice carries the order number, the membership level, totals, tax, discount code, billing period and the member's name, email, phone and billing address, so a payment can be matched to its order in the Coinsnap or BTCPay Server dashboard. The plugin has no setting to switch this off.
* After updating: if the connection check said "API connection is not established", open Memberships → Settings → Payments once. The connection check then registers the webhook. The site must be reachable over HTTPS.

= 1.1.0 :: 2026-11-16 =
* Security: Webhooks are verified with the timestamped X-Coinsnap-Signature header (Coinsnap) or BTCPay-Sig (BTCPay Server), with a timing-safe comparison. A missing webhook secret rejects every webhook.
* Security: A membership is granted only when the invoice is settled, was created by this plugin for that order, and matches the amount and currency it asked for; and only once per order. Before, any invoice in the store with a matching order ID changed the order, and every repeated webhook granted the membership again.
* Security: "Processing" no longer grants the membership (it defaulted to success). Paid and refunded orders are never changed by a later webhook. BTCPay invoices marked settled by hand are not accepted.
* Security: If the invoice cannot be created at checkout, the checkout stops with an error. Before, an error at this step could let Paid Memberships Pro grant the membership without a payment.
* Security: The BTCPay Server setup callback only accepts a one-time code issued by the settings page, and the server URL is saved only together with a verified key. Before, anyone could post an API key and switch the site to their own BTCPay store.
* Security: The API key fields no longer show the saved key; leave them empty to keep it. A BTCPay key is not kept when the server URL changes.
* Security: The library no longer sends an Access-Control-Allow-Origin: * header, and API error replies are no longer copied into error messages. In wp-admin only the payment server's short reason is shown.
* Security: The BTCPay Server setup callback asks BTCPay what the received key may do (GET /api/v1/api-keys/current) and accepts only a key limited to one store with the permissions the plugin needs. Before, it trusted the permissions and store ID posted with the key, so someone with an account on the merchant's BTCPay server could save their own store's key.
* Security: A BTCPay API key pasted on the settings page is saved only if BTCPay confirms it is limited to the configured store. The setup wizard asks only for the permissions the plugin uses.
* Security: Viewing the payment settings page no longer checks, deletes or re-registers the webhook; only the connection check (administrator and nonce) does.
* Security: One payment for a recurring level gives access for one billing period. Before, the membership never ended, because this gateway does not charge again.
* Fix: An expired invoice no longer marks an unpaid order as "success". Paid Memberships Pro 3 saves the old default Expired status "cancelled" as "success"; it is now saved as "error".
* Fix: The plugin runs on PHP 7.4 again (the new webhook classes used PHP 8 syntax). Webhook errors return 503 without details. uninstall.php removes the plugin's own settings, keys and webhook secret.
* Fix: Invoices are created for the order total, tax included. Before, they were created for the subtotal, so tax was never collected.
* Fix: Orders waiting for payment are saved as "token" instead of "success".
* Fix: Checkout with a discount code no longer calls an undefined function (now()).
* Fix: The checkout step no longer runs for other gateways' checkouts.
* Fix: A payment server outage no longer deletes and re-registers the webhook. The exchange rate lookup gives up after 3 tries instead of retrying forever.

= 1.0.6 :: 2026-05-24 =
* Compatibility with Paid Memberships Pro 3.7.3 is tested.
* Compatibility with WordPress 7.0 is tested.

= 1.0.5 :: 2026-04-07 =
* Updated Coinsnap Invoice client.
* Updated Coinsnap Store client.
* Compatibility with Paid Memberships Pro 3.7.1 is tested.
* Compatibility with WordPress 6.9.4 is tested.

= 1.0.4 :: 2026-03-07 =
* Compatibility with Paid Memberships Pro 3.6.4 - 3.6.5 is tested.
* Updated plugin description.

= 1.0.3 :: 2025-12-28 =
* Compatibility with Paid Memberships Pro 3.6.3 is tested.
* Updated PHP files protection.

= 1.0.2 :: 2025-12-04 =
* Compatibility with Paid Memberships Pro 3.6.2 is tested.
* Compatibility with WordPress 6.9 is tested.

= 1.0.1 :: 2025-10-13 =
* Added handling for currencies not supported by BTCPay Server.
* Added custom redirect after payment.

= 1.0.0 :: 2025-10-09 =
* Initial release in WordPress Plugin Directory.
