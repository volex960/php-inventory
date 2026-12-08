# VIZORA Inventory - Arabic Stock & Movement Tracking (PHP)

**Live demo:** https://volex960.github.io/php-inventory/demo/
**Source:** https://github.com/volex960/php-inventory

## Description
VIZORA Inventory is a small stock system in plain PHP for a shop, pharmacy, workshop or warehouse. Add products with cost and sale price, record deliveries and write-offs, and the quantity updates in the same transaction. Low-stock items are listed first with the suggested quantity to order. Reports show stock value by category and unit movement in and out. The interface is Arabic RTL and works on a phone. No framework, no Composer, no database server: data lives in one SQLite file that creates itself on the first run.

On the first run the app asks you to create your own admin account (name, email, password of 8 characters or more) and signs you in. No default password is shipped and there is no public sign-up route.

## Highlights
1. Dashboard: number of products, units in stock, stock value at cost and at sale price.
2. Low-stock alerts: every product has a reorder level; products at or under it are listed first with the suggested order quantity.
3. Deliveries and write-offs update the quantity inside one transaction: no negative stock and no movement without effect.
4. Movement log with filters by date, type and product.
5. Reports: stock value by category, and units moving in and out.
6. CSV export for products and movements, encoded to open correctly in Excel.
7. Instant search by name, SKU or category.
8. Arabic RTL interface with no libraries, works on mobile.
9. Security: CSRF token on every form, hashed passwords, HttpOnly session cookie, database folder blocked from download, first-run admin setup with no shipped password.

## Requirements
PHP 8.0+ with PDO SQLite. Works on ordinary shared hosting.

## Not included
Invoices, sales and customer accounts (stock and movements only), multiple roles in the interface (one admin account), barcode scanner or label printing, MySQL migration, updates and support.

## Install
Upload the files, make `data/` writable, open `index.php`. On the first run the app asks you to create your own admin account (name, email, password of 8+ characters) and signs you in. No default password is shipped. Full steps in `INSTALL-ar.md`.

## Files in the package
index.php, config.php, app/, assets/, data/.htaccess, INSTALL-ar.md, README.md, LICENSE.md.
