# Admin Dashboard, Product CRUD & Analytics

## 1. Install (about 5 minutes)
1. Copy the `admin/` folder into your project root, next to `security.php`, `db_connect.php` and `config.php`.
2. phpMyAdmin → select `mini_peringgit_db` → **Import** `sql/01_admin_schema.sql` (adds `customerorder`, `orderitem`, `payment` and one admin account).
3. Optional, for demo charts: import `sql/02_demo_data.sql` once (14 products, 5 customers, ~170 orders over the last 90 days).
4. Open `http://localhost/<your-folder>/admin/login.php`
   - Username `admin`, password `Admin@123`. **Change it before the live demo** (see below).
5. Keep the `sql/` folder out of the live site (your `.htaccess` already blocks `.sql` and `.md` downloads).

Change the admin password: in phpMyAdmin run
`UPDATE admin SET PasswordHash = '<hash>' WHERE Username = 'admin';`
and create the hash with a one-line PHP file: `<?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT);`, then delete that file.

## 2. What is in the box
| File | What it does |
|---|---|
| `admin/login.php`, `logout.php` | Admin login (bcrypt, CSRF token, session ID reset, 15-min timeout from `security.php`) |
| `admin/index.php` + `assets/dashboard.js` | Dashboard: 5 KPI cards, Chart.js trend (bars + orders line), category doughnut, top-products bars, order-status pie, low-stock table |
| `admin/api_analytics.php` | JSON feed. Params: `period=daily|weekly|monthly`, `from`, `to` |
| `admin/products.php` | Product list with search, category filter, hide/show, delete |
| `admin/product_form.php` | Create/edit product, cost + markup → selling price (recalculated on the server), stock and low-stock alert |
| `admin/reports.php` | Daily/Weekly/Monthly summary + transaction list. On-screen, **Print**, **PDF** (jsPDF) and **CSV** export |
| `sql/03_verify_queries.sql` | Hand-written SQL that should match every chart (for 18 Dec) |

## 3. Rules the numbers follow
- **Revenue** = sum of `customerorder.TotalAmount` where status is not `Cancelled`.
- **Weekly** buckets start on Monday. **Monthly** buckets are `YYYY-MM`.
- The date range is inclusive of both the From and To day.

## 4. Verification checklist (18 Dec)
1. In `03_verify_queries.sql`, set `@from`/`@to`, run A–E, and compare with the dashboard for the same dates.
2. Run section F. Every query should return no rows.
3. Download the PDF and CSV for the same range and check the total matches the summary table.
4. Try each filter: Daily, Weekly, Monthly, and each order status on the report page.
5. Add a product, edit its markup, confirm the price changes on the storefront (`index.html`).
6. Try deleting a product that has orders: you should see the "mark it unavailable instead" message.

## 5. Things I noticed in your existing files
- `database.sql` (database `pasar_mini_db`, CamelCase tables) and `mini_peringgit_db.sql` (the real dump) disagree, and the dump has no order/payment tables. The new `01_admin_schema.sql` adds them with lowercase names. Pick one SQL file as the source of truth for the final submission.
- `database.sql` has a `Customer.CreatedAt` column that the dump lacks; the admin code does not depend on it.
- Storefront checkout currently sends users to `register_user.php` and does not save orders yet. Until it writes to `customerorder`/`orderitem`/`payment`, the charts show demo data only.
- Product images are stored as a file name/path only (no upload form yet).
