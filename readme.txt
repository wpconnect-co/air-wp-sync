=== Air WP Sync - Airtable to WordPress ===
Author: WP connect
Author URI: https://wpconnect.co/
Contributors: wpconnectco, thomascharbit, vincentdubroeucq
Tags: airtable, integration, api, automation, synchronization
Requires at least: 6.9
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 2.9.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Swiftly sync Airtable to your WordPress website!

== Description ==

By connecting your Airtable database platform to your WordPress website, this plugin helps you manage your content better. Identify the Airtable fields you wish to link to WordPress and choose the format for your imported contents: articles, pages, products, users, taxonomies, etc. Simply define your ideal update frequency. Your plugin will automatically sync everything swiftly!

Upgrade to [Pro+ Version](https://wpconnect.co/air-wp-sync-plugin/#compare-plans) to unleash advanced features, including CPTs, ACF, SEO plugin integration (Yoast, Rank Math, AllInOne SEO, SEOPress), and more — or even better, try our [Air WP Sync for WooCommerce](https://wpconnect.co/woocommerce-airtable-integration/) which includes all the Pro+ features and full compatibility with WooCommerce to manage your products, inventory, orders, and more.

Keep your content fresh and your workflow smooth.

== What’s New? ==

Since our latest releases, we’ve expanded Air WP Sync with new functionalities:
- Improved UI/UX experience
- Support for multiple post types and meta fields
- Enhanced automation logic
- Compatibility with major SEO plugins
- New product: [Air WP Sync for WooCommerce](https://wpconnect.co/air-wp-sync-woocommerce/) to sync products and orders

== Features ==

= Create connections to your Airtable tables =
* Set up as many connections as you want  
* Publish an unlimited number of connections

= Choose the content format you want to import =
* Import your contents in your preferred format: articles, pages, etc.
* Import Users and Taxonomie terms
* Link Airtable columns to WordPress fields  

= Sync your personalized data =
* Create new custom fields  
* Use specific content formats "Custom Post Types" ([Pro+ Version](https://wpconnect.co/air-wp-sync-plugin/#compare-plans))

= Define synchronization setups =
* Sync your data manually or automatically  
* Select update frequency  
* Set up synchronization method (add, update, delete)

= Third-party plugins support =
([Pro+ Version](https://wpconnect.co/air-wp-sync-plugin/#compare-plans))  
* ACF (Advanced Custom Fields) & JetEngine CPT  
* SEO plugins: Yoast, Rank Math, SEOPress, AllInOne SEO
* The Events Calendar
* WooCommerce (products & orders sync) - ([Available in Air WP Sync for WooCommerce](https://wpconnect.co/woocommerce-airtable-integration/))

[youtube https://www.youtube.com/watch?v=iSapJyDzIG8&list=PLVcMc55QQRBN3bduG_CNAw0wn6bQmcXmR]


== Installation ==

1. From your WordPress Dashboard, go to "Plugins > Add New".
2. Search for "Air WP Sync".
3. Click on "Install Now" and activate the plugin.
4. Find Air WP Sync in the sidebar to start using it.

== How to unleash your plugin's full potential? ==

1. Go to the Air WP Sync plugin page, click on “Add New” next to “Connections”.
2. Enter a name for your new connection.
3. Fill in the Airtable Settings (Airtable Access token available [here](https://airtable.com/account)).
4. Select the form in which you want to import your content from your table (article, page, etc.) and set up the additional settings.
5. Link your table fields with WordPress fields.
6. Choose the Sync Settings (Strategy and Trigger).
7. Publish the connection.
8. Press "Sync Now" to sync your content for the first time.

== Frequently Asked Questions ==

= What is Airtable? =  
Offered in SaaS mode, Airtable is a database tool designed to create a simple online form and a project management environment or even a custom CRM. Equipped with an automatic translation function, Airtable manages multiple views: maps, calendars, Kanban boards, Gantt charts, etc.

= Why do I need an Airtable account? =
Air WP Sync plugin uses the Airtable Access token to link columns with fields and send data. Creating an account on Airtable is free. Once connected, you can get the Airtable Access token [here](https://airtable.com/account)).

= Do I need a paid Airtable plan? =  
Not necessarily. Airtable offers a free plan with up to 1000 records per base and 1GB attachments, enough for many projects.

= What do I get with Pro+ version? =  
- Pro+ adds CPTs, ACF, SEO plugins support, and extra power features.  
See details: [Compare Plans](https://wpconnect.co/air-wp-sync-plugin/#pricing-plan)


= Do I have to pay to use the plugin and Airtable? =
We offer two versions of our plugin:
- Free Version: This version is available to all users at no cost [Learn more and get the Free Version here](https://wordpress.org/plugins/air-wp-sync/).
- Pro+ Version: This version provides extended functionalities, designed for those who need the most from our plugin. [Learn more and get the Pro+ Version here](https://wpconnect.co/air-wp-sync-plugin/#pricing-plan).
Airtable offers a free plan for an unlimited number of databases and small teams of up to 5 people. You will be able to add up to 1000 entries in each database and store up to 1 GB of attachments, but you will be limited to 1,000 API calls per workspace/per month.
Depending on your needs, several paid subscriptions allow you to unlock these limitations while accessing more advanced features ([see prices](https://www.airtable.com/pricing)).

= How are my databases synchronized? =
Once you have defined the synchronization frequency and published your connection, relax: everything is automatic. It is also possible to manually synchronize the connection - whenever you want - using the 'Sync Now' button.


== External services ==

This plugin connects to the Airtable API (https://api.airtable.com/v0/), a third-party service provided by Formagrid Inc. (Airtable), to read the content you choose to synchronize with your WordPress website. The plugin does not work without it. It never writes anything to your Airtable bases.

**What it is used for:** listing your Airtable bases, tables, views and fields (Airtable Meta API, `/meta/bases` and `/meta/bases/{baseId}/tables`), and reading the records of the table you connected (`/{baseId}/{tableId}`), including linked records. Files attached to Airtable records (attachments) are downloaded from the file URLs provided by Airtable when you map them to WordPress media.

**What data is sent, and when:**
* Your Airtable personal access token, sent as an authorization header with every request.
* The identifiers of the base, table, view and record you selected, and the filters or formula you defined to restrict the records to import.
* This happens when you set up or edit a connection in the WordPress admin (to load your bases, tables, fields and to check your filters), when you click "Sync Now", and on each scheduled synchronization.
* No data about your visitors is sent. Data returned by Airtable is stored in your WordPress database as the content you mapped.

This service is provided by Airtable: [Terms of Service](https://www.airtable.com/company/tos) and [Privacy Policy](https://www.airtable.com/company/privacy).

== Screenshots ==

1. All Connections
2. Airtable Settings
3. Import Settings
4. Field Mapping
5. Sync Settings

== Changelog ==

[Full changelog](https://wpconnect.co/changelog/changelog-air-wp-sync-free-version/)

== Troubleshooting ==

Make sure you have created your databases and Airtable columns names before adding a new connection. If you don't see it, wait 15 minutes. For performance reasons, your Airtable elements are cached for 15 minutes.
If needed, you can download the latest log file of a connection from the "Actions" box of the connection screen. Log files are stored in /wp-content/uploads/airwpsync-logs/, a folder protected against direct access.

== Support ==

Open a ticket via the [WordPress support forum](https://wordpress.org/support/plugin/air-wp-sync/)

== Source code and build ==

The full source code of this plugin, including the unminified JavaScript sources, is publicly available at https://github.com/wpconnect-co/air-wp-sync

The compiled JavaScript files shipped in `assets/js/` are built from the sources in `assets/src/`:

* `assets/src/filters/` (React app) builds `assets/js/filters/main.js` (connection filters).
* `assets/src/metabox-mapping/` (React app) builds `assets/js/metabox-mapping/main.js` (fields mapping).
* `assets/src/air-wp-sync-ui/` (React/TypeScript component library and icons, in `assets/src/air-wp-sync-ui/icons/`) builds `assets/js/air-wp-sync-ui/library/`.
* `assets/js/admin-page.js` and `modules/*/assets/js/*.js` are not compiled. `assets/js/alpinejs@3.10.2.min.js` is the unmodified minified build of [Alpine.js 3.10.2](https://github.com/alpinejs/alpine).

To build them, run `npm ci && npm run build` in each of the folders above (see the README file of each folder for details; start with `assets/src/air-wp-sync-ui/`, as the other two use it).

PHP dependencies (Action Scheduler) are declared in `composer.json`: run `composer install --no-dev --optimize-autoloader` at the root of the plugin to install them in `vendor/`.
