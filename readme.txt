=== dimmi ===
Contributors: dimmiai
Tags: woocommerce, chatbot, ai, live chat, sales
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The AI shop assistant that recommends products, adds them to the WooCommerce cart and answers about shipping and returns. Connects in one click.

== Description ==

dimmi puts a chat on every page of your shop that helps customers choose and buy. It suggests the right product with its product card, compares similar products, answers questions about shipping, returns and payments and, with WooCommerce, adds the product to the cart and takes the customer to your checkout. It answers only from your shop's own information and introduces itself as an "AI assistant".

The plugin does one thing: it loads the dimmi chat on your site and connects it to your dimmi account in one click. Everything else (reading the catalog, the shop's rules, the answers, the free trial) is done in the dimmi panel.

dimmi speaks Italian first and answers your customers in their own language.

= What you need =

* A dimmi account. You can start it from the plugin with "Connect to dimmi": the first 7 days are free.
* WooCommerce, for the cart and the product cards. Without WooCommerce the chat still answers on your WordPress site.

== External services ==

This plugin connects to dimmi (https://dimmi-ai.com), a service of Gi. Rus. Digital Consult LTD. It is needed to show the chat: the chat, its answers and its settings run on the dimmi service.

* What it loads: the chat script https://dimmi-ai.com/widget.js, on every public page of the site, only after the site owner has connected the site to their dimmi account.
* What is sent to dimmi, and when: when a page opens, the address and title of the page and a random visitor ID saved in the visitor's browser. When the visitor uses the chat, the messages they write, the products they add to the cart from the chat and the order number shown on the thank you page. The answers are written by an AI model (Claude, by Anthropic) on dimmi's servers.
* "Connect to dimmi" sends the address of the site and of its WordPress admin page to dimmi-ai.com, which sends back the public key of the chat. No other data of the site is sent.
* Terms of service: https://dimmi-ai.com/termini
* Privacy policy: https://dimmi-ai.com/privacy

The read-only WooCommerce key that lets dimmi count the orders that came after a chat is approved by the site owner on WooCommerce's own screen, from the dimmi panel. It is not created or stored by this plugin.

== Installation ==

1. In WordPress go to Plugins, Add New, search for "dimmi" and press Install, then Activate. Or upload the zip from Plugins, Add New, Upload Plugin.
2. Open Settings, dimmi, and press "Connect to dimmi".
3. Sign in to dimmi (or start the free trial) and you come back here already connected.

== Frequently Asked Questions ==

= Do I need to edit my theme? =

No. The plugin adds the chat by itself and removes it when you disconnect or delete the plugin.

= Does the chat slow down the site? =

The script loads with defer, after the content of the page.

= Does it work with WooCommerce? =

Yes. The chat adds simple and variable products to the WooCommerce cart. From the dimmi panel you can also connect the orders with a read-only key, to count the sales that came after a chat.

= Do I see the chat on my site before I pay? =

Your customers see the chat only after you switch dimmi on in the panel and register a card or a SEPA direct debit on Stripe. The first 7 days are free.

= What happens when I delete the plugin? =

The chat disappears from the site and the plugin removes its settings.

== Screenshots ==

1. dimmi recommends the right product and adds it to the WooCommerce cart.
2. On the product page, dimmi answers under the add to cart button.

== Changelog ==

= 1.2.2 =
* After the activation a notice with "Connect to dimmi" shows the next step.

= 1.2.1 =
* Cache purge calls the cache plugins' own methods.
* Translations come from translate.wordpress.org.

= 1.2.0 =
* Readme and texts in English, with the Italian translation included.
* The key never stays in the address bar after "Connect to dimmi".
* Cleanup on delete in uninstall.php.

= 1.1.0 =
* The chat script loads with wp_enqueue_script.
* Texts ready for translation.

= 1.0.0 =
* First version: the chat on every page and the connection in one click.

== Upgrade Notice ==

= 1.2.2 =
A notice after the activation shows the next step.

= 1.2.1 =
Cleaner cache purge after connecting.

= 1.2.0 =
English texts with the Italian translation included, and a safer connection.
